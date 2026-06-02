<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ArticleChartWidget extends ChartWidget
{
    protected static ?string $heading = '📈 Artikel per Hari (7 Hari Terakhir)';
    protected static ?int    $sort    = 2;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'  => $date->format('d M'),
                'ai'    => Article::aiGenerated()->whereDate('published_at', $date)->count(),
                'human' => Article::byJournalist()->whereDate('published_at', $date)->count(),
            ];
        });

        return [
            'datasets' => [
                [
                    'label'           => 'AI Generated',
                    'data'            => $data->pluck('ai')->toArray(),
                    'borderColor'     => '#8b5cf6',
                    'backgroundColor' => 'rgba(139,92,246,0.1)',
                    'tension'         => 0.4,
                ],
                [
                    'label'           => 'Jurnalis',
                    'data'            => $data->pluck('human')->toArray(),
                    'borderColor'     => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.1)',
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $data->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
