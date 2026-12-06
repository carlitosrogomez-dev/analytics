<?php

namespace App\Filament\Resources\Analytics;

use App\Filament\Resources\Analytics\Pages\ListAnalytics;
use App\Filament\Resources\Analytics\Pages\ViewAnalytic;
use App\Models\Analytic;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Analíticas (Eventos)';

    protected static ?string $modelLabel = 'Analítica';

    protected static ?string $pluralModelLabel = 'Analíticas';

    protected static string|UnitEnum|null $navigationGroup = 'Analíticas y Errores';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Evento registrado')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('key')
                            ->label('Key')
                            ->badge(),
                        TextEntry::make('value')
                            ->label('Valor')
                            ->numeric(2)
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('user.name')
                            ->label('Usuario')
                            ->placeholder('Invitado'),
                        TextEntry::make('product.name')
                            ->label('Producto')
                            ->placeholder('-'),
                        TextEntry::make('order.order_number')
                            ->label('Pedido')
                            ->placeholder('-'),
                        TextEntry::make('session_id')
                            ->label('Sesión')
                            ->placeholder('-'),
                        TextEntry::make('ip_address')
                            ->label('IP')
                            ->placeholder('-'),
                        TextEntry::make('url')
                            ->label('URL')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
                Section::make('Metadatos y contexto')
                    ->schema([
                        TextEntry::make('metadata')
                            ->label('Metadata (JSON)')
                            ->formatStateUsing(fn ($state): string => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '-')
                            ->columnSpanFull(),
                        TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Key')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Analytic::KEY_LABELS[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Analytic::KEY_PRODUCT_PURCHASED, Analytic::KEY_ORDER_COMPLETED => 'success',
                        Analytic::KEY_CHECKOUT_START, Analytic::KEY_CART_ADD => 'warning',
                        Analytic::KEY_PRODUCT_VIEW, Analytic::KEY_CATALOG_SEARCH, Analytic::KEY_CATALOG_FILTER => 'info',
                        Analytic::KEY_ERROR_OCCURRED, Analytic::KEY_ORDER_CANCELLED, Analytic::KEY_CART_REMOVE, Analytic::KEY_USER_DELETED => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('order.order_number')
                    ->label('Pedido')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('value')
                    ->label('Valor')
                    ->numeric(2)
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Key de evento')
                    ->options(Analytic::KEY_LABELS),
                SelectFilter::make('product_id')
                    ->label('Producto')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnalytics::route('/'),
            'view' => ViewAnalytic::route('/{record}'),
        ];
    }
}
