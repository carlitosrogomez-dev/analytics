<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class ProductFunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Embudo de conversión de productos';

    protected function getData(): array
    {
        $steps = [
            'Impresiones' => Analytic::KEY_PRODUCT_IMPRESSION,
            'Vistas producto' => Analytic::KEY_PRODUCT_VIEW,
            'Al carrito' => Analytic::KEY_CART_ADD,
            'Inicio checkout' => Analytic::KEY_CHECKOUT_START,
            'Comprados' => Analytic::KEY_PRODUCT_PURCHASED,
        ];

        $counts = Analytic::query()
            ->whereIn('key', array_values($steps))
            ->selectRaw('`key`, COUNT(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        $data = [];
        foreach ($steps as $key) {
            $data[] = (int) ($counts[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Eventos por paso del embudo',
                    'data' => $data,
                    'backgroundColor' => [
                        '#94a3b8',
                        '#3b82f6',
                        '#f59e0b',
                        '#8b5cf6',
                        '#10b981',
                    ],
                ],
            ],
            'labels' => array_keys($steps),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
