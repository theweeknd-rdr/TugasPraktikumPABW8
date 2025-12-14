<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;



Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

Route::get('/mahasiswa/get-data', [MahasiswaController::class, 'getData'])->name('mahasiswa.get-data');
