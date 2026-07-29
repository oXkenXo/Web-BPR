<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Resources\BoardMemberResource;
use App\Filament\Resources\CompanyProfileResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\PromotionResource;
use App\Filament\Resources\ServiceResource;
use Filament\Pages\Page;

class HomeSections extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?int $navigationSort = -1;

    protected static string $view = 'filament.pages.home-sections';

    protected static ?string $title = 'Peta Konten Halaman Utama';

    /**
     * Mirrors the actual @include order in resources/views/web/home/index.blade.php
     * so this page never drifts from what the site really renders.
     */
    public function getSections(): array
    {
        return [
            [
                'number' => 1,
                'name' => 'Hero (Judul Utama)',
                'description' => 'Judul, gambar, dan deskripsi besar di paling atas halaman. Diambil otomatis dari Promo ATAU Berita yang ditandai "Tampilkan di Beranda" — kalau dua-duanya ada, yang paling baru diubah yang tampil. Kalau tidak ada satu pun yang ditandai, judul & gambar default yang muncul.',
                'actions' => [
                    ['label' => 'Kelola Promo', 'url' => PromotionResource::getUrl()],
                    ['label' => 'Kelola Berita', 'url' => NewsResource::getUrl()],
                ],
            ],
            [
                'number' => 2,
                'name' => 'Penawaran & Promo',
                'description' => 'Menampilkan sampai 4 promo yang sedang aktif dan masih dalam rentang tanggal berlaku.',
                'actions' => [
                    ['label' => 'Tambah Promo Baru', 'url' => PromotionResource::getUrl('create')],
                    ['label' => 'Lihat Semua Promo', 'url' => PromotionResource::getUrl()],
                ],
            ],
            [
                'number' => 3,
                'name' => 'Kabar Terbaru',
                'description' => 'Menampilkan sampai 3 berita yang ditandai "Tampilkan di Beranda" dan sudah aktif/terbit.',
                'actions' => [
                    ['label' => 'Tambah Berita Baru', 'url' => NewsResource::getUrl('create')],
                    ['label' => 'Lihat Semua Berita', 'url' => NewsResource::getUrl()],
                ],
            ],
            [
                'number' => 4,
                'name' => 'Tentang Kami',
                'description' => 'Video atau gambar, judul, dan deskripsi perusahaan. Diambil dari satu Profil Perusahaan yang ditandai aktif.',
                'actions' => [
                    ['label' => 'Kelola Profil Perusahaan', 'url' => CompanyProfileResource::getUrl()],
                ],
            ],
            [
                'number' => 5,
                'name' => 'Layanan Individu',
                'description' => 'Menampilkan Layanan yang aktif. Kalau belum ada data sama sekali, otomatis dipakaikan 4 layanan default bawaan (ATM Cardless, Jemput Dana, Customer Services, Jaringan Cabang) supaya section ini tidak pernah kosong.',
                'actions' => [
                    ['label' => 'Kelola Layanan', 'url' => ServiceResource::getUrl()],
                ],
            ],
            [
                'number' => 6,
                'name' => 'Komisaris & Direksi',
                'description' => 'Foto, nama, dan jabatan pengurus yang ditandai aktif.',
                'actions' => [
                    ['label' => 'Kelola Pengurus', 'url' => BoardMemberResource::getUrl()],
                ],
            ],
        ];
    }

    /**
     * Honest notes about content that ISN'T live-editable the normal way —
     * shown separately so the section list above stays accurate.
     */
    public function getNotes(): array
    {
        return [
            'Bagian "Aman & Terpercaya / Milik Pemerintah / 50+ Tahun" (trust banner) di bawah hero itu teks tetap di kode, bukan dari database — tidak bisa diubah lewat panel admin.',
            'Menu "Banner" (di grup Pengaturan Web) saat ini belum tersambung ke halaman utama mana pun — data tersimpan tapi tidak ditampilkan di situs.',
            'Data Produk Unggulan diambil untuk halaman utama tapi bagiannya belum ditampilkan di tata letak saat ini.',
        ];
    }
}
