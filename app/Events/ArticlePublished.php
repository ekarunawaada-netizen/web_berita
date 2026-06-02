<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcasted immediately (ShouldBroadcastNow) to the public.news channel
 * when a new article is published — drives real-time front-end updates.
 */
class ArticlePublished implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Article $article
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('public.news'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ArticlePublished';
    }

    public function broadcastWith(): array
    {
        return [
            'article' => [
                'id'         => $this->article->id,
                'title'      => $this->article->title,
                'slug'       => $this->article->slug,
                'excerpt'    => $this->article->excerpt,
                'image_url'  => $this->article->image_url,
                'url'        => route('articles.show', $this->article->slug),
                'category'   => [
                    'name'  => $this->article->category?->name,
                    'slug'  => $this->article->category?->slug,
                    'color' => $this->article->category?->color,
                    'icon'  => $this->article->category?->icon,
                ],
                'is_ai'        => $this->article->is_ai,
                'is_breaking'  => $this->article->is_breaking,
                'published_at' => $this->article->published_at?->toIso8601String(),
            ],
        ];
    }
}
