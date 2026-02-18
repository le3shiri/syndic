<?php

namespace App\Filament\Resources\Residences;

use App\Filament\Resources\Residences\Pages\ListResidences;
use App\Models\Residence;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class ResidenceResource extends Resource
{
    protected static ?string $model = Residence::class;
    public static function getNavigationIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'heroicon-o-home-modern';
    }
    public static function getNavigationGroup(): ?string
    {
        return 'Operations';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('syndic.name')->searchable()->label('Syndic'),
                TextColumn::make('city')->searchable()->sortable(),
                TextColumn::make('units_count')->counts('units')->label('Units'),
            ])
            ->filters([
                SelectFilter::make('syndic')
                    ->relationship('syndic', 'name'),
            ])
            ->actions([
                // Read Only
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResidences::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
