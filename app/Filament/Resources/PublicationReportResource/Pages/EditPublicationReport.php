<?php

namespace App\Filament\Resources\PublicationReportResource\Pages;

use App\Filament\Resources\PublicationReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPublicationReport extends EditRecord
{
    protected static string $resource = PublicationReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
