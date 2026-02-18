<?php

namespace App\Filament\Resources\Syndics\Pages;

use App\Filament\Resources\Syndics\SyndicResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSyndic extends EditRecord
{
    protected static string $resource = SyndicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
