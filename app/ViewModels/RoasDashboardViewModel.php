<?php

namespace App\ViewModels;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoasDashboardViewModel
{
    // Usamos una colección interna para los cálculos (KPIs, Charts, etc.)
    protected Collection $items;

    public function __construct(
        protected mixed $transactions
    ) {
        // Si recibimos un paginador, extraemos la colección de items
        // Si es una colección, la usamos directamente.
        $this->items = $transactions instanceof LengthAwarePaginator 
            ? collect($transactions->items()) 
            : $transactions;
    }

    /**
     * Retorna el objeto original (útil para ->links() en la vista)
     */
    public function transactions(): mixed
    {
        return $this->transactions;
    }

    public function hasData(): bool
    {
        return $this->items->isNotEmpty();
    }

    public function hasDeficit(): bool
    {
        return $this->totalSpend() > $this->totalRevenue();
    }

    /**
     * IMPORTANTE: Todos los cálculos ahora usan $this->items
     */
    public function averageRoas(): float
    {
        return (float) $this->items->avg('roas') ?? 0;
    }

    public function totalRevenue(): float
    {
        return (float) $this->items->sum('revenue');
    }

    public function totalSpend(): float
    {
        return (float) $this->items->sum('spend');
    }

    public function averageCpa(): float
    {
        return (float) $this->items->avg('cpa') ?? 0;
    }

    public function statusColor(): string
    {
        return $this->totalRevenue() >= $this->totalSpend() ? 'green' : 'red';
    }

    public function borderClass(): string
    {
        return $this->totalRevenue() >= $this->totalSpend()
            ? 'border-green-500'
            : 'border-red-500';
    }

    public function getRevenueClass(float $revenue, float $spend): string
    {
        if ($revenue <= 0) return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';

        return $revenue >= $spend
            ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
            : 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400';
    }

    public function getChartData(): array
    {
        $data = $this->items
            ->groupBy(function ($item) {
                return $item->date instanceof \Carbon\Carbon
                    ? $item->date->format('Y-m-d')
                    : substr((string)$item->date, 0, 10);
            })
            ->map(function ($items) {
                return [
                    'revenue' => (float) $items->sum('revenue'),
                    'spend'   => (float) $items->sum('spend'),
                ];
            })
            ->sortKeys();

        return [
            'labels'  => $data->keys()->values()->toArray(),
            'revenue' => $data->pluck('revenue')->values()->toArray(),
            'spend'   => $data->pluck('spend')->values()->toArray(),
        ];
    }

    public function getSummaryStats(): array
    {
        return [
            'revenue' => $this->items->pluck('revenue')->map(fn($v) => (float)$v)->toArray(),
            'spend'   => $this->items->pluck('spend')->map(fn($v) => (float)$v)->toArray(),
        ];
    }
}