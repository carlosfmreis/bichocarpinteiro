<?php

namespace App\Filament\Resources\CoatTypes\Pages;

use App\Filament\Resources\CoatTypes\CoatTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCoatTypes extends ListRecords
{
    protected static string $resource = CoatTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
