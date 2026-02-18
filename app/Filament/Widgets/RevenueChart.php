<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class RevenueChart extends ChartWidget
{
    protected ?string $heading = 'Revenue (Payments Validated)';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Trend::model(Payment::class)
            // Filter by validated payments if needed, but Trend package works on model creation/update usually.
            // For sum of amount, specific queries needed.
            // Let's use simple count for now or try to implement aggregate sum logic if supported or custom query later.
            // Trend supports sum.
            ->query(fn(\Illuminate\Database\Eloquent\Builder $query) => $query->where('status', 'validated'))
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('amount');

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'borderColor' => '#10b981',
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
