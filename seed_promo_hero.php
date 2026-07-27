<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$promo = App\Models\Promotion::create([
    'title' => 'Nikmati kemudahan pembukaan rekening Bank Kerta Raharja melalui aplikasi BDS Pay',
    'slug' => 'nikmati-kemudahan-bds-pay-promo',
    'description' => 'Proses cepat, praktis, dan aman — buka rekening kapan saja, cukup lewat smartphone kamu.',
    'start_date' => now(),
    'end_date' => now()->addYears(10),
    'is_active' => true,
    'show_on_home' => true,
]);

// Optionally delete the old News one
App\Models\News::where('slug', 'nikmati-kemudahan-bds-pay')->delete();

echo "Success creating hero promo.\n";
