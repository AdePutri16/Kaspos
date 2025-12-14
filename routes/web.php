<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SpvController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\ValidasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AmpraController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PengosonganKasController;  
use App\Http\Controllers\PengosonganKasSpvController;
use App\Http\Controllers\LupaPasswordController;


// 🌐 Halaman Utama
Route::get('/', fn() => view('welcome'));

// 🔐 Login & Logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==============================
// 🧑 ADMIN ROUTES
// ==============================

// Dashboard Admin
Route::get('/dashboard_admin', [UserController::class, 'dashboard'])
    ->name('admin.dashboard');

// Kelola Kategori
Route::get('/admin/kelola_kategori', [KategoriController::class, 'index'])
    ->name('kelola.kategori');

Route::post('/admin/kelola_kategori', [KategoriController::class, 'store'])
    ->name('kategori.store');

// Hapus kategori
Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');


// Kelola User (halaman tambah user)
Route::get('/admin/kelolauser', [UserController::class, 'create'])
    ->name('user.create');

// Simpan user baru
Route::post('/admin/kelolauser', [UserController::class, 'store'])
    ->name('user.store');
    Route::delete('/admin/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');


// List seluruh pengguna
Route::get('/admin/kelolapengguna', [UserController::class, 'index'])
    ->name('admin.kelolapengguna');

use App\Http\Controllers\KantorController;

Route::get('/admin/kelola_kantor', [KantorController::class, 'index'])
    ->name('kelola.kantor');

Route::post('/admin/kelola_kantor', [KantorController::class, 'store'])
    ->name('kantor.store');
Route::delete('/admin/kelola_kantor/{id}', [KantorController::class, 'destroy'])->name('kantor.destroy');

// 👤 User (KCP)
Route::get('/dashboard', fn() => view('user.dashboard'))->name('user.dashboard');
Route::get('/halamanutama', fn() => view('user.halamanutama'))->name('user.halamanutama');

// web.php
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('user.transaksi');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('user.transaksi.store');

// web.php
// Route::get('/user/transaksi', [TransaksiController::class, 'index'])->name('user.transaksi');
// Route::post('/user/transaksi', [TransaksiController::class, 'store'])->name('user.transaksi.store');

// ✅ REKAPITULASI
Route::get('/user/rekapitulasi', [RekapitulasiController::class, 'index'])->name('user.rekapitulasi');
Route::get('/user/rekapitulasi/filter-bulan', [RekapitulasiController::class, 'filterBulan']);
Route::get('/user/rekapitulasi/filter-tanggal', [RekapitulasiController::class, 'filterTanggal']);



Route::middleware(['auth'])->group(function () {
    Route::get('/pengosongan_kas', [PengosonganKasController::class, 'create'])
        ->name('user.pengosongan_kas.create');

    Route::post('/pengosongan_kas', [PengosonganKasController::class, 'store'])
        ->name('user.pengosongan_kas.store');
});


// Lainnya
Route::get('/ampra', fn() => view('user.ampra'))->name('user.ampra');
Route::get('/profil', [UserController::class, 'showProfile'])->name('user.profil');
Route::post('/profil', [UserController::class, 'update'])->name('user.profil.update');

// ===============================
// ✅ TRANSFERS (SUDAH DIREVISI)
// ===============================
// Route::get('/transfers', [TransfersController::class, 'index'])->name('user.transfer');
// Route::post('/transfers', [TransfersController::class, 'store'])->name('user.transfer.store');

// Route::get('/transfers/input', [TransfersController::class, 'create'])->name('transfers.create');
// Route::post('/transfers/store', [TransfersController::class, 'store'])->name('transfers.store');

// Route::get('/status', [TransfersController::class, 'index'])->name('transfers.index');
// ===============================
Route::get('/transfer/input', [TransferController::class, 'create'])->name('transfer.create');
Route::post('/transfer/store', [TransferController::class, 'store'])->name('transfer.store');
Route::get('/status', [TransferController::class, 'index'])->name('transfer.index');



// 👨‍💼 Supervisor (SPV)
Route::get('/dashboardspv', [SpvController::class, 'dashboard'])->name('spv.dashboard');
Route::get('/verifikasi', fn() => view('spv.verifikasi'))->name('spv.verifikasi');
Route::get('/spv/DataPerKcp', [SpvController::class, 'index'])->name('spv.data');
Route::get('/spv/DataPerKcp/{nama}', [SpvController::class, 'show'])->name('spv.DataPerKcp');
Route::get('/spv/ampra_per_kcp', fn() => view('spv.ampra_per_kcp'))->name('spv.ampra_per_kcp');
Route::get('/spv/ampra_spv', [SpvController::class, 'ampra_spv'])->name('spv.ampra_spv');
Route::get('/profil_spv', fn() => view('spv.profil_spv'))->name('spv.profil_spv');

