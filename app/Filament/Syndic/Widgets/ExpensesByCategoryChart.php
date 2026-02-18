<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Expense;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class ExpensesByCategoryChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Expenses by Category (This Month)';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $syndicId = Auth::user()->syndic_id;
        $residenceId = $this->filters['residence_id'] ?? null;

        $query = Expense::where('syndic_id', $syndicId)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year);

        if ($residenceId) {
            $query->where('residence_id', $residenceId);
        }

        $data = $query->selectRaw('category, sum(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return [
            'datasets' => [
                [
                    'label' => 'Expenses',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#ec4899',
                        '#6366f1'
                    ],
                ],
            ],
            'labels' => $data->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
