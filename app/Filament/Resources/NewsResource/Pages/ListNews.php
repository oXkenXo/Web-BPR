<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset_default')
                ->label('Reset Data Bawaan')
                ->color('danger')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reset Semua Data Berita?')
                ->modalDescription('Apakah kamu yakin? Ini akan menghapus SEMUA data berita yang ada dan mengembalikannya ke data contoh (HUT Bank, dll).')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'NewsSeeder']);
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Berhasil di-reset ke data bawaan!')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
