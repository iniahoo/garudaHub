<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RatingController;

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login']);

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Proses logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

       // CRUD proyek dan penawaran
    Route::resource('projects', ProjectController::class);
    Route::resource('bids', BidController::class);
    
    Route::post('/bids/{bid}/rating', [RatingController::class, 'store'])
    ->name('ratings.store');

});

// Halaman utama
Route::get('/', function () {
    return redirect()->route('projects.index');
});