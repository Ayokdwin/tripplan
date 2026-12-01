<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DestinasiController as AdminDestinasiController;
use App\Http\Controllers\Admin\ImporController;
use App\Http\Controllers\Admin\KotaController;
use App\Http\Controllers\Admin\PenginapanController as AdminPenginapanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\PerjalananController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PUBLIK (Dipakai oleh menu "Jelajahi" User)
// ==========================================
Route::get('/', [BerandaController::class, 'index'])->name('home');

Route::get('/destinasi', [DestinasiController::class, 'index'])
    ->name('destinasi.index');

Route::get('/destinasi/{destinasi}', [DestinasiController::class, 'show'])
    ->name('destinasi.show');

// ==========================================
// 2. AUTENTIKASI
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// 3. PENGGUNA (PERJALANAN)
// ==========================================
Route::middleware('auth')
    ->prefix('perjalanan')
    ->name('perjalanan.')
    ->group(function () {
        Route::get('/', [PerjalananController::class, 'index'])
            ->name('index');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/preferensi', [PerjalananController::class, 'preferensi'])
            ->name('preferensi');

        Route::post('/', [PerjalananController::class, 'simpan'])
            ->name('simpan');

        // Destinasi perjalanan
        Route::get('/{perjalanan}/rekomendasi', [PerjalananController::class, 'rekomendasi'])
            ->name('rekomendasi');

        Route::get('/{perjalanan}/tempat', [PerjalananController::class, 'tempat'])
            ->name('tempat');

        Route::post('/{perjalanan}/tempat', [PerjalananController::class, 'tambahTempat'])
            ->name('tempat.tambah');

        Route::put('/{perjalanan}/tempat/urutan', [PerjalananController::class, 'ubahUrutan'])
            ->name('tempat.urutan');

        Route::delete('/{perjalanan}/tempat/{destinasi}', [PerjalananController::class, 'hapusTempat'])
            ->name('tempat.hapus');

        // Itinerary
        Route::get('/{perjalanan}/rencana', [PerjalananController::class, 'rencana'])
            ->name('rencana');

        Route::post('/{perjalanan}/itinerary', [PerjalananController::class, 'buatItinerary'])
            ->name('itinerary.buat');

        Route::post('/{perjalanan}/itinerary/simpan', [PerjalananController::class, 'simpanItinerary'])
            ->name('itinerary.simpan');

        Route::put('/{perjalanan}/itinerary/pindah', [PerjalananController::class, 'pindahItem'])
            ->name('itinerary.pindah');

        Route::put('/{perjalanan}/itinerary/catatan', [PerjalananController::class, 'ubahCatatan'])
            ->name('itinerary.catatan');

        Route::delete('/{perjalanan}/itinerary/item/{item}', [PerjalananController::class, 'hapusItem'])
            ->name('itinerary.item.hapus');

        // Perjalanan
        Route::patch('/{perjalanan}/judul', [PerjalananController::class, 'ubahJudul'])
            ->name('judul');

        Route::delete('/{perjalanan}', [PerjalananController::class, 'hapus'])
            ->name('hapus');
    });
    
    Route::middleware('auth')->group(function () {
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/sandi', [ProfilController::class, 'ubahSandi'])->name('profil.sandi');
    });

// ==========================================
// 4. ADMIN (Wajib di atas route wildcard /{perjalanan})
// ==========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::resource('kota', KotaController::class)
            ->except('show')
            ->parameters(['kota' => 'kota']);

        Route::resource('destinasi', AdminDestinasiController::class)
            ->except('show')
            ->names('admin.destinasi')
            ->parameters(['destinasi' => 'destinasi']);

        Route::resource('penginapan', AdminPenginapanController::class)
            ->except('show')
            ->parameters(['penginapan' => 'penginapan']);

        Route::get('impor', [ImporController::class, 'index'])->name('admin.impor.index');
        Route::post('impor', [ImporController::class, 'store'])->name('admin.impor.store');
        Route::get('impor/contoh', [ImporController::class, 'contoh'])->name('admin.impor.contoh');

        Route::get('booking', [AdminBookingController::class, 'index'])->name('admin.booking.index');
        Route::patch('booking/{booking}/status', [AdminBookingController::class, 'ubahStatus'])->name('admin.booking.status');
    });

// ==========================================
// 5. PENGINAPAN & BOOKING USER (Wildcard di paling bawah)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');
    Route::post('/booking/{booking}/batalkan', [BookingController::class, 'batalkan'])
        ->name('booking.batalkan');
});

Route::get('/{perjalanan}/penginapan', [PenginapanController::class, 'index'])
    ->name('penginapan');
Route::get('/{perjalanan}/penginapan/{penginapan}', [PenginapanController::class, 'show'])
    ->name('penginapan.detail');
Route::post('/{perjalanan}/booking', [BookingController::class, 'simpan'])
    ->name('booking.simpan');
