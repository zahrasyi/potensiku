<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\UkmController;
use Illuminate\Support\Facades\Route;

// Halaman Utama -> Landing Page PotensiKu
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Grup Halaman Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kuesioner Minat & Bakat
    Route::get('/questions/{jenis}', [QuestionController::class, 'index'])
        ->whereIn('jenis', ['minat', 'bakat'])
        ->name('questions.index');
    Route::post('/questions/{jenis}', [QuestionController::class, 'store'])
        ->whereIn('jenis', ['minat', 'bakat'])
        ->name('questions.store');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    // Manajemen UKM
    Route::get('/ukm', [UkmController::class, 'index'])->name('ukms.index');
    Route::post('/ukm', [UkmController::class, 'store'])->name('ukms.store');
    Route::put('/ukm/{ukm}', [UkmController::class, 'update'])->name('ukms.update');
    Route::delete('/ukm/{ukm}', [UkmController::class, 'destroy'])->name('ukms.destroy');
});