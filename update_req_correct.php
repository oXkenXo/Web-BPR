<?php
$p = \App\Models\Product::where('name', 'like', '%JUARA BEDAS%')->first();
$p->requirements = '<h6>Dokumen Legalitas Debitur</h6>
<p>Foto Copy Persyaratan dan Ketentuan :</p>
<ol>
    <li>KTP Debitur dan/ atau Pasangan (Khusus Kabupaten Bandung)</li>
    <li>Kartu Keluarga</li>
</ol>
<p>atau</p>
<ul>
    <li>Akta Nikah/cerai/pisah Harta (apabila ada)</li>
    <li>Nomor Pokok Wajib Pajak (NPWP)</li>
</ul>
<p>atau</p>
<ul>
    <li>Surat Keterangan Usaha (SKU)</li>
</ul>
<br>
<h6>Khusus Untuk Masyarakat Kabupaten Bandung</h6>
<ul>
    <li>Maksimal Pinjaman Sebesar Rp. 2.000.000,- (Dua Juta Rupiah)</li>
    <li>Tanpa Suku Bunga (0%)</li>
    <li>Tanpa Biaya Administrasi</li>
    <li>Tanpa Jaminan (Kredit Tanpa Agunan)</li>
</ul>';
$p->save();
echo "Updated to proper HTML lists\n";
