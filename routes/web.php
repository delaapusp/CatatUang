
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

// Halaman utama langsung ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Kategori
    Route::resource('categories', CategoryController::class);

    // Transaksi
    Route::resource('transactions', TransactionController::class);

    // Download PDF
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])
        ->name('reports.pdf');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::post('/profile/upload-photo', [ProfileController::class, 'uploadPhoto'])
    ->name('profile.upload-photo');

});

// Autentikasi Laravel Breeze
require __DIR__.'/auth.php';
