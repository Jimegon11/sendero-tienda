<?php

namespace App\Filament\Resources;

use App\Enums\ShippingStatus;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $modelLabel = 'pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Pedido')->searchable(),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('user_id')->label('Usuario')->placeholder('Cuenta eliminada'),
                TextColumn::make('items.product_name')->label('Productos')->listWithLineBreaks(),
                TextColumn::make('total_cents')->label('Total')->money('EUR', divideBy: 100),
                SelectColumn::make('status')->label('Envío')->options(ShippingStatus::class)->rules([
                    'required',
                    Rule::enum(ShippingStatus::class),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListOrders::route('/')];
    }
}
