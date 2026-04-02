<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;


// Route::get('/', [DataController::class, 'index'])->('index');
// Route::post('/tambah', [DataController::class, 'store'])->('store');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tambah', function () {
    return view('tambah');
});
