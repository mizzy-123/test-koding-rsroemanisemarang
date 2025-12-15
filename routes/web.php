<?php

use App\Http\Controllers\InputPasienController;
use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard');
});

Route::get('/dashboard/input-pasien', [InputPasienController::class, 'index']);
Route::post('/dashboard/input-pasien', [InputPasienController::class,'create'])->name('input-pasien.store');

Route::get('/dashboard/pasien', [PasienController::class, 'index']);
Route::get('/api/pasien/json', [PasienController::class, 'getJson'])->name('pasien.json');
