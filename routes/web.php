<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestEmail;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\LaporanController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// Import Excel
Route::get('/barang/import', [BarangController::class, 'importForm'])
    ->name('barang.import');
Route::post('/barang/import', [BarangController::class, 'importExcel'])
    ->name('barang.import.store');
// Master Data
Route::resource('barang', BarangController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('supplier', SupplierController::class);

// Transaksi
Route::resource('transaksi-masuk', TransaksiMasukController::class);
Route::resource('transaksi-keluar', TransaksiKeluarController::class);

// Laporan
Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
Route::get('/laporan/masuk', [LaporanController::class, 'masuk'])->name('laporan.masuk');
Route::get('/laporan/keluar', [LaporanController::class, 'keluar'])->name('laporan.keluar');

// Export PDF Excel
Route::get('/laporan/stok/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.stok.pdf');
Route::get('/laporan/stok/excel', [LaporanController::class, 'exportExcel'])->name('laporan.stok.excel');
// Cetak PDF
Route::get('/laporan/stok/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.stok.cetak');

// Email
Route::get('/test-email', function () {
    Mail::to('luhtitisari42@gmail.com')
        ->send(
            new TestEmail(
                'SMTP Laravel berhasil dijalankan. Hohoho'
            )
        );
    return 'Email berhasil dikirim! Congrats yo, check ur inbox~';
})->name('test-email');

Route::get('/laporan/stok/email', [LaporanController::class, 'kirimEmail'])->name('laporan.stok.email');