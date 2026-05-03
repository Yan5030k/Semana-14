<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MiController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hi', [MiController::class, 'index']);
Route::get('/cereales', [MiController::class, 'cereales']);
Route::get('/mariscos', [MiController::class, 'mariscos']);