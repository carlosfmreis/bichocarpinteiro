<?php

namespace App\Filament\Resources\CoatTypes\Tables;

use App\Utils\DateTimeUtils;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoatTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("description")
                    ->label("Descrição")
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Criado a')
                    ->dateTime(DateTimeUtils::$date_time_format)
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Atualizado a')
                    ->dateTime(DateTimeUtils::$date_time_format)
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
