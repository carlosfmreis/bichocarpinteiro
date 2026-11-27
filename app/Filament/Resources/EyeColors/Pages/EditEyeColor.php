<?php

namespace App\Filament\Resources\EyeColors\Pages;

use App\Filament\Resources\EyeColors\EyeColorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEyeColor extends EditRecord
{
    protected static string $resource = EyeColorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
