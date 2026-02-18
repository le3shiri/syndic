<?php

namespace App\Filament\Resources\Syndics;

use App\Filament\Resources\Syndics\Pages\CreateSyndic;
use App\Filament\Resources\Syndics\Pages\EditSyndic;
use App\Filament\Resources\Syndics\Pages\ListSyndics;
use App\Filament\Resources\Syndics\Schemas\SyndicForm;
use App\Filament\Resources\Syndics\Tables\SyndicsTable;
use App\Models\Syndic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SyndicResource extends Resource
{
    protected static ?string $model = Syndic::class;

    public static function getNavigationIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable|null
    {
        return Heroicon::OutlinedRectangleStack;
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SyndicForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SyndicsTable::configure($table);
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
            'index' => ListSyndics::route('/'),
            'create' => CreateSyndic::route('/create'),
            'edit' => EditSyndic::route('/{record}/edit'),
        ];
    }
}
