<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class PaymentsChart extends ChartWidget
{
    protected ?string $heading = 'Payments Status';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $validated = Payment::where('status', 'validated')->count();
        $pending = Payment::where('status', 'pending')->count();
        $rejected = Payment::where('status', 'rejected')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Payments',
                    'data' => [$validated, $pending, $rejected],
                    'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444'],
                ],
            ],
            'labels' => ['Validated', 'Pending', 'Rejected'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
