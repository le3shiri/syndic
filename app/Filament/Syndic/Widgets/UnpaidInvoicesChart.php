<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class UnpaidInvoicesChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Unpaid Invoices';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $syndicId = Auth::user()->syndic_id;
        $residenceId = $this->filters['residence_id'] ?? null;

        $query = Invoice::where('syndic_id', $syndicId)->where('status', 'unpaid');

        if ($residenceId) {
            $query->where('residence_id', $residenceId);
        }

        $data = Trend::query($query)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Unpaid Invoices Count',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'backgroundColor' => '#ef4444',
                    'borderColor' => '#ef4444',
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
