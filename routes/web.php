<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

/*
 | MATERI 11 - Route, Middleware & Controller
 |
 | Tiga lapis akses sesuai laporan (bagian 1.3 dan 2.2):
 |   1. Publik      : beranda, katalog, detail alat (tanpa login)  -> KF-01, KF-04
 |   2. Pelanggan   : middleware auth + role:customer              -> KF-05 s.d. KF-09
 |   3. Admin       : middleware auth + role:admin, prefix /admin  -> KF-10 s.d. KF-17
 */

// ---------- 1. Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{equipment}', [CatalogController::class, 'show'])->name('catalog.show');

// Endpoint JSON untuk fetch() di JavaScript (KF-05)
Route::get('/api/ketersediaan', AvailabilityController::class)
    ->middleware('throttle:60,1')
    ->name('api.availability');

// ---------- Autentikasi (KF-02, KF-03) ----------
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Bukti pembayaran: pemilik atau admin ----------
Route::get('/pesanan/{rental}/bukti', [RentalController::class, 'proof'])
    ->middleware('auth')
    ->name('rentals.proof');

// ---------- 2. Pelanggan ----------
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/sewa', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/sewa', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/pesanan', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/pesanan/{rental}', [RentalController::class, 'show'])->name('rentals.show');
    Route::post('/pesanan/{rental}/bukti', [RentalController::class, 'uploadProof'])->name('rentals.upload');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ---------- 3. Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('kategori', Admin\CategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->names('categories')
        ->except(['show', 'create']);

    Route::resource('peralatan', Admin\EquipmentController::class)
        ->parameters(['peralatan' => 'equipment'])
        ->names('equipment')
        ->except(['show']);

    Route::get('/pesanan', [Admin\RentalController::class, 'index'])->name('rentals.index');
    Route::get('/pesanan/{rental}', [Admin\RentalController::class, 'show'])->name('rentals.show');
    Route::patch('/pesanan/{rental}/status', [Admin\RentalController::class, 'updateStatus'])->name('rentals.status');
    Route::patch('/pesanan/{rental}/pembayaran', [Admin\RentalController::class, 'updatePayment'])->name('rentals.payment');
    Route::post('/pesanan/{rental}/pengembalian', [Admin\RentalController::class, 'processReturn'])->name('rentals.return');

    Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
});
