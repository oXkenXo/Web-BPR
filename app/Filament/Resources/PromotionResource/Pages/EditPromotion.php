<?php

namespace App\Filament\Resources\PromotionResource\Pages;

use App\Filament\Resources\PromotionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPromotion extends EditRecord
{
    protected static string $resource = PromotionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('fill_default')
                ->label('Isi Data Bawaan (BDS Pay)')
                ->color('info')
                ->icon('heroicon-o-document-text')
                ->action(function () {
                    $this->form->fill([
                        'title' => 'Nikmati kemudahan pembukaan rekening Bank Kerta Raharja melalui aplikasi BDS Pay',
                        'slug' => 'nikmati-kemudahan-bds-pay',
                        'description' => 'Proses cepat, praktis, dan aman — buka rekening kapan saja, cukup lewat smartphone kamu.',
                        'image_path' => 'media/iklan.webp',
                        'is_active' => true,
                        'show_on_home' => true,
                        'features' => [
                            ['feature' => 'Proses mudah & nyaman'],
                            ['feature' => 'Kapan & di mana saja'],
                            ['feature' => 'Cukup via smartphone'],
                            ['feature' => 'Perbankan digital'],
                        ],
                        'button_1_label' => 'Pembukaan Rekening',
                        'button_1_url' => '/eform',
                        'button_2_label' => 'Pelajari BDS Pay',
                        'button_2_url' => '#about',
                    ]);
                }),
            Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
            Actions\DeleteAction::make(),
        ];
    }
}
