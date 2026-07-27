<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cat = App\Models\Category::firstOrCreate(['name' => 'Informasi Publik', 'slug' => 'informasi-publik']);

$news = App\Models\News::create([
    'title' => 'Nikmati kemudahan pembukaan rekening Bank Kerta Raharja melalui aplikasi BDS Pay',
    'slug' => 'nikmati-kemudahan-bds-pay',
    'excerpt' => 'Proses cepat, praktis, dan aman — buka rekening kapan saja, cukup lewat smartphone kamu.',
    'content' => 'Gunakan Aplikasi BDS Pay untuk pembukaan rekening cepat kapan saja & di mana saja. Proses mudah, cukup dari rumah!',
    'published_at' => now(),
    'is_active' => true,
    'show_on_home' => true,
    'category_id' => $cat->id
]);

echo "Success creating hero news.\n";
