<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Payment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;

class LatestValidatedPayments extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 5;
    protected int|string|array $columnSpan = 'md';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $syndicId = Auth::user()->syndic_id;
                $residenceId = $this->filters['residence_id'] ?? null;

                $query = Payment::where('syndic_id', $syndicId)
                    ->where('status', 'validated')
                    ->latest('paid_at')
                    ->limit(10);

                if ($residenceId) {
                    $query->whereHas('invoice', fn($q) => $q->where('residence_id', $residenceId));
                }

                return $query;
            })
            ->columns([
                Tables\Columns\TextColumn::make('invoice.unit.unit_number')->label('Unit'),
                Tables\Columns\TextColumn::make('amount')->money('mad'),
                Tables\Columns\TextColumn::make('paid_at')->date(),
                Tables\Columns\TextColumn::make('method'),
            ])
            ->paginated(false);
    }
}
