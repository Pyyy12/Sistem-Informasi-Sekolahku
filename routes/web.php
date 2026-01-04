<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AbsensiController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// 2. Dashboard Redirector (Pemisah POV)
Route::get('/dashboard', function () {
    if (Auth::user()->role == 'guru') {
        return redirect()->route('guru.dashboard');
    }
    
    // Langsung arahkan siswa ke halaman absen
    return redirect()->route('siswa.absen'); 
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Grup Route SISWA
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/absen', [AbsensiController::class, 'index'])->name('siswa.absen');
    Route::post('/absen/simpan', [AbsensiController::class, 'store'])->name('siswa.simpan');
});

// 4. Grup Route GURU
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/monitoring', [AbsensiController::class, 'monitoring'])->name('guru.dashboard');
});

// 5. Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';