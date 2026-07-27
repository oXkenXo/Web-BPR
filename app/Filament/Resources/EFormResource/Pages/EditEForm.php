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
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
            Actions\DeleteAction::make(),
        ];
    }
}
