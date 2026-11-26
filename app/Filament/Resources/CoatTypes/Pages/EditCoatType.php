<?php

namespace App\Filament\Resources\CoatTypes\Pages;

use App\Filament\Resources\CoatTypes\CoatTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCoatType extends EditRecord
{
    protected static string $resource = CoatTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
