<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

for($i=1; $i<=4; $i++) {
    App\Models\Promotion::updateOrCreate(
        ['slug' => 'promo-spesial-bpr-kr-' . $i],
        [
            'title' => 'Promo Spesial BPR KR ' . $i,
            'content' => 'Deskripsi promo spesial ' . $i,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'image_path' => 'media/promo' . (($i % 2) + 1) . '.png',
            'is_active' => true
        ]
    );
}
echo "Done seeding promotions.";
