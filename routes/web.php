<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\PromotionController;
use App\Http\Controllers\Web\NewsController;
use App\Http\Controllers\Web\BranchController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\EFormController;
use App\Http\Controllers\Web\TentangKamiController;
use App\Http\Controllers\Web\BoardMemberController;
use App\Http\Controllers\Web\LayananController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk/{type}', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{type}/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/promosi', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/promosi/{slug}', [PromotionController::class, 'show'])->name('promotions.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/informasi/kategori/{slug}', [NewsController::class, 'category'])->name('news.category');

Route::get('/jaringan-kantor', [BranchController::class, 'index'])->name('branches.index');

Route::get('/laporan-publikasi', [ReportController::class, 'index'])->name('reports.index');

Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('contact.index');
Route::post('/hubungi-kami', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::get('/buka-rekening', [EFormController::class, 'create'])->name('eform.create');
Route::post('/buka-rekening', [EFormController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('eform.store');

Route::get('/tentang-kami', [TentangKamiController::class, 'index'])->name('tentang-kami.index');
Route::get('/tentang-kami/pengurus', [BoardMemberController::class, 'index'])->name('tentang-kami.pengurus');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::view('/layanan/jemput-dana', 'web.layanan.jemput-dana')->name('layanan.jemput-dana');
Route::view('/layanan/customer-services', 'web.layanan.customer-services')->name('layanan.customer-services');
Route::view('/layanan/simulasi-pinjaman', 'web.layanan.simulasi-pinjaman')->name('layanan.simulasi-pinjaman');
Route::get('/layanan/{slug}', [LayananController::class, 'show'])->name('layanan.show');
Route::get('/informasi', [NewsController::class, 'informasi'])->name('informasi.index');

require __DIR__.'/auth.php';
