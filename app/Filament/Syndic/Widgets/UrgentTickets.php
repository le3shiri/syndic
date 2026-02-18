<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Ticket;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;

class UrgentTickets extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 7;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $syndicId = Auth::user()->syndic_id;
                $residenceId = $this->filters['residence_id'] ?? null;

                $query = Ticket::where('syndic_id', $syndicId)
                    ->where('priority', 'high')
                    ->whereNotIn('status', ['closed', 'resolved', 'done']) // Adjust based on model
                    ->latest();

                if ($residenceId) {
                    $query->where('residence_id', $residenceId);
                }

                return $query;
            })
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('residence.name')->label('Residence'),
                Tables\Columns\TextColumn::make('user.name')->label('Reporter'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('created_at')->since(),
            ]);
    }
}
