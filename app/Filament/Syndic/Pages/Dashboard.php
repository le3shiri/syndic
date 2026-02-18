<?php

namespace App\Filament\Syndic\Pages;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use App\Models\Residence;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('residence_id')
                    ->label('Filter by Residence')
                    ->options(function () {
                        return Residence::where('syndic_id', Auth::user()->syndic_id)
                            ->pluck('name', 'id');
                    })
                    ->placeholder('All Residences')
                    ->searchable(),
            ]);
    }
}
