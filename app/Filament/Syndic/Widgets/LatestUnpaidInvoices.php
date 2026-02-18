<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Invoice;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;

class LatestUnpaidInvoices extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 6;
    protected int|string|array $columnSpan = 'md';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $syndicId = Auth::user()->syndic_id;
                $residenceId = $this->filters['residence_id'] ?? null;

                $query = Invoice::where('syndic_id', $syndicId)
                    ->where('status', 'unpaid')
                    ->latest('due_date')
                    ->limit(10);

                if ($residenceId) {
                    $query->where('residence_id', $residenceId);
                }

                return $query;
            })
            ->columns([
                Tables\Columns\TextColumn::make('unit.unit_number')->label('Unit'),
                Tables\Columns\TextColumn::make('user.name')->label('Owner'),
                Tables\Columns\TextColumn::make('amount')->money('mad'),
                Tables\Columns\TextColumn::make('due_date')->date(),
            ])
            ->paginated(false);
    }
}
