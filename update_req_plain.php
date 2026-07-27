<?php
$p = \App\Models\Product::where('name', 'like', '%JUARA BEDAS%')->first();
$p->requirements = '<h6>Dokumen Legalitas Debitur</h6>
<p>Foto Copy Persyaratan dan Ketentuan :<br><br>
1.KTP Debitur dan/ atau Pasangan (Khusus 2.Kabupaten Bandung)<br>
Kartu Keluarga<br>
atau<br><br>
- Akta Nikah/cerai/pisah Harta (apabila ada)<br>
- Nomor Pokok Wajib Pajak (NPWP)<br><br>
atau<br><br>
Surat Keterangan Usaha (SKU)<br>
Khusus Untuk Masyarakat Kabupaten Bandung<br>
Maksimal Pinjaman Sebesar Rp. 2.000.000,- (Dua Juta Rupiah)<br>
Tanpa Suku Bunga (0%)<br>
Tanpa Biaya Administrasi<br>
Tanpa Jaminan (Kredit Tanpa Agunan)</p>';
$p->save();
echo "Updated to plain text\n";
