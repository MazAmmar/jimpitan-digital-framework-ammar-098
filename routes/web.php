<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\WebhookController;
use App\Http\Middleware\Peran;
use Illuminate\Support\Facades\Route;

// Notifikasi pembayaran dari Midtrans (tanpa login, diamankan dengan signature_key).
Route::post('/webhook/midtrans', [WebhookController::class, 'midtrans'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ])
    ->middleware('throttle:60,1')
    ->name('webhook.midtrans');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/', fn () => redirect(AuthController::beranda(auth()->user())));

    // Gadget ronda (dan admin)
    Route::middleware(Peran::class . ':admin,petugas')->group(function () {
        Route::get('/scan', [ScanController::class, 'index'])->name('scan');
        Route::post('/scan', [ScanController::class, 'store'])->name('scan.store');
    });

    // Akun rumah / warga
    Route::middleware(Peran::class . ':warga')->prefix('saya')->name('warga.')->group(function () {
        Route::get('/', [WargaController::class, 'beranda'])->name('beranda');
        Route::post('/topup', [WargaController::class, 'topup'])->name('topup');
        Route::post('/topup/{topup}/cek', [WargaController::class, 'cek'])->name('topup.cek');
        Route::post('/topup/{topup}/batal', [WargaController::class, 'batal'])->name('topup.batal');
    });

    // Administrator
    Route::middleware(Peran::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/rumah', [Admin\RumahController::class, 'index'])->name('rumah.index');
        Route::post('/rumah', [Admin\RumahController::class, 'store'])->name('rumah.store');
        Route::get('/rumah/{rumah}', [Admin\RumahController::class, 'show'])->whereNumber('rumah')->name('rumah.show');
        Route::put('/rumah/{rumah}', [Admin\RumahController::class, 'update'])->name('rumah.update');
        Route::post('/rumah/{rumah}/reset-pin', [Admin\RumahController::class, 'resetPin'])->name('rumah.reset-pin');
        Route::post('/rumah/{rumah}/qr-baru', [Admin\RumahController::class, 'buatUlangQr'])->name('rumah.qr-baru');
        Route::get('/qr', [Admin\RumahController::class, 'qr'])->name('qr');

        Route::get('/topup', [Admin\TopupController::class, 'index'])->name('topup');
        Route::post('/topup/tunai', [Admin\TopupController::class, 'tunai'])->name('topup.tunai');
        Route::post('/topup/{topup}/cek', [Admin\TopupController::class, 'cek'])->name('topup.cek');
        Route::post('/topup/{topup}/batal', [Admin\TopupController::class, 'batal'])->name('topup.batal');
        Route::post('/topup/{topup}/tutup-catatan', [Admin\TopupController::class, 'tutupCatatan'])->name('topup.tutup-catatan');

        Route::get('/rekap', [Admin\RekapController::class, 'index'])->name('rekap');
        Route::get('/rekap/{tanggal}', [Admin\RekapController::class, 'show'])
            ->where('tanggal', '\d{4}-\d{2}-\d{2}')->name('rekap.hari');
        Route::post('/transaksi/{transaksi}/batalkan', [Admin\RekapController::class, 'batalkan'])->name('transaksi.batalkan');

        Route::get('/kas', [Admin\KasController::class, 'index'])->name('kas');
        Route::post('/kas', [Admin\KasController::class, 'store'])->name('kas.store');
        Route::delete('/kas/{pemindahan}', [Admin\KasController::class, 'destroy'])->name('kas.destroy');

        Route::get('/pengaturan', [Admin\PengaturanController::class, 'edit'])->name('pengaturan');
        Route::post('/pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});
