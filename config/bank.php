<?php

/*
|--------------------------------------------------------------------------
| Company / Bank Profile
|--------------------------------------------------------------------------
|
| Deploy-time constants that rarely change (legal name, regulatory info,
| static navigation structure). Content that admins edit day-to-day
| (promos, news, branch list) belongs in the database via Filament, not
| here. This file is the fallback source for App\Providers\ViewServiceProvider,
| which prefers values from the `settings` table when present.
|
*/

return [

    'legal_name' => env('BANK_LEGAL_NAME', 'PT. BPR Kerta Raharja (Perseroda)'),
    'short_name' => env('BANK_SHORT_NAME', 'Kerta Raharja'),

    'contact' => [
        'phone' => env('BANK_PHONE', '(022) 1234567'),
        'email' => env('BANK_EMAIL', 'info@bprkertaraharja.co.id'),
        'address' => env('BANK_ADDRESS', 'Jl. Contoh Alamat No. 123, Kota Bandung, Jawa Barat'),
    ],

    'social' => [
        'facebook' => env('BANK_SOCIAL_FACEBOOK'),
        'instagram' => env('BANK_SOCIAL_INSTAGRAM'),
        'whatsapp' => env('BANK_SOCIAL_WHATSAPP'),
        'youtube' => env('BANK_SOCIAL_YOUTUBE'),
        'tiktok' => env('BANK_SOCIAL_TIKTOK'),
    ],

    // Static top-level navigation. Dropdown children may point to a named
    // route ('route') or a plain url ('url') for pages that don't have a
    // controller yet.
    'navigation' => [
        ['label' => 'Home', 'route' => 'home'],
        [
            'label' => 'Tentang kami',
            'children' => [
                ['label' => 'Tentang Kami', 'route' => 'tentang-kami.index'],
                ['label' => 'Pengurus', 'route' => 'tentang-kami.pengurus'],
                ['label' => 'Laporan Keuangan', 'route' => 'reports.index'],
                ['label' => 'Promo Produk', 'route' => 'promotions.index'],
            ],
        ],
        [
            'label' => 'Produk',
            'children' => [
                ['label' => 'Pinjaman', 'url' => '/produk/pinjaman'],
                ['label' => 'Simpanan', 'url' => '/produk/simpanan'],
            ],
        ],
        ['label' => 'Layanan', 'route' => 'layanan.index'],
        ['label' => 'Informasi', 'route' => 'informasi.index'],
    ],
];
