<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$product = Product::where('slug', 'tabungan-simapan')->orWhere('slug', 'tabungan-simapan-bedas')->first();
if ($product) {
    $product->name = 'Tabungan Simapan Bedas';
    $product->slug = 'tabungan-simapan-bedas';
    $product->description = '<p>Tabungan Simapan Haji merupakan produk simpanan yang dirancang untuk membantu masyarakat merencanakan dan mempersiapkan biaya ibadah haji secara bertahap. Dengan menabung secara rutin, nasabah dapat mengelola keuangan dengan lebih disiplin sehingga target dana untuk mewujudkan ibadah haji dapat tercapai sesuai rencana. Tabungan ini memberikan kemudahan bagi nasabah dalam menyisihkan dana secara berkala, dengan proses pembukaan rekening yang mudah serta pelayanan yang aman dan terpercaya. Dana simpanan dikelola secara profesional dan dijamin oleh Lembaga Penjamin Simpanan (LPS) sesuai dengan syarat dan ketentuan yang berlaku.</p>
<p class="mt-4 font-bold text-gray-900">Manfaat dan Keunggulan</p>
<ol class="list-decimal pl-5 space-y-1">
<li>Membantu merencanakan biaya ibadah haji secara bertahap.</li>
<li>Mendorong kebiasaan menabung secara rutin dan terencana.</li>
<li>Proses pembukaan rekening mudah.</li>
<li>Dana aman karena dijamin LPS sesuai ketentuan yang berlaku.</li>
<li>Dilayani oleh PT Bank Perekonomian Rakyat Kerta Raharja (Perseroda) yang berizin dan diawasi oleh OJK.</li>
</ol>';
    $product->features = null;
    $product->requirements = null;
    $product->terms = null;
    $product->save();
    echo "Updated: {$product->slug}\n";
} else {
    echo "Not found.\n";
}
