<?php

namespace App\Filament\Resources\Syndics\Pages;

use App\Filament\Resources\Syndics\SyndicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSyndics extends ListRecords
{
    protected static string $resource = SyndicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
