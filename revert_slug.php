<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$product = \App\Models\Product::where('slug', 'tabungan-simapan-bedas')->first();
if ($product) {
    $product->slug = 'tabungan-simapan';
    $product->save();
    echo "Reverted slug back to tabungan-simapan\n";
} else {
    echo "Product not found\n";
}
