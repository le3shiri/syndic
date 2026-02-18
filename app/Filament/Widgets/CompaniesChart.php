<?php

namespace App\Filament\Widgets;

use App\Models\Syndic;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class CompaniesChart extends ChartWidget
{
    protected ?string $heading = 'New Syndic Companies';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = Trend::model(Syndic::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'New Companies',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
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
