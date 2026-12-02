<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;

// Halaman utama diarahkan ke daftar proyek
Route::get('/', function () {
    return redirect()->route('projects.index');
});

// Route CRUD untuk proyek
Route::resource('projects', ProjectController::class);

// Route CRUD untuk penawaran
Route::resource('bids', BidController::class);