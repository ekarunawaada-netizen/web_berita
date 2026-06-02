<?php

namespace App\Jobs;

use App\Models\Article;
use App\Models\AiModerationLog;
use App\Models\Category;
use App\Models\ScraperLog;
use App\Models\Tag;
use App\Services\AiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * FetchNewsJob — Laravel Queue Job
 * Scheduled to run every 30 minutes via Console Kernel.
 * Fetches articles from NewsAPI, processes via AI, saves to DB.
 */
class FetchNewsJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300; // 5 minutes

    protected string $country;
    protected string $language;
    protected int    $maxArticles;

    public function __construct(
        string $country     = 'id',
        string $language    = 'id',
        int    $maxArticles = 20
    ) {
        $this->country     = $country;
        $this->language    = $language;
        $this->maxArticles = $maxArticles;
        $this->onQueue('ai-processing');
    }

    public function handle(AiService $aiService): void
    {
        $startTime = microtime(true);
        $published = 0;
        $skipped   = 0;

        Log::info('FetchNewsJob: Starting news fetch', [
            'country'  => $this->country,
            'language' => $this->language,
        ]);

        try {
            $articles = $this->fetchFromNewsApi();

            if (empty($articles)) {
                Log::warning('FetchNewsJob: No articles returned from NewsAPI');
                $this->logScraper('news_api', 'NewsAPI', null, 'partial', 0, 0, 0);
                return;
            }

            foreach (array_slice($articles, 0, $this->maxArticles) as $rawArticle) {
                try {
                    $result = $this->processArticle($rawArticle, $aiService);
                    if ($result === 'published') {
                        $published++;
                    } else {
                        $skipped++;
                    }
                    // Delay between articles to avoid rate limiting
                    sleep(2);
                } catch (\Exception $e) {
                    Log::error('FetchNewsJob: Error processing article', [
                        'title' => $rawArticle['title'] ?? 'Unknown',
                        'error' => $e->getMessage(),
                    ]);
                    $skipped++;
                }
            }

            $duration = (int)(microtime(true) - $startTime);
            $this->logScraper('news_api', 'NewsAPI.org', null, 'success', count($articles), $published, $skipped, null, $duration);

            Log::info("FetchNewsJob: Completed", [
                'published' => $published,
                'skipped'   => $skipped,
                'duration'  => $duration . 's',
            ]);

        } catch (\Exception $e) {
            $duration = (int)(microtime(true) - $startTime);
            $this->logScraper('news_api', 'NewsAPI.org', null, 'failed', 0, 0, 0, $e->getMessage(), $duration);

            Log::error('FetchNewsJob: Fatal error', ['error' => $e->getMessage()]);
            $this->fail($e);
        }
    }

    protected function fetchFromNewsApi(): array
    {
        $apiKey = config('services.news_api.key');

        if (! $apiKey) {
            Log::warning('FetchNewsJob: NEWS_API_KEY not set, using mock data');
            return $this->getMockArticles();
        }

        $response = Http::timeout(30)->get(config('services.news_api.base_url') . '/top-headlines', [
            'apiKey'   => $apiKey,
            'country'  => $this->country,
            'language' => $this->language,
            'pageSize' => $this->maxArticles,
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException("NewsAPI returned {$response->status()}: " . $response->body());
        }

        $data = $response->json();

        return $data['articles'] ?? [];
    }

    protected function processArticle(array $rawArticle, AiService $aiService): string
    {
        // Skip removed articles
        if (($rawArticle['title'] ?? '') === '[Removed]' || empty($rawArticle['content'])) {
            return 'skipped';
        }

        // Deduplicate: skip if source_url already exists
        $sourceUrl = $rawArticle['url'] ?? null;
        if ($sourceUrl && Article::where('source_url', $sourceUrl)->exists()) {
            return 'skipped';
        }

        // Combine available text for AI input
        $rawText = implode("\n\n", array_filter([
            $rawArticle['title']       ?? '',
            $rawArticle['description'] ?? '',
            $rawArticle['content']     ?? '',
        ]));

        // Process through full AI pipeline
        $processed = $aiService->processScrapedContent($rawText, $sourceUrl);

        if (! $processed['success']) {
            Log::error('FetchNewsJob: AI processing failed', ['error' => $processed['error']]);
            AiModerationLog::create([
                'action'  => 'ai_rewrite_error',
                'details' => ['error' => $processed['error'], 'source_url' => $sourceUrl],
            ]);
            return 'skipped';
        }

        // Resolve category
        $category = Category::where('name', $processed['category_name'])
            ->orWhere('slug', Str::slug($processed['category_name']))
            ->first()
            ?? Category::where('is_active', true)->first();

        if (! $category) {
            return 'skipped';
        }

        // Create article
        $article = Article::create([
            'title'            => $processed['title'],
            'content'          => $processed['content'],
            'excerpt'          => $processed['excerpt'],
            'meta_description' => $processed['meta_description'],
            'source_url'       => $sourceUrl,
            'source_name'      => $rawArticle['source']['name'] ?? null,
            'image_url'        => $rawArticle['urlToImage'] ?? null,
            'is_ai'            => true,
            'ai_model'         => $processed['ai_model'],
            'ai_tokens_used'   => $processed['ai_tokens_used'],
            'ai_metadata'      => $processed['ai_metadata'],
            'category_id'      => $category->id,
            'status'           => 'published',
            'published_at'     => now(),
        ]);

        // Attach tags
        foreach ($processed['tags'] as $tagName) {
            $tag = Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
            $tag->increment('usage_count');
            $article->tags()->syncWithoutDetaching([$tag->id]);
        }

        // Log moderation entry
        AiModerationLog::create([
            'action'        => 'auto_published',
            'article_title' => $article->title,
            'article_id'    => $article->id,
        ]);

        // Broadcast real-time event
        event(new \App\Events\ArticlePublished($article));

        return 'published';
    }

    protected function logScraper(
        string $sourceType,
        string $sourceName,
        ?string $sourceUrl,
        string $status,
        int $fetched,
        int $published,
        int $skipped,
        ?string $error = null,
        int $duration = 0
    ): void {
        ScraperLog::create([
            'source_type'       => $sourceType,
            'source_name'       => $sourceName,
            'source_url'        => $sourceUrl,
            'status'            => $status,
            'articles_fetched'  => $fetched,
            'articles_published' => $published,
            'articles_skipped'  => $skipped,
            'error_message'     => $error,
            'duration_seconds'  => $duration,
        ]);
    }

    protected function getMockArticles(): array
    {
        // Used when API key is not set (testing only)
        return [];
    }
}
