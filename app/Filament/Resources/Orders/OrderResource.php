<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Pedidos';

    protected static ?string $modelLabel = 'Pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    protected static string|UnitEnum|null $navigationGroup = 'Tienda';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Cliente')
                    ->relationship('user', 'name')
                    ->searchable(),
                TextInput::make('order_number')
                    ->label('Nº Pedido')
                    ->required(),
                Select::make('shipping_status')
                    ->label('Estado de envío')
                    ->options(Order::STATUS_LABELS)
                    ->required()
                    ->default(Order::STATUS_PENDING),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('shipping_name')
                    ->label('Destinatario')
                    ->required(),
                TextInput::make('shipping_email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('shipping_phone')
                    ->label('Teléfono')
                    ->tel(),
                TextInput::make('shipping_address')
                    ->label('Dirección')
                    ->required(),
                TextInput::make('shipping_city')
                    ->label('Ciudad'),
                TextInput::make('shipping_postal_code')
                    ->label('Código postal'),
                Textarea::make('notes')
                    ->label('Notas')
                    ->columnSpanFull(),
                DateTimePicker::make('shipped_at')
                    ->label('Fecha de envío'),
                DateTimePicker::make('delivered_at')
                    ->label('Fecha de entrega'),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del pedido')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('order_number')->label('Nº Pedido'),
                        TextEntry::make('shipping_status')
                            ->label('Estado de envío')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Order::STATUS_LABELS[$state] ?? $state),
                        TextEntry::make('total')->money('EUR'),
                        TextEntry::make('user.name')->label('Usuario')->placeholder('Cuenta eliminada'),
                        TextEntry::make('shipping_name')->label('Destinatario'),
                        TextEntry::make('shipping_email')->label('Email'),
                        TextEntry::make('shipping_address')->label('Dirección')->columnSpan(2),
                        TextEntry::make('shipping_city')->label('Ciudad'),
                    ]),
                Section::make('Productos del pedido')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->columns(4)
                            ->schema([
                                TextEntry::make('product_name')->label('Producto'),
                                TextEntry::make('unit_price')->label('Precio ud.')->money('EUR'),
                                TextEntry::make('quantity')->label('Cantidad'),
                                TextEntry::make('subtotal')->label('Subtotal')->money('EUR'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Nº Pedido')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('shipping_name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('shipping_status')
                    ->label('Estado de envío')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_SHIPPED => 'info',
                        Order::STATUS_PROCESSING => 'warning',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('total')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('shipping_status')
                    ->label('Estado de envío')
                    ->options(Order::STATUS_LABELS),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
