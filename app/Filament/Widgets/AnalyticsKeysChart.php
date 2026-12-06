<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class AnalyticsKeysChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Eventos registrados por Key';

    protected function getData(): array
    {
        $rows = Analytic::query()
            ->selectRaw('`key`, COUNT(*) as total')
            ->groupBy('key')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $labels = $rows->map(fn ($row) => Analytic::KEY_LABELS[$row->key] ?? $row->key)->all();
        $data = $rows->pluck('total')->map(fn ($v) => (int) $v)->all();

        return [
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => $data,
                    'backgroundColor' => [
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981',
                        '#8b5cf6',
                        '#ef4444',
                        '#06b6d4',
                        '#ec4899',
                        '#84cc16',
                        '#6366f1',
                        '#64748b',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
