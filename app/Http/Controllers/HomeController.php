<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Breaking news (max 1)
        $breaking = Article::published()->breaking()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->first();

        // Featured hero articles (top 4 for hero grid)
        $heroArticles = Article::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        // Latest articles (paginated by Livewire, initial 12)
        $latestArticles = Article::published()
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->take(12)
            ->get();

        // Trending this week
        $trendingArticles = Article::published()
            ->mostViewed(7)
            ->with(['category'])
            ->take(5)
            ->get();

        // Popular bento items (top 5 most viewed all time)
        $popularArticles = Article::published()
            ->orderByDesc('views_count')
            ->with(['category'])
            ->take(5)
            ->get();

        // Active categories (for filter tabs)
        $categories = Category::active()->withCount([
            'publishedArticles' => fn ($q) => $q->published(),
        ])->get();

        // Portal stats
        $stats = [
            'total_articles' => Article::published()->count(),
            'ai_articles'    => Article::published()->aiGenerated()->count(),
            'human_articles' => Article::published()->byJournalist()->count(),
            'total_views'    => Article::published()->sum('views_count'),
        ];

        return view('pages.home', compact(
            'breaking',
            'heroArticles',
            'latestArticles',
            'trendingArticles',
            'popularArticles',
            'categories',
            'stats'
        ));
    }
}
