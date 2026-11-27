<?php

namespace App\Filament\Resources\EyeColors;

use App\Enums\NavigationGroup;
use App\Filament\Resources\EyeColors\Pages\CreateEyeColor;
use App\Filament\Resources\EyeColors\Pages\EditEyeColor;
use App\Filament\Resources\EyeColors\Pages\ListEyeColors;
use App\Filament\Resources\EyeColors\Schemas\EyeColorForm;
use App\Filament\Resources\EyeColors\Tables\EyeColorsTable;
use App\Models\EyeColor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EyeColorResource extends Resource
{
    protected static ?string $model = EyeColor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?string $modelLabel = 'cor dos olhos';

    protected static ?string $pluralModelLabel = 'cores dos olhos';

    protected static string | UnitEnum | null $navigationGroup = NavigationGroup::Settings;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return EyeColorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EyeColorsTable::configure($table);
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
            'index' => ListEyeColors::route('/'),
            'create' => CreateEyeColor::route('/create'),
            'edit' => EditEyeColor::route('/{record}/edit'),
        ];
    }
}
