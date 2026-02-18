<?php

namespace App\Filament\Syndic\Resources\Units;

use App\Filament\Syndic\Resources\Units\Pages\CreateUnit;
use App\Filament\Syndic\Resources\Units\Pages\EditUnit;
use App\Filament\Syndic\Resources\Units\Pages\ListUnits;
use App\Filament\Syndic\Resources\Units\Schemas\UnitForm;
use App\Filament\Syndic\Resources\Units\Tables\UnitsTable;
use App\Models\Unit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'unit_number';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('residence', function ($query) {
            $query->where('syndic_id', auth()->user()->syndic_id);
        });
    }

    public static function form(Schema $schema): Schema
    {
        return UnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnitsTable::configure($table);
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
            'index' => ListUnits::route('/'),
            'create' => CreateUnit::route('/create'),
            'edit' => EditUnit::route('/{record}/edit'),
        ];
    }
}
