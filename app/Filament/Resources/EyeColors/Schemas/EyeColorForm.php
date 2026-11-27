<?php

namespace App\Filament\Resources\EyeColors\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EyeColorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('description')
                    ->label('Descrição')
                    ->required(),
                ColorPicker::make('color')
                    ->label('Cor')
                    ->required(),
            ]);
    }
}
