<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset_default')
                ->label('Reset Data Bawaan')
                ->color('danger')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reset Semua Kategori?')
                ->modalDescription('Apakah kamu yakin? Ini akan menghapus semua kategori yang ada dan mengembalikannya ke "Berita Ekonomi" dan "Berita Publik". CATATAN: Ini juga akan me-reset Berita karena kategori lama akan terhapus.')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'CategorySeeder']);
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Berhasil di-reset ke kategori bawaan!')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
