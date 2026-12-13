<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnalyticResource\Pages\ListAnalytics;
use App\Models\Analytic;
use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static ?string $modelLabel = 'evento';

    protected static ?string $pluralModelLabel = 'Eventos';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('key')->label('Clave')->badge()->searchable(),
                TextColumn::make('product.name')->label('Producto')->placeholder('—')->searchable(),
                TextColumn::make('visitor_id')->label('Visitante')->searchable()->copyable()->limit(12),
                TextColumn::make('user_id')->label('Usuario')->placeholder('—')->toggleable(),
                TextColumn::make('order_id')->label('Pedido')->placeholder('—'),
                TextColumn::make('properties')->label('Datos')
                    ->state(fn (Analytic $record) => $record->properties ? json_encode($record->properties, JSON_UNESCAPED_UNICODE) : null)
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('key')->label('Evento')->options(Analytic::EVENTS),
                SelectFilter::make('product_id')->label('Producto')
                    ->options(fn () => Product::query()->orderBy('name')->pluck('name', 'id'))->searchable(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListAnalytics::route('/')];
    }
}
