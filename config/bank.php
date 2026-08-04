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

    'logo' => env('BANK_LOGO', '/images/logo-burung.webp'),

    'contact' => [
        'phone' => env('BANK_PHONE', '(022) 589 3334'),
        'email' => env('BANK_EMAIL', 'info@bankkertaraharja.co.id'),
        'address' => env('BANK_ADDRESS', 'Jl. Raya Soreang No. 26, Soreang, Kabupaten Bandung 40912'),
    ],

    'social' => [
        'facebook' => env('BANK_SOCIAL_FACEBOOK', 'https://www.facebook.com/bprkertaraharjaofficial'),
        'instagram' => env('BANK_SOCIAL_INSTAGRAM', 'https://www.instagram.com/bprkertaraharja_official/'),
        'whatsapp' => env('BANK_SOCIAL_WHATSAPP', 'https://api.whatsapp.com/send/?phone=6282119536338&text=%23Halo%20BPR%20KR&app_absent=0'),
        'youtube' => env('BANK_SOCIAL_YOUTUBE', 'https://www.youtube.com/channel/UC0QiVCLB4j36XPcsSIqFGUQ'),
        'tiktok' => env('BANK_SOCIAL_TIKTOK', 'https://www.tiktok.com/@bprkertaraharja_official'),
        'twitter' => env('BANK_SOCIAL_TWITTER'),
    ],

    'apps' => [
        'bds_pay_playstore_url' => env('BANK_BDS_PAY_PLAYSTORE_URL', 'https://play.google.com/store/apps/details?id=com.bm.sc.bdspay'),
        'bpr_kr_playstore_url' => env('BANK_BPR_KR_PLAYSTORE_URL', 'https://play.google.com/store/apps/details?id=com.app.bprkertaraharjamobile&pcampaignid=web_share'),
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
