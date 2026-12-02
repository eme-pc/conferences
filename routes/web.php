<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/konferencijos');

Route::middleware('guest')->group(function (): void {
    Route::get('/prisijungti', [AuthController::class, 'create'])->name('login');
    Route::post('/prisijungti', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::get('/konferencijos', [ConferenceController::class, 'index'])->name('conferences.index');

Route::middleware('auth')->group(function (): void {
    Route::post('/atsijungti', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/konferencijos/nauja', [ConferenceController::class, 'create'])->name('conferences.create');
    Route::post('/konferencijos', [ConferenceController::class, 'store'])->name('conferences.store');
    Route::get('/konferencijos/{conference}/redaguoti', [ConferenceController::class, 'edit'])->name('conferences.edit');
    Route::put('/konferencijos/{conference}', [ConferenceController::class, 'update'])->name('conferences.update');
    Route::delete('/konferencijos/{conference}', [ConferenceController::class, 'destroy'])->name('conferences.destroy');
});

Route::get('/konferencijos/{conference}', [ConferenceController::class, 'show'])->name('conferences.show');
