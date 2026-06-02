<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->published()
            ->with(['category', 'author', 'tags'])
            ->firstOrFail();

        // Increment views (throttled by IP + article to prevent spam)
        $viewKey = 'article_view:' . $article->id . ':' . $request->ip();
        if (! cache()->has($viewKey)) {
            $article->incrementViews();
            cache()->put($viewKey, true, now()->addHours(1));
        }

        // Related articles (same category, exclude current)
        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        // Next & previous articles
        $previous = Article::published()
            ->where('published_at', '<', $article->published_at)
            ->latest('published_at')
            ->first(['id', 'title', 'slug', 'image_url', 'published_at']);

        $next = Article::published()
            ->where('published_at', '>', $article->published_at)
            ->oldest('published_at')
            ->first(['id', 'title', 'slug', 'image_url', 'published_at']);

        return view('pages.article', compact('article', 'related', 'previous', 'next'));
    }
}
