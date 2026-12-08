<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

// Halaman Awal & Autentikasi
Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==================== ROUTE MAHASISWA ====================
Route::middleware(['auth', 'role:MAHASISWA'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
        Route::get('/reports', [MahasiswaController::class, 'indexReports'])->name('reports.index');
        Route::get('/reports/create', [MahasiswaController::class, 'createReport'])->name('reports.create');
        Route::post('/reports', [MahasiswaController::class, 'storeReport'])->name('reports.store');
        Route::get('/reports/{report}', [MahasiswaController::class, 'showReport'])->name('reports.show');
        Route::get('/education', [MahasiswaController::class, 'education'])->name('education');
    });

// ==================== ROUTE PETUGAS KEBERSIHAN ====================
Route::middleware(['auth', 'role:PETUGAS'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
        Route::get('/reports', [PetugasController::class, 'indexReports'])->name('reports.index');
        Route::get('/reports/{report}', [PetugasController::class, 'showReport'])->name('reports.show');
        Route::patch('/reports/{report}/status', [PetugasController::class, 'updateStatus'])->name('reports.updateStatus');
    });

// ==================== ROUTE ADMINISTRATOR ====================
Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Titik Sampah
        Route::get('/waste-spots', [AdminController::class, 'indexWasteSpots'])->name('waste-spots.index');
        Route::post('/waste-spots', [AdminController::class, 'storeWasteSpot'])->name('waste-spots.store');
        Route::put('/waste-spots/{wasteSpot}', [AdminController::class, 'updateWasteSpot'])->name('waste-spots.update');
        Route::delete('/waste-spots/{wasteSpot}', [AdminController::class, 'destroyWasteSpot'])->name('waste-spots.destroy');

        // Konten Edukasi
        Route::get('/educations', [AdminController::class, 'indexEducations'])->name('educations.index');
        Route::post('/educations', [AdminController::class, 'storeEducation'])->name('educations.store');
        Route::put('/educations/{education}', [AdminController::class, 'updateEducation'])->name('educations.update');
        Route::delete('/educations/{education}', [AdminController::class, 'destroyEducation'])->name('educations.destroy');

        // Manajemen Pengguna
        Route::get('/users', [AdminController::class, 'indexUsers'])->name('users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');

        // Jejak Audit Sistem
        Route::get('/logs', [AdminController::class, 'activityLogs'])->name('logs.index');
    });