<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienDashboardController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\Admin\ObatController;
use Illuminate\Support\Facades\Route;
use App\Models\Jadwal;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\JadwalPeriksaController;
use App\Http\Controllers\DaftarPoliController;
use App\Http\Controllers\DokterDashboardController;
use App\Http\Controllers\PeriksaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/antrian', function () {
    $jadwal = Jadwal::all();

    return response()->json([
        'jadwal' => $jadwal->map(function ($j) {
            return [
                'id' => $j->id,
                'current' => $j->no_antrian_saat_ini
            ];
        })
    ]);
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('polis', PoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('jadwal', JadwalPeriksaController::class);
    Route::resource('obat', ObatController::class);
});

/*
|--------------------------------------------------------------------------
| DOKTER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->group(function () {

        Route::get('/dashboard', [DokterDashboardController::class, 'index'])
            ->name('dokter.dashboard');

        Route::get('/periksa/{id}', [PeriksaController::class, 'create'])
            ->name('dokter.periksa.create');

        Route::post('/periksa', [PeriksaController::class, 'store'])
            ->name('dokter.periksa.store');

    });

/*
|--------------------------------------------------------------------------
| PASIEN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {

    // ✅ pakai controller (biar bisa kirim data)
    Route::get('/dashboard', [PasienDashboardController::class, 'index'])
        ->name('pasien.dashboard');
    Route::post('/daftar', [DaftarPoliController::class, 'store'])->name('daftar.store');
    Route::post('/daftar-poli', [DaftarPoliController::class, 'store'])
    ->name('daftar.poli');
    Route::get('/riwayat', [PasienDashboardController::class, 'riwayat'])
        ->name('pasien.riwayat');
    Route::get('/riwayat/{id}', [PasienDashboardController::class, 'detailRiwayat'])
        ->name('pasien.riwayat.detail');
});