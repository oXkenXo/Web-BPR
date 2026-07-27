<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$products = [
    // Simpanan
    ['type' => 'saving', 'name' => 'Tabungan Serbaguna', 'image_path' => 'products/simpanan_tabungan_serbaguna_bedas.jpeg', 'description' => '', 'requirements' => ''],
    ['type' => 'saving', 'name' => 'Tabungan Kotak Mas', 'image_path' => 'products/simpanan_tabungan_kotak_mas_bedas.jpeg', 'description' => '', 'requirements' => ''],
    ['type' => 'saving', 'name' => 'Simpanan Pelajar', 'image_path' => 'products/simpanan_simpanan_pelajar_bedas.jpeg', 'description' => '', 'requirements' => ''],
    ['type' => 'saving', 'name' => 'Tabungan Simapan', 'image_path' => 'products/simpanan_tabugan_simapan_bedas.jpeg', 'description' => '', 'requirements' => ''],
    
    // Pinjaman
    [
        'type' => 'loan', 
        'name' => 'Kredit MCR JUARA BEDAS',
        'image_path' => 'products/pinjaman_kredit_juara_bedas.jpeg',
        'description' => '<p><strong>Pinjaman Juara Bedas Khusus Masyarakat Kabupaten Bandung</strong></p><p>Pinjaman Perseorangan diberikan kepada perorangan yang wirausahawan, dan profesional yang disalurkan oleh pemerintahan Kabupaten Bandung berikut syarat yang ditetapkan oleh BPR KR :</p>',
        'requirements' => '<h6>Dokumen Legalitas Debitur</h6><p>Foto Copy Persyaratan dan Ketentuan :</p><ul><li>KTP Debitur dan/ atau Pasangan (Khusus Kabupaten Bandung)</li><li>Kartu Keluarga</li><li>Akta Nikah/cerai/pisah Harta (apabila ada)</li><li>Nomor Pokok Wajib Pajak (NPWP)</li><li>Surat Keterangan Usaha (SKU)</li><li>Khusus Untuk Masyarakat Kabupaten Bandung</li><li>Maksimal Pinjaman Sebesar Rp. 2.000.000,- (Dua Juta Rupiah)</li><li>Tanpa Suku Bunga (0%)</li><li>Tanpa Biaya Administrasi</li><li>Tanpa Jaminan (Kredit Tanpa Agunan)</li></ul>'
    ],
    [
        'type' => 'loan', 
        'name' => 'Kredit Resapan',
        'image_path' => 'products/pinjaman_kredit_resapan.jpg',
        'description' => '<p><strong>Layanan yang sangat menarik yakni dapat menggunakan deposito atau tabungan sebagai jaminan pinjaman.</strong></p><p>Pinjaman Perseorangan diberikan kepada perorangan yang berstatus karyawan, perorangan atau wirausahawan berikut persyarat yang ditetapkan oleh BPR KR :</p>',
        'requirements' => '<h6>Dokumen Legalitas Debitur</h6><p>Foto Copy dari :</p><ul><li>KTP Debitur dan/ atau Pasangan</li><li>Kartu Keluarga</li><li>Akta Nikah/cerai/pisah Harta (apabila ada)</li><li>Nomor Pokok Wajib Pajak (NPWP)</li><li>Buku Tabungan Atau Bilyet Deposito (yang nantinya akan diblokir oleh pihak bank untuk keperluan jaminan)</li><li>Foto 3 x 4 (Suami dan Istri)</li></ul><h6>Dokumen Keuangan</h6>'
    ],
    [
        'type' => 'loan', 
        'name' => 'Kredit Silantap',
        'image_path' => 'products/pinjaman_kredit_silantap.jpeg',
        'description' => '<p><strong>Pinjaman Untuk Anda Yang Berpenghasilan Tetap</strong></p><p>Pinjaman Perseorangan diberikan kepada perorangan yang berstatus karyawan. berikut persyarat yang ditetapkan oleh BPR KR :</p>',
        'requirements' => '<h6>Dokumen Legalitas Debitur</h6><p>Foto Copy dari :</p><ul><li>KTP Debitur dan/ atau Pasangan</li><li>Kartu Keluarga</li><li>Akta Nikah/cerai/pisah Harta (apabila ada)</li><li>Nomor Pokok Wajib Pajak (NPWP)</li><li>SK (Surat Keterangan Kerja)</li></ul><h6>Dokumen Keuangan</h6><p>Perorangan dan/ atau Karyawan: Fotocopy rek. Giro/Tabungan min. 3 bulan terakhir dari semua bank yang digunakan Slip Gaji/surat keterangan Kerja / SK karyawan, untuk status karyawan</p><h6>Dokumen Agunan</h6><p>SHM/SHGB dan BPKB : Sertifikat Asli (SHM/SHGB)Minimal Fotocopy IMB (jika tidak ada, maka rasio jaminan max. 75%) Fotocopy PBB terakhir SHM/SHGB dan BPKB kendaraan (Gabungan) .</p>'
    ],
    [
        'type' => 'loan', 
        'name' => 'Kredit Multi Guna',
        'image_path' => 'products/pinjaman_kredit_multiguna.jpeg',
        'description' => '<p><strong>Pinjaman Perseorangan dengan Jaminan Sertifikat Rumah atau BPKB Kendaraan</strong></p><p>Pinjaman Perseorangan diberikan kepada perorangan yang berstatus karyawan, wirausahawan, dan profesional, berikut syarat yang ditetapkan oleh BPR KR :</p>',
        'requirements' => '<h6>Dokumen Legalitas Debitur</h6><p>Foto Copy dari :</p><ul><li>KTP Debitur dan/ atau Pasangan</li><li>Kartu Keluarga</li><li>Akta Nikah/cerai/pisah Harta (apabila ada)</li><li>Nomor Pokok Wajib Pajak (NPWP)</li><li>Perijinan Usaha, seperti SIUP/TDP/Min SKDU (untuk karyawan dan UKD tidak Diwajibkan)</li></ul><h6>Dokumen Keuangan</h6><p>Perorangan dan/ atau Karyawan: Fotocopy rek. Giro/Tabungan min. 3 bulan terakhir dari semua bank yang digunakanSlip Gaji/surat keterangan Kerja / SK karyawan, untuk status karyawan</p><p><strong>Pinjaman Perusahaan/Badan Usaha</strong></p><p>Pinjaman Perusahaan/Badan usaha diberikan kepada badan usaha yang umumnya sudah berjalan ≥ 2 Tahun, nah berikut syarat yang ditetapkan oleh BPR untuk kategori nasabah ini.</p><h6>Dokumen Legalitas Debitur</h6><p>Persyaratan Dokumen (Usaha DagangCV): Fotocopy KTP Pengurus, NPWP, TDP, SIUP, Domisili, Akta Pendirian, Bukti pendaftaran di PN.</p><h6>Dokumen Laporan Keuangan</h6><p>Fotocopy Data Keuangan Terkini (2 tahun terakhir minimum untuk nasabah Badan Hukum)</p><h6>Dokumen Agunan</h6><p>AJB/SHM/SHGB dan BPKB : Sertifikat Asli (SHM/SHGB)Minimal Fotocopy IMB (jika tidak ada, maka rasio jaminan max. 50%) Fotocopy PBB terakhir SHM/SHGB dan BPKB kendaraan (Gabungan) .</p>'
    ],
    [
        'type' => 'loan', 
        'name' => 'Kredit LKM',
        'image_path' => 'products/pinjaman_kredit_lkm.jpeg',
        'description' => '<p><strong>Kredit LKM</strong></p>',
        'requirements' => '<h6>Ketentuan Kredit</h6><ul><li>Suku Bunga : 7% flat per tahun</li><li>Provisi : 1% dari plafond</li><li>Maks Kredit : Rp. 200.000.000,-</li><li>JangkaWaktu : Modal kerja 2 tahun dan Investasi 3 tahun</li><li>Agunan : ASLI SHM, SHGB,AJB dan BPKB</li><li>Perjanjian Kredit : Waarmerking/Legalisasi/Notariil</li></ul><h6>Persyaratan Umum</h6><ul><li>Telah berbadan hukum sekurang-kurangnya 2 (dua) tahun dan aktif, dan bukan Cabang atau Perwakilan Koperasi.</li><li>Pengurusnya tidak mempunyai pinjaman bermasalah dari perbankan/lembaga keuangan lainnya.</li><li>Memiliki ijin Usaha Simpan Pinjam dari Dinas teknis dan telah berjalan sekurang-kurangnya 2 (dua) tahun.</li><li>Mempunyai pengurus Aktif dan Lengkap. Memiliki NPWP, TDP, SITU.</li><li>Telah melaksanakan Rapat Anggota Tahunan (RAT) tahun buku terakhir.</li><li>Kesehatan Usaha Simpan Pinjam Sehat.</li><li>Melaksanakan administrasi pembukuan secara tertib.</li><li>Memiliki Kantor dan Alamat yang Jelas dan berkedudukan di Kabupaten Bandung.</li><li>Telah menjadi angggota DEKOPINDA Kabupaten Bandung untuk Koperasi.</li><li>Bersedia memberikan laporan rutin tiap bulan tentang penyaluran, pengembalian dan tunggakan pinjaman debitur.</li><li>Bersedia mentaati seluruh ketentuan yang diatur dalam peraturan PT. BPR Kerta Raharja.</li></ul>'
    ],
    ['type' => 'loan', 'name' => 'Kredit Mikro Perumahan', 'image_path' => 'products/pinjaman_mikro_perumahan.png', 'description' => '', 'requirements' => ''],
    ['type' => 'loan', 'name' => 'Kredit Rekening Koran', 'image_path' => 'products/pinjaman_kredit_rekening_koran.jpeg', 'description' => '', 'requirements' => ''],
];

Product::truncate();

foreach ($products as $p) {
    Product::create([
        'type' => $p['type'],
        'name' => $p['name'],
        'slug' => Str::slug($p['name']),
        'description' => $p['description'],
        'requirements' => $p['requirements'],
        'image_path' => $p['image_path'],
        'is_active' => true,
    ]);
}

echo "Products populated successfully!\n";

