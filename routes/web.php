<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeaguardController;

// Halaman Landing / Login
Route::get('/', [SeaguardController::class, 'index']);

// Halaman Katalog / Radar Kapal
Route::get('/keberangkatan', [SeaguardController::class, 'keberangkatan']);

// Halaman Detail Kapal (Menggunakan Route Parameter {id})
Route::get('/keberangkatan/{id}', [SeaguardController::class, 'detail']);