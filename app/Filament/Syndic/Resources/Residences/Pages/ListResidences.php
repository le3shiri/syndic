<?php

namespace App\Filament\Syndic\Resources\Residences\Pages;

use App\Filament\Syndic\Resources\Residences\ResidenceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResidences extends ListRecords
{
    protected static string $resource = ResidenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
