<?php
$p = \App\Models\Product::where('name', 'like', '%JUARA BEDAS%')->first();
$p->requirements = '<h6>Dokumen Legalitas Debitur</h6>
<p>Foto Copy Persyaratan dan Ketentuan :</p>
<ol>
    <li>KTP Debitur dan/ atau Pasangan (Khusus Kabupaten Bandung)</li>
    <li>Kartu Keluarga</li>
    <li>Akta Nikah/cerai/pisah Harta (apabila ada)</li>
    <li>Nomor Pokok Wajib Pajak (NPWP)</li>
    <li>Surat Keterangan Usaha (SKU)</li>
    <li>Khusus Untuk Masyarakat Kabupaten Bandung</li>
    <li>Maksimal Pinjaman Sebesar Rp. 2.000.000,- (Dua Juta Rupiah)</li>
    <li>Tanpa Suku Bunga (0%)</li>
    <li>Tanpa Biaya Administrasi</li>
    <li>Tanpa Jaminan (Kredit Tanpa Agunan)</li>
</ol>';
$p->save();
echo "Updated to simple ordered list\n";
