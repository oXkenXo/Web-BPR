<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$disclaimer = '<p><em>Disclaimer:</em></p><ul class="list-disc pl-5 space-y-1 mt-2"><li><em><strong>E-voucher</strong> adalah produk/jasa dari pihak ketiga. Dalam hal terdapat kendala dalam redeem dan penggunaan e-voucher maka nasabah dapat menghubungi <strong>Call Center (022) 589 3334, Whatsapp <a href="tel:+6282119536338" class="text-secondary-600">+62821-1953-6338</a></strong> atau Email : <strong><a href="mailto:info@bankkertaraharja.co.id" class="text-secondary-600">info@bankkertaraharja.co.id</a></strong>.</em></li><li><em><strong>BPR BKR</strong> sewaktu-waktu berdasarkan pertimbangan <strong>BPR BKR</strong> berhak untuk mendiskualifikasi Nasabah yang terbukti atau terindikasi melakukan kecurangan (fraud), melanggar peraturan perundang-undangan yang berlaku dan/atau melakukan manipulasi yang disengaja lainnya sehubungan dengan pelaksanaan program.</em></li></ul>';

$data = [
    'kredit-mikro-perumahan' => [
        'description' => '<p>Pinjaman Mikro Perumahan diberikan kepada perorangan yang berstatus karyawan, wirausahawan, dan profesional, berikut syarat yang ditetapkan oleh BPR KR :</p>
<h3 class="text-lg font-bold mt-6 mb-2">Dokumen Legalitas Debitur</h3>
<p>Foto Copy dari :</p>
<ul class="list-disc pl-5 space-y-1">
<li>KTP Debitur dan/ atau Pasangan</li>
<li>Kartu Keluarga</li>
<li>Akta Nikah/cerai/pisah Harta (apabila ada)</li>
<li>Nomor Pokok Wajib Pajak (NPWP)</li>
<li>Perijinan Usaha, seperti SIUP/TDP/Min SKDU ( untuk karyawan dan UKD tidak Diwajibkan)</li>
</ul>
<h3 class="text-lg font-bold mt-6 mb-2">Dokumen Keuangan</h3>
<p><strong>Perorangan dan/ atau Karyawan:</strong> Fotocopy rek. Giro/Tabungan min. 3 bulan terakhir dari semua bank yang digunakan. Slip Gaji/surat keterangan Kerja / SK karyawan, untuk status karyawan.</p>
<h2 class="text-xl font-bold mt-8 mb-4">Pinjaman Perusahaan/Badan Usaha</h2>
<p>Pinjaman Perusahaan/Badan usaha diberikan kepada badan usaha yang umumnya sudah berjalan ≥ 2 Tahun, nah berikut syarat yang ditetapkan oleh BPR untuk kategori nasabah ini.</p>
<h3 class="text-lg font-bold mt-6 mb-2">Dokumen Legalitas Debitur</h3>
<div class="overflow-x-auto my-4">
<table class="min-w-full divide-y divide-gray-200 border">
<thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider border-r">Persyaratan Dokumen</th><th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Usaha Dagang/CV</th></tr></thead>
<tbody class="bg-white divide-y divide-gray-200">
<tr><td class="px-6 py-2 border-r">Fotocopy KTP Pengurus</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Nomor Pokok Wajib Pajak (NPWP)</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Tanda Daftar Perusahaan (TDP)</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Surat Ijin Usaha Perdagangan (SIUP)</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Surat Keterangan Domisili</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Akta Pendirian & Perubahan-Perubahannya</td><td class="px-6 py-2 text-center">X</td></tr>
<tr><td class="px-6 py-2 border-r">Fotocopy Bukti pendaftaran di Pengadilan Negeri/ Instansi terkait</td><td class="px-6 py-2 text-center">X</td></tr>
</tbody>
</table>
</div>
<h3 class="text-lg font-bold mt-6 mb-2">Dokumen Laporan Keuangan</h3>
<ul class="list-disc pl-5 space-y-1 mb-2">
<li>Badan Usaha Perorangan (Usaha Dagang/UD)</li>
<li>Badan Usaha Non Badan Hukum (Persekutuan Komanditer/CV)</li>
</ul>
<p>Fotocopy Data Keuangan Terkini (2 tahun terakhir minimum untuk nasabah Badan Hukum)</p>
<h3 class="text-lg font-bold mt-6 mb-2">Dokumen Agunan</h3>
<p><strong>AJB/SHM/SHGB dan BPKB :</strong> Sertifikat Asli (SHM/SHGB)Minimal Fotocopy IMB (jika tidak ada, maka rasio jaminan max. 50%) Fotocopy PBB terakhir SHM/SHGB dan BPKB kendaraan (Gabungan) .</p>',
    ],
    'kredit-rekening-koran' => [
        'description' => '<p>Kredit Rekening Koran adalah solusi pembiayaan modal kerja yang fleksibel untuk membantu kelancaran operasional usaha. Nasabah dapat menggunakan dana sesuai kebutuhan dan melakukan pembayaran kembali secara bertahap selama masih dalam batas plafon kredit yang telah disetuju</p>
<p class="mt-4 font-bold">Ketentuan:</p>
<ul class="list-disc pl-5 space-y-1">
<li>Suku Bunga : Kompetitif dengan Bank lain</li>
<li>Provisi : 0,5% s.d 2% dari plafond</li>
<li>Plafon Kredit : Rp. 50.000.000,- s.d 3.000.000.000,-</li>
<li>Repayment Retention : disesuaikan dengan jangka waktu</li>
<li>JangkaWaktu : Maksimal 1 tahun</li>
<li>Agunan : ASLI SHM, SHGB,AJB dan BPKB</li>
<li>Perjanjian Kredit : Waarmerking/Legalisasi/Notariil</li>
<li>Penalty Pelunasan dipercepat : 0,5% dari plafon yang dilunasi</li>
<li>Outstanding digunakan : Minimal 50% setiap bulan, jika kurang dikenakan denda satu per mille dari plafon yang tidak digunakan</li>
</ul>',
    ],
    'tabungan-serbaguna' => [
        'description' => '<p>Tabungan yang diperuntukan bagi masyarakat umum baik perorangan non perorangan (badan usaha/badan hukum) maupun <strong>JOINT ACCOUNT</strong> sesuai dengan ketentuan yang berlaku</p>
<p class="mt-4"><strong>Adapun persyaratan dan ketentuan sebagai berikut:</strong></p>
<ul class="list-disc pl-5 space-y-1 mb-6">
<li>Calon Nasabah adalah perorangan.</li>
<li>Pembukaan rekening diperuntukan bagi nasabah WNI.</li>
<li>Mengisi dan menandatangani formulir permohonan pembukaan rekening.</li>
<li>Pembukaan rekening tabungan tidak dikenakan biaya materai.</li>
<li>Membawa dokumen yang diperlukan.</li>
<li>Setoran Awal sebesar Rp. 20.000,-</li>
<li>Setoran selanjutnya bebas</li>
<li>Saldo minimal yang dikenakan bunga sebesar Rp. 25.000,-</li>
<li>Saldo minimal setelah penarikan (saldo mengendap) sebesar Rp. 25.000</li>
<li>Biaya administrasi bulanan sebesar Rp. 1.000,-</li>
<li>Penggantian buku tabungan baik rusak, hilang maupun habis sebesar Rp. 3.000,-</li>
<li>Biaya Penutupan Rekening sebesar Rp. 15.000,-</li>
<li>Perhitungan bunga dihitung secara harian</li>
<li>Khusus untuk penabung yang memiliki pinjaman, Bank melakukan pemblokiran saldo tabungan sesuai dengan peraturan perkreditan</li>
<li><strong>Tabungan Yatim Piatu/Panti Asuhan, Tabungan PMI, Tabungan Rekreasi, Tabungan Investasi, Tabugnan Kelompok Tani, Tabungan Bencana Alam, Tabungan Infaq, Shadaqoh, Zakat dan Tabungan lain yang berhubungan dengan kelompok, Bencana Alam atau Kegiatan Social lainya bebas biaya pembukaan buku tabungan baru.</strong></li>
<li>Tingkat suku bunga tabungan dari Rp. 25.000 s/d Rp. 2.500.000,- sebesar 2,5%</li>
</ul>
' . $disclaimer,
    ],
    'tabungan-kotak-mas' => [
        'description' => '<p>Tabungan yang diperuntukan bagi perorangan baik untuk umum atau anak sekolah, pelajar atau mahasiswa serta lembaga-lembaga dengan ketentuan dan persyaratan khusus yaitu setoran tabungan dilakukan secara jemput dana atau datang sendiri.</p>
<p class="mt-4"><strong>Adapun persyaratan dan ketentuan sebagai berikut:</strong></p>
<ul class="list-disc pl-5 space-y-1 mb-6">
<li>Calon Nasabah adalah perorangan.</li>
<li>Pembukaan rekening diperuntukan bagi nasabah WNI.</li>
<li>Mengisi dan menandatangani formulir permohonan pembukaan rekening.</li>
<li>Pembukaan rekening tabungan tidak dikenakan biaya materai.</li>
<li>Membawa dokumen yang diperlukan.</li>
<li>Setoran Awal sebesar Rp. 20.000,-</li>
<li>Setoran selanjutnya bebas</li>
<li>Saldo minimal yang dikenakan bunga sebesar Rp. 25.000,-</li>
<li>Saldo minimal setelah penarikan (saldo mengendap) sebesar Rp. 15.000</li>
<li>Biaya administrasi bulanan sebesar Rp. 1.000,-</li>
<li>Penggantian buku tabungan baik rusak, hilang maupun habis sebesar Rp. 3.000,-</li>
<li>Biaya Penutupan Rekening sebesar Rp. 10.000,-</li>
<li>Perhitungan bunga dihitung dari saldo terendah</li>
<li>Tingkat suku bunga tabungan &gt; Rp. 25.000,- sebesar 3% per Tahun</li>
</ul>
' . $disclaimer,
    ],
    'simpanan-pelajar' => [
        'description' => '<p>Tabungan yang merupakan salah satu produk simpanan yang diterbitkan secara nasional oleh bank-bank di Indonesia khusus untuk pelajar sebagai alat belajar untuk mempersiapkan masa depan, juga pengenalan dunia perbankan sejak dini.</p>
<p class="mt-4"><strong>Persyaratan dan Tata Cara:</strong></p>
<ul class="list-disc pl-5 space-y-1 mb-6">
<li>Calon Nasabah adalah perorangan.</li>
<li>Pembukaan rekening diperuntukan bagi nasabah WNI.</li>
<li>Mengisi dan menandatangani formulir permohonan pembukaan rekening.</li>
<li>Pembukaan rekening tabungan tidak dikenakan biaya materai.</li>
<li>Membawa dokumen yang diperlukan.</li>
</ul>
' . $disclaimer,
    ]
];

foreach ($data as $slug => $content) {
    $product = Product::where('slug', $slug)->first();
    if ($product) {
        $product->description = $content['description'];
        $product->features = null;
        $product->requirements = null;
        $product->terms = null;
        $product->save();
        echo "Updated: {$slug}\n";
    } else {
        echo "Not found: {$slug}\n";
    }
}
echo "Done.\n";
