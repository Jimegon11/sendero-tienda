<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class PurchaseFunnel extends ChartWidget
{
    protected ?string $heading = 'Embudo de compra';

    protected ?string $description = 'Recorridos únicos por visitante y producto que completaron las etapas en orden.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = null;

    protected function getFilters(): ?array
    {
        return ['all' => 'Todos los productos'] + Product::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    protected function getData(): array
    {
        $keys = array_keys(Analytic::FUNNEL);
        $counts = [];

        foreach ($keys as $index => $key) {
            $journeys = DB::table('analytics as stage')
                ->where('stage.key', $key)
                ->whereNotNull('stage.product_id')
                ->when($this->filter && $this->filter !== 'all', fn (Builder $query) => $query->where('stage.product_id', $this->filter))
                ->select('stage.product_id', 'stage.visitor_id')
                ->distinct();

            if ($index > 0) {
                $this->requirePreviousStage($journeys, $keys, $index - 1, 'stage');
            }

            $counts[] = DB::query()->fromSub($journeys, 'journeys')->count();
        }

        return [
            'datasets' => [[
                'label' => 'Recorridos',
                'data' => $counts,
                'backgroundColor' => '#0c7667',
            ]],
            'labels' => array_values(Analytic::FUNNEL),
        ];
    }

    private function requirePreviousStage(Builder $query, array $keys, int $index, string $next): void
    {
        $query->whereExists(function (Builder $query) use ($keys, $index, $next) {
            $previous = 'stage_'.$index;
            $query->selectRaw('1')->from('analytics as '.$previous)
                ->where($previous.'.key', $keys[$index])
                ->whereColumn($previous.'.product_id', $next.'.product_id')
                ->whereColumn($previous.'.visitor_id', $next.'.visitor_id')
                ->whereColumn($previous.'.id', '<', $next.'.id');

            if ($index > 0) {
                $this->requirePreviousStage($query, $keys, $index - 1, $previous);
            }
        });
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
