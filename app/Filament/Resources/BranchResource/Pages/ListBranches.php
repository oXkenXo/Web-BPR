<?php

namespace App\Filament\Resources\BranchResource\Pages;

use App\Filament\Resources\BranchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBranches extends ListRecords
{
    protected static string $resource = BranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset_default')
                ->label('Reset Data Bawaan')
                ->color('danger')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reset Semua Kantor Cabang?')
                ->modalDescription('Apakah kamu yakin? Ini akan menghapus seluruh data kantor cabang saat ini dan mengembalikannya ke data bawaan.')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'BranchSeeder']);
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Berhasil di-reset ke data bawaan!')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
