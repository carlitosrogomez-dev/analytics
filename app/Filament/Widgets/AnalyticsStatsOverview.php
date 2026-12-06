<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Exception;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $views = Analytic::query()->where('key', Analytic::KEY_PRODUCT_VIEW)->count();
        $cartAdds = Analytic::query()->where('key', Analytic::KEY_CART_ADD)->count();
        $checkouts = Analytic::query()->where('key', Analytic::KEY_CHECKOUT_START)->count();
        $purchased = Analytic::query()->where('key', Analytic::KEY_PRODUCT_PURCHASED)->count();
        $conversion = $views > 0 ? round(($purchased / $views) * 100, 1) : 0.0;

        $revenue = (float) Order::query()
            ->where('shipping_status', '!=', Order::STATUS_CANCELLED)
            ->sum('total');

        $unresolvedErrors = Exception::query()->where('resolved', false)->count();

        return [
            Stat::make('Vistas de productos', number_format($views))
                ->description('Paso 2: visitas a ficha de producto')
                ->color('info'),
            Stat::make('Añadidos al carrito', number_format($cartAdds))
                ->description('Paso 3: intención de compra')
                ->color('warning'),
            Stat::make('Checkouts iniciados', number_format($checkouts))
                ->description('Paso 4: inicio de pago')
                ->color('primary'),
            Stat::make('Productos comprados', number_format($purchased))
                ->description("Conversión vista → compra: {$conversion}%")
                ->color('success'),
            Stat::make('Ingresos totales', number_format($revenue, 2, ',', '.').' €')
                ->description(Order::query()->count().' pedidos registrados')
                ->color('success'),
            Stat::make('Errores sin resolver', number_format($unresolvedErrors))
                ->description(Exception::query()->count().' excepciones totales')
                ->color($unresolvedErrors > 0 ? 'danger' : 'gray'),
        ];
    }
}
