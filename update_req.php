<?php
$p = \App\Models\Product::where('name', 'like', '%JUARA BEDAS%')->first();
$p->requirements = '<h6>Dokumen Legalitas Debitur</h6><p>Foto Copy Persyaratan dan Ketentuan :</p><ol><li>KTP Debitur dan/ atau Pasangan (Khusus Kabupaten Bandung)</li><li>Kartu Keluarga</li></ol><p>atau</p><ul><li>Akta Nikah/cerai/pisah Harta (apabila ada)</li><li>Nomor Pokok Wajib Pajak (NPWP)</li></ul><p>atau</p><p>Surat Keterangan Usaha (SKU)<br>Khusus Untuk Masyarakat Kabupaten Bandung<br>Maksimal Pinjaman Sebesar Rp. 2.000.000,- (Dua Juta Rupiah)<br>Tanpa Suku Bunga (0%)<br>Tanpa Biaya Administrasi<br>Tanpa Jaminan (Kredit Tanpa Agunan)</p>';
$p->save();
echo "Updated\n";
