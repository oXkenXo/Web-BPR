<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$catEkonomi = App\Models\Category::where('slug', 'berita-ekonomi')->first();
$catPublik = App\Models\Category::where('slug', 'berita-publik')->first();

$ekonomiNews = App\Models\News::where('category_id', $catEkonomi->id)->get();
$publikNews = App\Models\News::where('category_id', $catPublik->id)->get();

$ekoTitles = ['Pertumbuhan Ekonomi Kuartal 3', 'Penyesuaian Suku Bunga Deposito', 'Kinerja Positif BPR Tahun Ini'];
$pubTitles = ['Kegiatan Sosial Donor Darah BPR', 'Edukasi Literasi Keuangan di Sekolah', 'Program CSR BPR Peduli Lingkungan'];

foreach($ekonomiNews as $k => $n) {
    $n->update([
        'title' => $ekoTitles[$k % 3],
        'excerpt' => 'Informasi mengenai ' . $ekoTitles[$k % 3] . ' yang berdampak positif bagi nasabah.'
    ]);
}

foreach($publikNews as $k => $n) {
    $n->update([
        'title' => $pubTitles[$k % 3],
        'excerpt' => 'Kabar terbaru mengenai ' . $pubTitles[$k % 3] . ' yang diadakan minggu lalu.'
    ]);
}

echo "Dummy data updated.\n";
