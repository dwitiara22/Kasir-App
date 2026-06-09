<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Master\AnggotaController;
use App\Http\Controllers\Master\KasbonController;
use App\Http\Controllers\Master\KasirController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\ProdukController;
use App\Http\Controllers\Master\TransaksiController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});

// 2. Route Terproteksi (Harus Login)
Route::middleware('auth')->group(function () {

    // Profile Management
    Route::controller(ProfileController::class)->group(function() {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::put('/profile/update', 'updateProfile')->name('profile.update');
        Route::put('/profile/password', 'updatePassword')->name('profile.password');
    });

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan
    Route::get('/laporan/rekap', [LaporanController::class, 'index'])->name('laporan.rekap');
    Route::get('/laporan/rekap/export', [LaporanController::class, 'export'])->name('laporan.rekap.export');

    // Prefix Master
    Route::prefix('master')->name('master.')->group(function () {

        // A. Akses Role 1 & 2 (Admin & Kasir)
        // Jika user selain role 1,2 mencoba masuk, middleware 'role' akan otomatis memicu abort(403)
        Route::middleware('role:1,2')->group(function () {

            Route::get('transaksi/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
            Route::get('transaksi/get-produk/{barcode}', [TransaksiController::class, 'getProduk'])->name('transaksi.getProduk');
            Route::get('transaksi/search-produk', [TransaksiController::class, 'searchProduk'])->name('transaksi.search');
            Route::get('/cek-limit/{id}', [TransaksiController::class, 'cekLimit'])->name('cek-limit');
            Route::get('transaksi/print/{id}', [TransaksiController::class, 'print'])->name('transaksi.print');

            Route::get('produk/export', [ProdukController::class, 'export'])->name('produk.export');
            Route::post('produk/import', [ProdukController::class, 'import'])->name('produk.import');
            Route::resource('master/produk', ProdukController::class)->names('master.produk');
            // Perbaikan Nama: master.produk.addStock
            Route::patch('produk/{id}/add-stock', [ProdukController::class, 'addStock'])->name('produk.addStock');

            // Resource Routes
            Route::resource('transaksi', TransaksiController::class);
            Route::resource('kasbon', KasbonController::class);
            Route::post('kasbon/{id}/bayar', [KasbonController::class, 'bayar'])->name('kasbon.bayar');
            Route::post('anggota/{id}/bayar-semua', [AnggotaController::class, 'bayarSemuaHutang'])->name('anggota.bayar-semua');
            Route::get('kasbon/pembayaran/print/{id}', [KasbonController::class, 'printPembayaran'])->name('kasbon.print_pembayaran');
            Route::get('anggota/report-pdf', [AnggotaController::class, 'generatePDF'])->name('anggota.report-pdf');

            Route::resource('kategori', KategoriController::class);
            Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
            Route::resource('produk', ProdukController::class);
        });

        // B. Khusus Role 1 (Admin Saja)
        // Jika Kasir (Role 2) mencoba masuk ke sini, mereka akan dialihkan ke halaman 403
        Route::middleware('role:1')->group(function () {
            Route::resource('user', UserController::class);
            Route::resource('kasir', KasirController::class);
        });
    });
});

// 3. FALLBACK ROUTE (Menangani Error 404 secara global)
// Taruh ini paling bawah agar tidak memblokir route lain
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


