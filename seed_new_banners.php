<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

\App\Models\Banner::firstOrCreate(
    ['position' => \App\Enums\BannerPosition::HEADER_PROMO],
    ['title' => 'Promo', 'sort_order' => 8, 'is_active' => true]
);

\App\Models\Banner::firstOrCreate(
    ['position' => \App\Enums\BannerPosition::HEADER_BERITA_EKONOMI],
    ['title' => 'Berita Ekonomi', 'sort_order' => 9, 'is_active' => true]
);

\App\Models\Banner::firstOrCreate(
    ['position' => \App\Enums\BannerPosition::HEADER_BERITA_PUBLIK],
    ['title' => 'Berita Publik', 'sort_order' => 10, 'is_active' => true]
);

echo "Done\n";
