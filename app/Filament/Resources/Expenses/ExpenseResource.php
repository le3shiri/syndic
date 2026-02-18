<?php

namespace App\Filament\Resources\Expenses;

use App\Filament\Resources\Expenses\Pages\ListExpenses;
use App\Models\Expense;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;
    public static function getNavigationIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'heroicon-o-currency-dollar';
    }
    public static function getNavigationGroup(): ?string
    {
        return 'Finance';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('syndic.name')->searchable()->label('Syndic'),
                TextColumn::make('residence.name')->searchable()->label('Residence'),
                TextColumn::make('amount')->money('mad'),
                TextColumn::make('date')->date(),
                TextColumn::make('category'),
            ])
            ->filters([
                SelectFilter::make('category'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExpenses::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