// 🔽 FILTER REKAPITULASI
Route::post('/rekapitulasi/filter-bulan', [RekapitulasiController::class, 'filterBulan'])->name('rekap.filter.bulan');
Route::post('/rekapitulasi/filter-tanggal', [RekapitulasiController::class, 'filterTanggal'])->name('rekap.filter.tanggal');

// Validasi SPV
Route::get('/verifikasi', [ValidasiController::class, 'index'])->name('spv.verifikasi');
Route::post('/spv/setuju/{id}', [ValidasiController::class, 'setuju'])->name('spv.setuju');
Route::post('/spv/tolak/{id}', [ValidasiController::class, 'tolak'])->name('spv.tolak');

Route::get('/spv/DataPerKcp', [SpvController::class, 'index'])->name('spv.data');
Route::get('/spv/DataPerKcp/{nama}', [SpvController::class, 'show'])->name('spv.DataPerKcp');

// routes/web.php
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('user.dashboard');
Route::get('/spv/dashboard', [SpvController::class, 'dashboard'])->name('spv.dashboard');
Route::get('/ampra', [ItemController::class, 'index'])->name('user.ampra');
Route::post('/ampra', [ItemController::class, 'store'])->name('items.store');

// LIST KCP
Route::get('/spv/DataPerKcp', [SpvController::class, 'index'])
    ->name('spv.data');

// DETAIL KCP
Route::get('/spv/DataPerKcp/{nama}', [SpvController::class, 'show'])
    ->name('spv.DataPerKcp');

// DETAIL KCP
Route::get('/spv/DataPerKcp/{nama}', [SpvController::class, 'show'])
    ->name('spv.DataPerKcp');

// // AMPRA PER KCP
// Route::get('/spv/ampra-per-kcp', [AmpraController::class, 'ampraPerKCP'])
//     ->name('spv.ampra_per_kcp');

// // UPDATE CODE & DEAL (menggunakan tanggal)
// Route::post('/spv/update-code-deal/{tanggal}', [AmpraController::class, 'updateCodeDeal'])
//     ->name('spv.update_code_deal');



// HALAMAN AMPRA PER KCP
Route::get('/spv/ampra-per-kcp', [AmpraController::class, 'ampraPerKCP'])
    ->name('spv.ampra_per_kcp');

// UPDATE CODE & DEAL BY ID
Route::put('/spv/update-code-deal/{id}', [AmpraController::class, 'updateCodeDeal'])
    ->name('spv.update_code_deal');


// Halaman profil
Route::get('/profil', [ProfilController::class, 'index'])->name('user.profil')->middleware('auth');

// Update profil
Route::post('/profil/update', [ProfilController::class, 'update'])->name('user.updateProfil')->middleware('auth');
Route::get('/dashboardspv', [App\Http\Controllers\SpvController::class, 'index'])->name('spv.dashboardspv');

//PengosonganKAS SPV
Route::prefix('spv')->name('spv.')->middleware(['auth'])->group(function () {
    Route::get('pengosongan-kas', [PengosonganKasSpvController::class, 'index'])->name('pengosongan_kas');
    Route::get('pengosongan-kas/{id}', [PengosonganKasSpvController::class, 'show'])->name('pengosongan_kas.show');
    Route::get('pengosongan-kas/{id}/edit', [PengosonganKasSpvController::class, 'edit'])->name('pengosongan_kas.edit');
    Route::put('pengosongan-kas/{id}', [PengosonganKasSpvController::class, 'update'])->name('pengosongan_kas.update');
});

use App\Http\Controllers\ProfilSPVController;

// Tampilkan profil
Route::get('/profil_spv', [ProfilSPVController::class, 'index'])->name('spv.profil_spv');

// Update profil (gunakan POST agar mudah, tidak error MethodNotAllowed)
Route::post('/profil_spv/update', [ProfilSPVController::class, 'update'])->name('spv.profil_spv.update');


/// TRANSAKSI USER
Route::get('/transaksi', [TransaksiController::class,'index'])->name('user.transaksi');
Route::post('/transaksi/store', [TransaksiController::class,'store'])->name('user.transaksi.store');

