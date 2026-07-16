<?php

namespace App\Filament\Resources\EFormResource\Pages;

use App\Filament\Resources\EFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEForm extends EditRecord
{
    protected static string $resource = EFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
