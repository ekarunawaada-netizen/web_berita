<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'image_url', 'image_caption',
        'source_url', 'source_name',
        'is_ai', 'ai_model', 'ai_tokens_used', 'ai_metadata',
        'meta_title', 'meta_description', 'og_data',
        'category_id', 'author_id',
        'views_count', 'read_time_minutes', 'shares_count',
        'status', 'published_at', 'is_breaking', 'is_featured', 'allow_comments',
    ];

    protected function casts(): array
    {
        return [
            'is_ai'       => 'boolean',
            'is_breaking' => 'boolean',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
            'ai_metadata' => 'array',
            'og_data'     => 'array',
            'published_at' => 'datetime',
        ];
    }

    // ==============================
    // BOOT — Auto-slug & read time
    // ==============================

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
            if (empty($article->excerpt)) {
                $article->excerpt = Str::limit(strip_tags($article->content), 250);
            }
            $article->read_time_minutes = self::estimateReadTime($article->content);
        });

        static::updating(function (Article $article) {
            if ($article->isDirty('content')) {
                $article->read_time_minutes = self::estimateReadTime($article->content);
            }
        });
    }

    // ==============================
    // SCOPES
    // ==============================

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeAiGenerated($query)
    {
        return $query->where('is_ai', true);
    }

    public function scopeByJournalist($query)
    {
        return $query->where('is_ai', false);
    }

    public function scopeBreaking($query)
    {
        return $query->where('is_breaking', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, int|string $categoryIdOrSlug)
    {
        if (is_int($categoryIdOrSlug)) {
            return $query->where('category_id', $categoryIdOrSlug);
        }

        return $query->whereHas('category', fn ($q) => $q->where('slug', $categoryIdOrSlug));
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('published_at');
    }

    public function scopeMostViewed($query, int $days = 7)
    {
        return $query->where('published_at', '>=', now()->subDays($days))
                     ->orderByDesc('views_count');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'ILIKE', "%{$term}%")
              ->orWhere('excerpt', 'ILIKE', "%{$term}%")
              ->orWhere('content', 'ILIKE', "%{$term}%");
        });
    }

    // ==============================
    // RELATIONSHIPS
    // ==============================

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag')
                    ->withTimestamps();
    }

    public function moderationLogs(): HasMany
    {
        return $this->hasMany(AiModerationLog::class);
    }

    // ==============================
    // HELPERS
    // ==============================

    public static function estimateReadTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));
        $minutes   = (int) ceil($wordCount / 200); // ~200 words/min

        return max(1, $minutes);
    }

    public function incrementViews(): void
    {
        $this->timestamps = false;
        $this->increment('views_count');
    }

    public function publish(): void
    {
        $this->update([
            'status'       => 'published',
            'published_at' => $this->published_at ?? now(),
        ]);
    }

    // ==============================
    // ACCESSORS
    // ==============================

    public function getUrlAttribute(): string
    {
        return route('articles.show', $this->slug);
    }

    public function getFormattedDateAttribute(): string
    {
        if (! $this->published_at) {
            return 'Belum diterbitkan';
        }
        return $this->published_at->diffForHumans();
    }

    public function getAiModelLabelAttribute(): string
    {
        return match ($this->ai_model) {
            'gpt-4o'             => 'GPT-4o',
            'gpt-4o-mini'        => 'GPT-4o Mini',
            'gemini-1.5-flash'   => 'Gemini Flash',
            'gemini-1.5-pro'     => 'Gemini Pro',
            default              => $this->ai_model ?? 'AI',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'published'      => 'green',
            'draft'          => 'gray',
            'pending_review' => 'yellow',
            'archived'       => 'red',
            default          => 'gray',
        };
    }

    // SEO meta title fallback
    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?? $this->title . ' — BeritaAI';
    }

    public function getSeoDescriptionAttribute(): string
    {
        return $this->meta_description ?? $this->excerpt ?? Str::limit(strip_tags($this->content), 160);
    }
}