// // MINTA PERSETUJUAN SPV
// Route::post('/transaksi/request-izin',[TransaksiController::class,'requestIzin'])
//     ->name('user.transaksi.request');
// Route::middleware(['auth','role:SPV'])->group(function(){
//     Route::get('/spv/transaksi-verifikasi',[ValidasiController::class,'verifikasiTransaksi'])->name('spv.verifikasi.transaksi');
//     Route::post('/spv/approve/{id}',[ValidasiController::class,'setujuTransaksi'])->name('spv.verifikasi.setuju');
//     Route::post('/spv/tolak/{id}',[ValidasiController::class,'tolakTransaksi'])->name('spv.verifikasi.tolak');
// });

// Route::post('/spv/approve-semua', [ValidasiController::class, 'approveSemua'])
//     ->name('spv.verifikasi.approveSemua');


// // Route::post('/transaksi/request-spv', [TransaksiController::class, 'requestIzin'])
// //     ->name('user.transaksi.request');

// SIMPAN TRANSAKSI – TIDAK ADA PERMINTAAN KE SPV
Route::post('/transaksi/simpan',[TransaksiController::class,'store'])
    ->name('user.transaksi.store');

// MINTA PERSETUJUAN SPV – PERMINTAAN KIRIM BARU DI SINI
Route::post('/transaksi/request-izin',[TransaksiController::class,'requestIzin'])
    ->name('user.transaksi.request');

// ROUTE UNTUK SPV (HANYA AKSES SPV)
Route::middleware(['auth','role:SPV'])->group(function(){
    Route::get('/spv/transaksi-verifikasi',[ValidasiController::class,'verifikasiTransaksi'])
        ->name('spv.verifikasi.transaksi');

    Route::post('/spv/approve/{id}',[ValidasiController::class,'setujuTransaksi'])
        ->name('spv.verifikasi.setuju');

    Route::post('/spv/tolak/{id}',[ValidasiController::class,'tolakTransaksi'])
        ->name('spv.verifikasi.tolak');
});


Route::get('/spv/verifikasi-transaksi', [ValidasiController::class, 'verifikasiTransaksi'])->name('spv.verifikasi.transaksi');

    
// tampilan lupa password
Route::get('/lupa-password', [LupaPasswordController::class, 'index'])->name('lupa.password');

// proses lupa password
Route::post('/lupa-password', [LupaPasswordController::class, 'update'])->name('lupa.password.post');

Route::post('/transaksi/request-verifikasi', [TransaksiController::class, 'requestVerifikasi'])
    ->name('user.transaksi.request_verifikasi');

Route::post('/transaksi/request-approval', [TransaksiController::class, 'requestApproval'])
    ->name('user.transaksi.requestApproval'); // ✨ nama sama seperti Blade

// Verifikasi transaksi
Route::post('/spv/setuju-transaksi/{id}', [ValidasiController::class, 'setujuTransaksi'])->name('spv.setuju_transaksi');
Route::post('/spv/tolak-transaksi/{id}', [ValidasiController::class, 'tolakTransaksi'])->name('spv.tolak_transaksi');


// Aksi Setujui & Tolak Transfer
Route::post('/transfer/setuju/{id}', [App\Http\Controllers\ValidasiController::class, 'setuju'])->name('transfer.setuju');
Route::post('/transfer/tolak/{id}', [App\Http\Controllers\ValidasiController::class, 'tolak'])->name('transfer.tolak');


Route::get('/spv/verifikasi', [ValidasiController::class,'index'])->name('spv.verifikasi');
Route::get('/spv/approve-mass/{userId}/{tanggal}', [ValidasiController::class,'approveMassal'])->name('spv.approve.mass');



Route::get('/spv/ampra/{nama}', [SpvController::class, 'ampraPerKCP'])->name('spv.ampra_per_kcp');
Route::post('/spv/update-code-deal/{id}', [SpvController::class,'updateCodeDeal']);


Route::middleware(['auth'])->group(function() {
    Route::get('/rekap', [RekapitulasiController::class, 'index']);
    Route::post('/rekap/filter-bulan', [RekapitulasiController::class, 'filterBulan']);
    Route::post('/rekap/filter-tanggal', [RekapitulasiController::class, 'filterTanggal']);
});


Route::middleware(['auth'])->group(function () {
    // Halaman Ampra Per KCP
    Route::get('/spv/ampra_per_kcp', [AmpraController::class, 'ampraPerKCP'])->name('spv.ampra_per_kcp');

    // Update Code & Deal
    Route::put('/spv/update-code-deal/{id}', [AmpraController::class, 'updateCodeDeal'])->name('spv.update_code_deal');
});
Route::get('/transaksi/kas', [TransaksiController::class, 'getKas'])
    ->name('user.transaksi.kas')
    ->middleware('auth'); // jika perlu auth