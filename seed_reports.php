<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

for($i=1; $i<=20; $i++) {
    App\Models\PublicationReport::create([
        'title' => 'Laporan Publikasi Dummy ' . $i,
        'year' => 2024 - floor($i/4),
        'period' => 'Triwulan ' . ($i % 4 + 1),
        'pdf_path' => 'dummy/lap' . $i . '.pdf',
        'published_at' => now()->subMonths($i)
    ]);
}
echo "Done seeding.";
