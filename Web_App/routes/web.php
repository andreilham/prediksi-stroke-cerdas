<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrediksiController;

// Menampilkan form prediksi di halaman utama
Route::get('/', [PrediksiController::class, 'index']);

// Menangani pengiriman data ke AI saat tombol diklik
Route::post('/prediksi', [PrediksiController::class, 'prosesPrediksi']);