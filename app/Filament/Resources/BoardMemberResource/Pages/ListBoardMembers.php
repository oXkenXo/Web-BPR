<?php

namespace App\Filament\Resources\BoardMemberResource\Pages;

use App\Filament\Resources\BoardMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBoardMembers extends ListRecords
{
    protected static string $resource = BoardMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset_default')
                ->label('Reset Data Bawaan')
                ->color('danger')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reset Semua Pengurus?')
                ->modalDescription('Apakah kamu yakin? Ini akan menghapus seluruh data pengurus saat ini dan mengembalikannya ke data bawaan.')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'BoardMemberSeeder']);
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Berhasil di-reset ke data bawaan!')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
