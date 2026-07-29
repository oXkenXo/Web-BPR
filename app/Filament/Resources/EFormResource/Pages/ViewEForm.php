<?php

namespace App\Filament\Resources\EFormResource\Pages;

use App\Filament\Resources\EFormResource;
use App\Enums\EFormStatus;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewEForm extends ViewRecord
{
    protected static string $resource = EFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Terima')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->requiresConfirmation()
                ->modalHeading('Terima Pengajuan')
                ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui.')
                ->action(fn () => $this->record->update(['status' => EFormStatus::APPROVED]))
                ->visible(fn () => $this->record->status === EFormStatus::PENDING),
                
            Actions\Action::make('reject')
                ->label('Tolak')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->requiresConfirmation()
                ->modalHeading('Tolak Pengajuan')
                ->modalDescription('Apakah Anda yakin ingin menolak pengajuan ini? Status akan diubah menjadi Ditolak.')
                ->action(fn () => $this->record->update(['status' => EFormStatus::REJECTED]))
                ->visible(fn () => $this->record->status === EFormStatus::PENDING),
        ];
    }
}
