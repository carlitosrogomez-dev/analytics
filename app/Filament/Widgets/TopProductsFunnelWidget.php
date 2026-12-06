<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProductsFunnelWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Embudo completo por producto (paso a paso hasta la compra)';

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return Product::query()
                    ->with('category')
                    ->withCount([
                        'analytics as impressions_count' => fn (Builder $q) => $q->where('key', Analytic::KEY_PRODUCT_IMPRESSION),
                        'analytics as views_count' => fn (Builder $q) => $q->where('key', Analytic::KEY_PRODUCT_VIEW),
                        'analytics as cart_adds_count' => fn (Builder $q) => $q->where('key', Analytic::KEY_CART_ADD),
                        'analytics as checkouts_count' => fn (Builder $q) => $q->where('key', Analytic::KEY_CHECKOUT_START),
                        'analytics as purchases_count' => fn (Builder $q) => $q->where('key', Analytic::KEY_PRODUCT_PURCHASED),
                    ])
                    ->withSum([
                        'analytics as revenue_sum' => fn (Builder $q) => $q->where('key', Analytic::KEY_PRODUCT_PURCHASED),
                    ], 'value')
                    ->orderByDesc('views_count');
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Producto')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge(),
                TextColumn::make('impressions_count')
                    ->label('1. Impresiones')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('views_count')
                    ->label('2. Vistas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('cart_adds_count')
                    ->label('3. Al carrito')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('checkouts_count')
                    ->label('4. Checkout')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('purchases_count')
                    ->label('5. Compras')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('conversion_rate')
                    ->label('Conversión')
                    ->state(function (Product $record): string {
                        if ($record->views_count <= 0) {
                            return '0%';
                        }

                        return round(($record->purchases_count / $record->views_count) * 100, 1).'%';
                    }),
                TextColumn::make('revenue_sum')
                    ->label('Ingresos')
                    ->money('EUR')
                    ->placeholder('0,00 €')
                    ->sortable(),
            ]);
    }
}
