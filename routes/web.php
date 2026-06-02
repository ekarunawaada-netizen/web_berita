<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — BeritaAI Portal
|--------------------------------------------------------------------------
*/

// ============================================================
// PUBLIC ROUTES (Portal Berita)
// ============================================================

Route::get('/', HomeController::class)->name('home');

// Artikel detail
Route::get('/berita/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

// Kategori
Route::get('/kategori/{slug}', function ($slug) {
    $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
    $articles = \App\Models\Article::published()
        ->where('category_id', $category->id)
        ->with(['category', 'author'])
        ->latest('published_at')
        ->paginate(15);
    return view('pages.category', compact('category', 'articles'));
})->name('categories.show');

// Pencarian
Route::get('/cari', function (\Illuminate\Http\Request $request) {
    $q = $request->get('q', '');
    $articles = $q
        ? \App\Models\Article::published()->search($q)->with(['category'])->latest('published_at')->paginate(15)
        : collect();
    return view('pages.search', compact('articles', 'q'));
})->name('search');

// ============================================================
// AUTHENTICATION
// ============================================================

require __DIR__ . '/auth.php';
