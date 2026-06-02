<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

/**
 * AiService — Handles all AI operations:
 * - Article rewriting (avoiding plagiarism)
 * - Title generation
 * - Auto-categorization
 * - Summarization / excerpt generation
 * - Redis caching for identical prompts
 */
class AiService
{
    protected string $primaryProvider = 'openai';
    protected int    $cacheTtlMinutes = 60;

    // ==============================
    // SYSTEM PROMPTS
    // ==============================

    private function systemPrompt(): string
    {
        return <<<PROMPT
        Kamu adalah jurnalis senior Indonesia yang bekerja untuk portal berita digital BeritaAI.
        Tugasmu adalah memproses artikel berita dari berbagai sumber dengan ketentuan:
        - Tulis ulang dalam Bahasa Indonesia yang baku, jelas, dan mudah dipahami oleh masyarakat umum.
        - Hindari plagiarisme — parafrase secara substansial, bukan hanya mengganti beberapa kata.
        - Tetap akurat dan faktual. Jangan mengarang fakta yang tidak ada di sumber asli.
        - Gaya penulisan: informatif, netral, dan profesional (tidak sensasional atau clickbait).
        - Panjang artikel: sekitar 300-500 kata.
        PROMPT;
    }

    // ==============================
    // MAIN METHODS
    // ==============================

