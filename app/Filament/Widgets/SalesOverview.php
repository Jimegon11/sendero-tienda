<?php

namespace App\Filament\Widgets;

use App\Enums\ShippingStatus;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        $totals = Order::query()
            ->selectRaw('COUNT(*) AS orders_count, COALESCE(SUM(total_cents), 0) AS revenue')
            ->first();

        return [
            Stat::make('Importe de pedidos', number_format($totals->revenue / 100, 2, ',', '.').' €')
                ->description('Total acumulado de compras simuladas'),
            Stat::make('Unidades vendidas', OrderItem::sum('quantity')),
            Stat::make('Pedidos', $totals->orders_count)
                ->description('Pendientes de envío: '.Order::where('status', ShippingStatus::Pending)->count()),
        ];
    }
}
