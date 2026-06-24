<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataPointController;
use App\Http\Controllers\WisataPolylineController;
use App\Http\Controllers\WisataPolygonController;

/* ================= BERANDA ================= */
Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return redirect('/peta');
})->middleware('auth')->name('dashboard');

/* ================= PETA (HARUS LOGIN UNTUK CRUD SAJA, TAPI PETA BOLEH PUBLIC) ================= */
Route::get('/peta', [WisataPointController::class, 'peta']);

/* ================= AUTH PROTECTED ================= */
Route::middleware(['auth'])->group(function () {

    // INDEX (INI YANG KAMU LUPA)
    Route::get('/wisata', [WisataPointController::class, 'index']);
    Route::get('/jalur', [WisataPolylineController::class, 'index']);
    Route::get('/kawasan', [WisataPolygonController::class, 'index']);

    // WISATA
    Route::get('/wisata/create', [WisataPointController::class, 'create']);
    Route::post('/wisata/store', [WisataPointController::class, 'store']);
    Route::get('/wisata/edit/{id}', [WisataPointController::class, 'edit']);
    Route::post('/wisata/update/{id}', [WisataPointController::class, 'update']);
    Route::get('/wisata/delete/{id}', [WisataPointController::class, 'destroy']);

    // JALUR
    Route::get('/jalur/create', [WisataPolylineController::class, 'create']);
    Route::post('/jalur/store', [WisataPolylineController::class, 'store']);
    Route::get('/jalur/edit/{id}', [WisataPolylineController::class, 'edit']);
    Route::post('/jalur/update/{id}', [WisataPolylineController::class, 'update']);
    Route::get('/jalur/delete/{id}', [WisataPolylineController::class, 'destroy']);

    // KAWASAN
    Route::get('/kawasan/create', [WisataPolygonController::class, 'create']);
    Route::post('/kawasan/store', [WisataPolygonController::class, 'store']);
    Route::get('/kawasan/edit/{id}', [WisataPolygonController::class, 'edit']);
    Route::post('/kawasan/update/{id}', [WisataPolygonController::class, 'update']);
    Route::get('/kawasan/delete/{id}', [WisataPolygonController::class, 'destroy']);
});

require __DIR__.'/auth.php';
