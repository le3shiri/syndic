<?php

namespace App\Filament\Syndic\Resources\Residences\Pages;

use App\Filament\Syndic\Resources\Residences\ResidenceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResidence extends EditRecord
{
    protected static string $resource = ResidenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
