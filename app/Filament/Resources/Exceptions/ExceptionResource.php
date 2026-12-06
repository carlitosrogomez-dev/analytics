<?php

namespace App\Filament\Resources\Exceptions;

use App\Filament\Resources\Exceptions\Pages\ListExceptions;
use App\Filament\Resources\Exceptions\Pages\ViewException;
use App\Models\Exception;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ExceptionResource extends Resource
{
    protected static ?string $model = Exception::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'Registro de Errores';

    protected static ?string $modelLabel = 'Error';

    protected static ?string $pluralModelLabel = 'Errores';

    protected static string|UnitEnum|null $navigationGroup = 'Analíticas y Errores';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = Exception::query()->where('resolved', false)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalle del error')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('exception_class')
                            ->label('Clase')
                            ->badge()
                            ->color('danger'),
                        IconEntry::make('resolved')
                            ->label('Resuelto')
                            ->boolean(),
                        TextEntry::make('message')
                            ->label('Mensaje')
                            ->columnSpanFull(),
                        TextEntry::make('file')
                            ->label('Archivo')
                            ->placeholder('-'),
                        TextEntry::make('line')
                            ->label('Línea')
                            ->placeholder('-'),
                        TextEntry::make('method')
                            ->label('Método HTTP')
                            ->placeholder('-'),
                        TextEntry::make('url')
                            ->label('URL')
                            ->placeholder('-'),
                        TextEntry::make('user.name')
                            ->label('Usuario')
                            ->placeholder('Invitado'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i:s'),
                    ]),
                Section::make('Contexto y Stack Trace')
                    ->schema([
                        TextEntry::make('context')
                            ->label('Contexto (JSON)')
                            ->formatStateUsing(fn ($state): string => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '-')
                            ->columnSpanFull(),
                        TextEntry::make('trace')
                            ->label('Stack Trace')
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
                TextColumn::make('exception_class')
                    ->label('Excepción')
                    ->badge()
                    ->color('danger')
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->searchable(),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(60)
                    ->searchable(),
                TextColumn::make('file')
                    ->label('Archivo')
                    ->formatStateUsing(fn (?string $state, Exception $record): string => $state ? basename($state).':'.$record->line : '-')
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado'),
                IconColumn::make('resolved')
                    ->label('Resuelto')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('resolved')
                    ->label('Estado')
                    ->trueLabel('Resueltos')
                    ->falseLabel('Pendientes'),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('resolve')
                    ->label('Marcar resuelto')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Exception $record): bool => ! $record->resolved)
                    ->action(fn (Exception $record) => $record->update(['resolved' => true])),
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
            'index' => ListExceptions::route('/'),
            'view' => ViewException::route('/{record}'),
        ];
    }
}
