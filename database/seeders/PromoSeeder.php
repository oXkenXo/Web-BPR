<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Promotion::truncate();

        \App\Models\Promotion::create([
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
        
        \App\Models\Promotion::create([
            'title' => 'Promo Bunga Deposito Spesial Akhir Tahun',
            'slug' => 'promo-bunga-deposito-spesial',
            'description' => 'Dapatkan suku bunga deposito yang lebih tinggi dan menguntungkan. Waktu terbatas!',
            'is_active' => true,
            'show_on_home' => false,
        ]);
    }
}
