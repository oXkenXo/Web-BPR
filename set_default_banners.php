<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use App\Models\Banner;
use App\Enums\BannerPosition;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$disk = Storage::disk('public');
$disk->makeDirectory('banners');

$defaults = [
    BannerPosition::HEADER_PENGURUS->value => [
        'source' => public_path('media/siluet.jpg'),
        'filename' => 'siluet.jpg'
    ],
    BannerPosition::HEADER_LAYANAN_CS->value => [
        'source' => public_path('media/gapura-soreang.jpg'),
        'filename' => 'gapura-soreang.jpg'
    ],
    BannerPosition::HEADER_LAYANAN_JEMPUT->value => [
        'source' => public_path('media/pemkab-bandung.jpg'),
        'filename' => 'pemkab-bandung.jpg'
    ],
    BannerPosition::HEADER_PINJAMAN->value => [
        'url' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1920&q=80',
        'filename' => 'pinjaman-bg.jpg'
    ],
    BannerPosition::HEADER_SIMPANAN->value => [
        'url' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1920&q=80',
        'filename' => 'simpanan-bg.jpg'
    ],
    BannerPosition::HEADER_LAPORAN->value => [
        'url' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=2070&q=80',
        'filename' => 'laporan-bg.jpg'
    ],
];

foreach ($defaults as $position => $data) {
    $targetPath = 'banners/' . $data['filename'];
    
    if (isset($data['source']) && file_exists($data['source'])) {
        $disk->put($targetPath, file_get_contents($data['source']));
    } elseif (isset($data['url'])) {
        $content = file_get_contents($data['url']);
        if ($content) {
            $disk->put($targetPath, $content);
        }
    }

    if ($disk->exists($targetPath)) {
        Banner::where('position', $position)->update(['image_path' => $targetPath]);
        echo "Updated $position with $targetPath\n";
    }
}