    /**
     * Rewrite raw scraped content into polished Indonesian news article.
     */
    public function rewriteArticle(string $rawContent, string $sourceLanguage = 'auto'): array
    {
        $cacheKey = 'ai:rewrite:' . md5($rawContent);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes), function () use ($rawContent, $sourceLanguage) {
            $prompt = "Berikut adalah artikel mentah yang perlu kamu tulis ulang:\n\n{$rawContent}\n\nTulis ulang artikel ini dalam Bahasa Indonesia. Kembalikan HANYA isi artikel tanpa judul.";

            return $this->callAi($prompt, 'rewrite_article', 1200);
        });
    }

    /**
     * Generate an engaging, non-clickbait title for a given article body.
     */
    public function generateTitle(string $content): array
    {
        $excerpt = substr(strip_tags($content), 0, 800);
        $cacheKey = 'ai:title:' . md5($excerpt);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes), function () use ($excerpt) {
            $prompt = <<<PROMPT
            Berdasarkan isi artikel berikut, buatkan 1 judul berita yang:
            - Informatif dan menarik perhatian, tapi BUKAN clickbait
            - Maksimum 12 kata dalam Bahasa Indonesia
            - Mengandung kata kunci utama berita

            Isi artikel:
            {$excerpt}

            Kembalikan HANYA judul (satu baris teks, tanpa tanda kutip).
            PROMPT;

            return $this->callAi($prompt, 'generate_title', 100);
        });
    }

    /**
     * Auto-categorize article into predefined news categories.
     */
    public function categorize(string $content): array
    {
        $excerpt  = substr(strip_tags($content), 0, 600);
        $cacheKey = 'ai:category:' . md5($excerpt);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes * 2), function () use ($excerpt) {
            $prompt = <<<PROMPT
            Kategorikan artikel berikut ke dalam SATU dari kategori berikut:
            Teknologi, Bisnis, Olahraga, Hiburan, Sains, Internasional, Politik, Gaya Hidup, Kesehatan, Pendidikan

            Isi artikel:
            {$excerpt}

            Kembalikan HANYA nama kategori (satu kata atau dua kata, tepat sama seperti pilihan di atas).
            PROMPT;

            return $this->callAi($prompt, 'categorize', 20);
        });
    }

    /**
     * Generate a short excerpt/summary (2-3 sentences).
     */
    public function summarize(string $content, int $maxWords = 50): array
    {
        $cacheKey = 'ai:summary:' . md5(substr($content, 0, 500));

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes), function () use ($content, $maxWords) {
            $prompt = <<<PROMPT
            Buatkan ringkasan singkat artikel berikut dalam 2-3 kalimat bahasa Indonesia.
            Maksimum {$maxWords} kata. Ringkasan harus mencakup poin utama berita.

            Artikel:
            {$content}

            Kembalikan HANYA ringkasannya.
            PROMPT;

            return $this->callAi($prompt, 'summarize', 150);
        });
    }

    /**
     * Extract relevant tags from article content.
     */
    public function extractTags(string $content): array
    {
        $excerpt  = substr(strip_tags($content), 0, 600);
        $cacheKey = 'ai:tags:' . md5($excerpt);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes * 2), function () use ($excerpt) {
            $prompt = <<<PROMPT
            Ekstrak 3-6 tag/kata kunci paling relevan dari artikel berikut.
            Format: JSON array of strings. Contoh: ["Teknologi", "Apple", "iPhone", "AI"]

            Artikel:
            {$excerpt}

            Kembalikan HANYA JSON array, tanpa penjelasan lain.
            PROMPT;

            $result = $this->callAi($prompt, 'extract_tags', 100);

            try {
                $tags = json_decode($result['content'], true);
                $result['tags'] = is_array($tags) ? $tags : [];
            } catch (\Exception) {
                $result['tags'] = [];
            }

            return $result;
        });
    }

    /**
     * Generate SEO meta description.
     */
    public function generateMetaDescription(string $content): array
    {
        $excerpt  = substr(strip_tags($content), 0, 600);
        $cacheKey = 'ai:meta_desc:' . md5($excerpt);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes), function () use ($excerpt) {
            $prompt = <<<PROMPT
            Buatkan meta description SEO untuk artikel berikut.
            Maksimum 155 karakter, dalam Bahasa Indonesia, mengandung kata kunci utama.

            Artikel:
            {$excerpt}

            Kembalikan HANYA meta description.
            PROMPT;

            return $this->callAi($prompt, 'meta_description', 80);
        });
    }

    // ==============================
    // FULL PIPELINE (for scraped articles)
    // ==============================

    /**
     * Process raw scraped content through the full AI pipeline.
     * Returns all fields needed to create an Article.
     */
    public function processScrapedContent(string $rawContent, ?string $sourceUrl = null): array
    {
        Log::info('AiService: Processing scraped content', ['url' => $sourceUrl]);

        try {
            // Step 1: Rewrite content
            $rewriteResult = $this->rewriteArticle($rawContent);
            $rewrittenContent = $rewriteResult['content'];

            // Step 2: Generate title
            $titleResult = $this->generateTitle($rewrittenContent);
            $title = trim($titleResult['content']);

            // Step 3: Categorize
            $categoryResult = $this->categorize($rewrittenContent);
            $categoryName = trim($categoryResult['content']);

            // Step 4: Summarize
            $summaryResult = $this->summarize($rewrittenContent);
            $excerpt = trim($summaryResult['content']);

            // Step 5: Extract tags
            $tagsResult = $this->extractTags($rewrittenContent);
            $tags = $tagsResult['tags'] ?? [];

            // Step 6: Meta description
            $metaResult = $this->generateMetaDescription($rewrittenContent);
            $metaDescription = trim($metaResult['content']);

            // Total tokens used (approximate)
            $totalTokens = array_sum(array_column([
                $rewriteResult, $titleResult, $categoryResult,
                $summaryResult, $tagsResult, $metaResult,
            ], 'tokens_used'));

            return [
                'success'          => true,
                'title'            => $title,
                'content'          => $rewrittenContent,
                'excerpt'          => $excerpt,
                'category_name'    => $categoryName,
                'tags'             => $tags,
                'meta_description' => $metaDescription,
                'ai_model'         => config('openai.model', 'gpt-4o'),
                'ai_tokens_used'   => $totalTokens,
                'ai_metadata'      => [
                    'pipeline'   => 'full',
                    'source_url' => $sourceUrl,
                    'processed_at' => now()->toIso8601String(),
                ],
            ];
        } catch (\Exception $e) {
            Log::error('AiService: Pipeline failed', [
                'error' => $e->getMessage(),
                'url'   => $sourceUrl,
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    // ==============================
    // LOW-LEVEL AI CALL
    // ==============================

    /**
     * Call AI provider (OpenAI primary, Gemini fallback).
     */
    protected function callAi(string $prompt, string $operation, int $maxTokens = 800): array
    {
        try {
            return $this->callOpenAi($prompt, $maxTokens);
        } catch (\Exception $openAiException) {
            Log::warning("AiService: OpenAI failed for [{$operation}], trying Gemini fallback", [
                'error' => $openAiException->getMessage(),
            ]);

            try {
                return $this->callGemini($prompt, $maxTokens);
            } catch (\Exception $geminiException) {
                Log::error("AiService: Both providers failed for [{$operation}]", [
                    'openai_error'  => $openAiException->getMessage(),
                    'gemini_error'  => $geminiException->getMessage(),
                ]);

                throw new \RuntimeException(
                    "AI service unavailable for operation [{$operation}]. " .
                    "OpenAI: {$openAiException->getMessage()}"
                );
            }
        }
    }

    protected function callOpenAi(string $prompt, int $maxTokens): array
    {
        $response = OpenAI::chat()->create([
            'model' => config('openai.model', 'gpt-4o'),
            'messages' => [
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user',   'content' => $prompt],
            ],
            'max_tokens'  => $maxTokens,
            'temperature' => (float) config('openai.temperature', 0.7),
        ]);

        return [
            'content'     => $response->choices[0]->message->content ?? '',
            'provider'    => 'openai',
            'model'       => $response->model,
            'tokens_used' => $response->usage->totalTokens ?? 0,
        ];
    }

    protected function callGemini(string $prompt, int $maxTokens): array
    {
        // Using Google Gemini PHP SDK
        $gemini = app(\Gemini\Laravel\Facades\Gemini::class);
        $model  = config('services.gemini.model', 'gemini-1.5-flash');

        $result = $gemini->geminiFlash()->generateContent(
            $this->systemPrompt() . "\n\n" . $prompt
        );

        return [
            'content'     => $result->text() ?? '',
            'provider'    => 'gemini',
            'model'       => $model,
            'tokens_used' => 0, // Gemini PHP SDK doesn't expose this directly
        ];
    }
}
