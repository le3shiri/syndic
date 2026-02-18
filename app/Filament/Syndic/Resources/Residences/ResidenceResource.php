<?php

namespace App\Filament\Syndic\Resources\Residences;

use App\Filament\Syndic\Resources\Residences\Pages\CreateResidence;
use App\Filament\Syndic\Resources\Residences\Pages\EditResidence;
use App\Filament\Syndic\Resources\Residences\Pages\ListResidences;
use App\Filament\Syndic\Resources\Residences\Schemas\ResidenceForm;
use App\Filament\Syndic\Resources\Residences\Tables\ResidencesTable;
use App\Models\Residence;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ResidenceResource extends Resource
{
    protected static ?string $model = Residence::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('syndic_id', auth()->user()->syndic_id);
    }

    public static function form(Schema $schema): Schema
    {
        return ResidenceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResidencesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResidences::route('/'),
            'create' => CreateResidence::route('/create'),
            'edit' => EditResidence::route('/{record}/edit'),
        ];
    }
}
