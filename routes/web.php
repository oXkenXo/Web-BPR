<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\PromotionController;
use App\Http\Controllers\Web\NewsController;
use App\Http\Controllers\Web\BranchController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\EFormController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk/{type}', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{type}/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/promo', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/promo/{slug}', [PromotionController::class, 'show'])->name('promotions.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/kantor-cabang', [BranchController::class, 'index'])->name('branches.index');

Route::get('/laporan-publikasi', [ReportController::class, 'index'])->name('reports.index');

Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('contact.index');
Route::post('/hubungi-kami', [ContactController::class, 'store'])->name('contact.store');

Route::get('/buka-rekening', [EFormController::class, 'create'])->name('eform.create');
Route::post('/buka-rekening', [EFormController::class, 'store'])->name('eform.store');

require __DIR__.'/auth.php';
