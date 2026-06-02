<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\CategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — BeritaAI REST API v1
|--------------------------------------------------------------------------
| - Auth: Laravel Sanctum (Bearer token)
| - Rate limiting: 60/min (guest), 200/min (authenticated)
| - Versioning: /api/v1/...
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // ========================================================
    // PUBLIC (no auth required, rate-limited)
    // ========================================================
    Route::middleware('throttle:60,1')->group(function () {

        // Articles
        Route::get('/articles',         [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/breaking', [ArticleController::class, 'breaking'])->name('articles.breaking');
        Route::get('/articles/trending', [ArticleController::class, 'trending'])->name('articles.trending');
        Route::get('/articles/{slug}',  [ArticleController::class, 'show'])->name('articles.show');

        // Categories
        Route::get('/categories',       [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/{slug}/articles', [CategoryController::class, 'articles'])->name('categories.articles');

        // Search
        Route::get('/search', [ArticleController::class, 'search'])->name('search');
    });

    // ========================================================
    // AUTHENTICATED ROUTES (Sanctum token required)
    // ========================================================
    Route::middleware(['auth:sanctum', 'throttle:200,1'])->group(function () {

        // Current user profile
        Route::get('/me', fn () => response()->json(['user' => auth()->user()]))->name('me');

        // Journalist article management
        Route::apiResource('my-articles', \App\Http\Controllers\Api\V1\JournalistArticleController::class)
            ->except(['index', 'show']); // Journalists write via dashboard

        // View count tracking
        Route::post('/articles/{id}/view', [ArticleController::class, 'trackView'])->name('articles.view');

        // Push notification subscription
        Route::post('/push/subscribe',   [\App\Http\Controllers\Api\V1\PushController::class, 'subscribe'])->name('push.subscribe');
        Route::delete('/push/unsubscribe', [\App\Http\Controllers\Api\V1\PushController::class, 'unsubscribe'])->name('push.unsubscribe');
    });

    // ========================================================
    // ADMIN ROUTES (Sanctum + admin role)
    // ========================================================
    Route::middleware(['auth:sanctum', 'throttle:500,1', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {

        // Stats
        Route::get('/stats', [\App\Http\Controllers\Api\V1\Admin\StatsController::class, 'index'])->name('stats');

        // Article moderation
        Route::delete('/articles/{id}',   [ArticleController::class, 'adminDestroy'])->name('articles.destroy');
        Route::patch('/articles/{id}/hide', [ArticleController::class, 'hide'])->name('articles.hide');
        Route::patch('/articles/{id}/feature', [ArticleController::class, 'feature'])->name('articles.feature');
        Route::patch('/articles/{id}/breaking', [ArticleController::class, 'setBreaking'])->name('articles.breaking');

        // Scraper logs
        Route::get('/scraper-logs', [\App\Http\Controllers\Api\V1\Admin\ScraperLogController::class, 'index'])->name('scraper-logs');

        // Moderation logs
        Route::get('/moderation-logs', [\App\Http\Controllers\Api\V1\Admin\ModerationLogController::class, 'index'])->name('moderation-logs');

        // Trigger manual fetch
        Route::post('/fetch-news', function () {
            dispatch(new \App\Jobs\FetchNewsJob());
            return response()->json(['message' => 'Fetch job dispatched successfully.']);
        })->name('fetch-news');
    });
});
