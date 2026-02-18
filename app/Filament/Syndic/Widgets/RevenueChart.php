<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class RevenueChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Revenue (Validated Payments)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $syndicId = Auth::user()->syndic_id;
        $residenceId = $this->filters['residence_id'] ?? null;

        $query = Payment::where('syndic_id', $syndicId)->where('status', 'validated');

        if ($residenceId) {
            $query->whereHas('invoice', fn($q) => $q->where('residence_id', $residenceId));
        }

        $data = Trend::query($query)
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
                    'backgroundColor' => '#10b98120',
                    'fill' => true,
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
