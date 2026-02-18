<?php

namespace App\Filament\Syndic\Resources\Units\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('residence_id')
                    ->required()
                    ->numeric(),
                TextInput::make('owner_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('unit_number')
                    ->required(),
                TextInput::make('floor')
                    ->numeric()
                    ->default(null),
                TextInput::make('type')
                    ->required()
                    ->default('Appartement'),
                TextInput::make('tantiemes')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
