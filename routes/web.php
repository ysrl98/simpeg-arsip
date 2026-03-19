<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; // <--- Import ini
use App\Http\Controllers\PegawaiController;   // <--- Import ini (Penyebab Error)
use App\Http\Controllers\ArsipController;     // <--- Import ini
use App\Http\Controllers\LaporanController;   // <--- Import ini
use App\Http\Controllers\KepangkatanController; // <--- Import ini
use App\Http\Controllers\KinerjaController; 
use App\Http\Controllers\ActivityLogController;  // <--- TAMBAHKAN INI


// Route::get('rst', function() {
//     $user = \App\Models\User::whereRole('admin')->first();
//     $user->nip = '196226060204595616';
//     $user->password = bcrypt('password');
//     $user->save();
//     echo "done";
// });
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    
    // ==================================================
    // 1. AREA BEBAS (Admin & Pegawai Boleh Akses)
    // ==================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Arsip (Logic view user/admin sudah dihandle di controller)
    Route::get('/arsip/kategori/{id}', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/kategori/{id}/upload', [ArsipController::class, 'create'])->name('arsip.create');
    Route::post('/arsip/store', [ArsipController::class, 'store'])->name('arsip.store');
    Route::get('/arsip/download/{id}', [ArsipController::class, 'show'])->name('arsip.show');
    Route::delete('/arsip/delete/{id}', [ArsipController::class, 'destroy'])->name('arsip.destroy');
    Route::get('/arsip/saya', [ArsipController::class, 'myArchives'])->name('arsip.mine');
    Route::get('/arsip/upload-baru', [ArsipController::class, 'createGeneral'])->name('arsip.general.create');
    // Tambahkan baris ini:
    Route::get('/arsip/kategori/{id}/cetak', [ArsipController::class, 'cetak'])->name('arsip.cetak');
    // Route Cetak Semua Arsip Saya
    Route::get('/arsip/saya/cetak', [ArsipController::class, 'cetakAll'])->name('arsip.cetak_all');

    // 1. ROUTE PRIBADI (Semua User)
    Route::get('/kinerja/saya', [KinerjaController::class, 'pribadi'])->name('kinerja.pribadi');
    Route::get('/kinerja/lapor', [KinerjaController::class, 'create'])->name('kinerja.create');
    Route::post('/kinerja/store', [KinerjaController::class, 'store'])->name('kinerja.store');
    Route::get('/kinerja/cetak', [KinerjaController::class, 'cetak'])->name('kinerja.cetak');

    // 2. ROUTE KHUSUS ADMIN (Rekap & Verifikasi)
    

    // ==================================================
    // 2. AREA KHUSUS ADMIN (Pegawai DILARANG Masuk)
    // ==================================================
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/admin/arsip/rekap', [ArsipController::class, 'adminRekap'])->name('arsip.admin.rekap');
        Route::get('/admin/arsip/pegawai/{id}', [ArsipController::class, 'adminShowUser'])->name('arsip.admin.user');
        Route::get('/admin/arsip/pegawai/{id}/map/{kategori}', [ArsipController::class, 'adminShowUserMap'])->name('arsip.admin.user.map');
        
        // Manajemen Pegawai (CRUD)
        Route::resource('pegawai', PegawaiController::class);
        
        // Manajemen Kepangkatan (Full Access)
        Route::resource('kepangkatan', KepangkatanController::class);
        
        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/kinerja/rekap', [KinerjaController::class, 'rekapPegawai'])->name('kinerja.rekap');
        Route::get('/kinerja/pegawai/{id}', [KinerjaController::class, 'showPegawai'])->name('kinerja.show');
        Route::patch('/kinerja/verify/{id}', [KinerjaController::class, 'verify'])->name('kinerja.verify');

        // ... route admin lainnya ...
        
        // ROUTE BARU: Admin Cetak Rekap Pegawai
        Route::get('/admin/arsip/pegawai/{id}/cetak-rekap', [ArsipController::class, 'adminCetakUser'])->name('arsip.admin.cetak_user');
        Route::get('/admin/arsip/cetak-kategori/{kategori}', [ArsipController::class, 'adminCetakKategori'])->name('arsip.admin.cetak_kategori');

        Route::get('/admin/arsip/lihat-map/{kategori}', [ArsipController::class, 'adminLihatMap'])->name('arsip.admin.lihat_map');  

        //Retensi
        Route::get('/admin/penyusutan', [ArsipController::class, 'retensiChecker'])->name('arsip.retensi');
        Route::patch('/admin/penyusutan/{id}', [ArsipController::class, 'perpanjang'])->name('arsip.perpanjang');
        Route::get('/activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity.logs');

    });


});

require __DIR__.'/auth.php';