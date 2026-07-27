<?php

namespace App\Filament\Resources\PromotionResource\Pages;

use App\Filament\Resources\PromotionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPromotions extends ListRecords
{
    protected static string $resource = PromotionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset_default')
                ->label('Reset Data Bawaan')
                ->color('danger')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reset Semua Data Promo?')
                ->modalDescription('Apakah kamu yakin? Ini akan menghapus SEMUA data promo yang ada dan mengembalikannya ke data contoh (BDS Pay, dll).')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'PromoSeeder']);
                    \Illuminate\Support\Facades\Cache::forget('promotions.active');
                    \Illuminate\Support\Facades\Cache::forget('promotions.hero_info');
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Berhasil di-reset ke data bawaan!')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
