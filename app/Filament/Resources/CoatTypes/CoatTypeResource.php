<?php

namespace App\Filament\Resources\CoatTypes;

use App\Enums\NavigationGroup;
use App\Filament\Resources\CoatTypes\Pages\CreateCoatType;
use App\Filament\Resources\CoatTypes\Pages\EditCoatType;
use App\Filament\Resources\CoatTypes\Pages\ListCoatTypes;
use App\Filament\Resources\CoatTypes\Schemas\CoatTypeForm;
use App\Filament\Resources\CoatTypes\Tables\CoatTypesTable;
use App\Models\CoatType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CoatTypeResource extends Resource
{
    protected static ?string $model = CoatType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScissors;

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?string $modelLabel = 'tipo de pêlo';

    protected static ?string $pluralModelLabel = 'tipos de pêlo';

    protected static string | UnitEnum | null $navigationGroup = NavigationGroup::Settings;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return CoatTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoatTypesTable::configure($table);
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
            'index' => ListCoatTypes::route('/'),
            'create' => CreateCoatType::route('/create'),
            'edit' => EditCoatType::route('/{record}/edit'),
        ];
    }
}
