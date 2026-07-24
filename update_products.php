<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$products = [
    ['type' => 'saving', 'name' => 'Tabungan Serbaguna', 'image_path' => 'products/simpanan_tabungan_serbaguna_bedas.jpeg'],
    ['type' => 'saving', 'name' => 'Tabungan Kotak Mas', 'image_path' => 'products/simpanan_tabungan_kotak_mas_bedas.jpeg'],
    ['type' => 'saving', 'name' => 'Simpanan Pelajar', 'image_path' => 'products/simpanan_simpanan_pelajar_bedas.jpeg'],
    ['type' => 'saving', 'name' => 'Tabungan Simapan', 'image_path' => 'products/simpanan_tabugan_simapan_bedas.jpeg'],
    
    ['type' => 'loan', 'name' => 'Kredit Juara Bedas', 'image_path' => 'products/pinjaman_kredit_juara_bedas.jpeg'],
    ['type' => 'loan', 'name' => 'Kredit Resapan', 'image_path' => 'products/pinjaman_kredit_resapan.jpg'],
    ['type' => 'loan', 'name' => 'Kredit Silantap', 'image_path' => 'products/pinjaman_kredit_silantap.jpeg'],
    ['type' => 'loan', 'name' => 'Kredit Multiguna', 'image_path' => 'products/pinjaman_kredit_multiguna.jpeg'],
    ['type' => 'loan', 'name' => 'Kredit LKM', 'image_path' => 'products/pinjaman_kredit_lkm.jpeg'],
    ['type' => 'loan', 'name' => 'Kredit Mikro Perumahan', 'image_path' => 'products/pinjaman_mikro_perumahan.png'],
    ['type' => 'loan', 'name' => 'Kredit Rekening Koran', 'image_path' => 'products/pinjaman_kredit_rekening_koran.jpeg'],
];

Product::truncate();

foreach ($products as $p) {
    Product::create([
        'type' => $p['type'],
        'name' => $p['name'],
        'slug' => Str::slug($p['name']),
        'image_path' => $p['image_path'],
        'is_active' => true,
    ]);
}

echo "Products populated successfully!\n";
