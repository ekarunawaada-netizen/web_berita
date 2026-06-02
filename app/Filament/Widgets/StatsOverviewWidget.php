<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalToday   = Article::published()->whereDate('published_at', today())->count();
        $aiToday      = Article::published()->aiGenerated()->whereDate('published_at', today())->count();
        $humanToday   = Article::published()->byJournalist()->whereDate('published_at', today())->count();
        $totalViews   = Article::published()->sum('views_count');
        $totalUsers   = User::count();
        $pendingReview = Article::where('status', 'pending_review')->count();

        return [
            Stat::make('Artikel Hari Ini', number_format($totalToday))
                ->description($aiToday . ' AI + ' . $humanToday . ' Jurnalis')
                ->descriptionIcon('📰')
                ->color('primary')
                ->chart(Article::selectRaw('DATE(published_at) as date, COUNT(*) as count')
                    ->where('published_at', '>=', now()->subDays(7))
                    ->groupBy('date')
                    ->pluck('count')
                    ->toArray()),

            Stat::make('Total Views', number_format($totalViews))
                ->description('Semua artikel')
                ->descriptionIcon('👁')
                ->color('success'),

            Stat::make('Artikel AI (Semua)', number_format(Article::aiGenerated()->count()))
                ->description('Diterbitkan otomatis')
                ->descriptionIcon('🤖')
                ->color('warning'),

            Stat::make('Perlu Review', number_format($pendingReview))
                ->description('Menunggu persetujuan admin')
                ->descriptionIcon('⏳')
                ->color($pendingReview > 0 ? 'danger' : 'gray'),

            Stat::make('Total Pengguna', number_format($totalUsers))
                ->description('Terdaftar di sistem')
                ->descriptionIcon('👥')
                ->color('info'),
        ];
    }
}
