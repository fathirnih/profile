<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\IzinController;

// 🔹 Auth
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔹 Dashboard & CRUD (hanya untuk user yang sudah login)
Route::middleware(['auth'])->group(function () {

    // Dashboard Mentor
    Route::get('/dashboard/mentor', function () {
        return view('dashboard.mentor');
    })->name('dashboard.mentor');

    Route::get('/dashboard/inputabsen', [AbsenController::class, 'inputAbsen'])->name('inputabsen.index');

    // Dashboard Siswa
    Route::get('/dashboard/siswa', [AbsenController::class, 'index'])->name('dashboard.siswa');

    // Absen Siswa
    Route::post('/absen/masuk', [AbsenController::class, 'absenMasuk'])->name('absen.masuk');
    Route::post('/absen/pulang/{id}', [AbsenController::class, 'absenPulang'])->name('absen.pulang');

    // CRUD Siswa
    Route::resource('siswa', SiswaController::class);
});

use App\Http\Controllers\MentorController;


// Daftar siswa untuk riwayat absen
Route::get('/dashboard/absens', [MentorController::class, 'absensIndex'])->name('mentor.absens.index');

// Riwayat absen per siswa
Route::get('/dashboard/absens/{id}', [MentorController::class, 'detailAbsen'])->name('mentor.absens.detail');



Route::prefix('dashboard/izin')->middleware('auth')->group(function() {
    Route::get('/', [IzinController::class, 'index'])->name('izin.index');
    Route::post('/store', [IzinController::class, 'store'])->name('izin.store');
});


Route::get('/mentor/izin', [IzinController::class, 'izinMentor'])->name('izin.izinmentor');

// Optional untuk approve/deny
Route::post('/dashboard/izin/setujui/{id}', [IzinController::class, 'setujui'])->name('izin.setujui');
Route::post('/dashboard/izin/tolak/{id}', [IzinController::class, 'tolak'])->name('izin.tolak');

use App\Http\Controllers\ProfilController;


Route::get('/dashboard/profil', [ProfilController::class, 'index'])->name('profil.index');
Route::post('/dashboard/profil', [ProfilController::class, 'update'])->name('profil.update');
Route::post('/dashboard/profil/hapus', [ProfilController::class, 'destroy'])->name('profil.destroy');

