<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SertifikatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



// Dashboard Admin dan Dosen
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard Mahasiswa
Route::get('/dashboard-mahasiswa', function () {
    return view('dashboard-mahasiswa');
})->middleware(['auth', 'role:mahasiswa'])->name('dashboard-mahasiswa');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// Mahasiswa
Route::middleware(['auth','role:mahasiswa'])->group(function () {
    Route::post('/sertifikat/store', [SertifikatController::class, 'store']);
});

// Dosen
Route::middleware(['auth','role:dosen'])->group(function () {
    Route::post('/sertifikat/{id}/approve', [SertifikatController::class, 'approve']);
    Route::post('/sertifikat/{id}/reject', [SertifikatController::class, 'reject']);
});



require __DIR__.'/auth.php';
