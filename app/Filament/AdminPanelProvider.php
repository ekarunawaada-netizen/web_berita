<?php

namespace App\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'gray'    => Color::Slate,
                'danger'  => Color::Red,
                'info'    => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->darkMode(true)
            ->brandName(config('app.name', 'BeritaAI') . ' Admin')
            ->brandLogo(fn() => '⚡ ' . config('app.name'))
            ->favicon(asset('favicon.ico'))

            // Resources
            ->resources([
                \App\Filament\Resources\ArticleResource::class,
                // More resources will be added: UserResource, CategoryResource, etc.
            ])

            // Pages
            ->pages([
                Pages\Dashboard::class,
            ])

            // Widgets (Dashboard widgets)
            ->widgets([
                \App\Filament\Widgets\StatsOverviewWidget::class,
                \App\Filament\Widgets\ArticleChartWidget::class,
                \App\Filament\Widgets\LatestAiArticlesWidget::class,
                Widgets\AccountWidget::class,
            ])

            // Navigation Groups
            ->navigationGroups([
                'Konten Berita',
                'Moderasi AI',
                'Pengguna & Akses',
                'Monitoring',
                'Pengaturan',
            ])

            // Middleware
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])

            // Authorization: only admin and super_admin
            ->authGuard('web')
            ->requiresEmailVerification()

            // Global search
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])

            // Topbar
            ->topNavigation(false)
            ->sidebarCollapsibleOnDesktop(true);
    }
}
