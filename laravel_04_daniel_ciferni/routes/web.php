<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SneakerController;

Route::get('/', [SneakerController::class, 'home'])->name('welcome');
Route::get('/sneakers', [SneakerController::class, 'index'])->name('index');
Route::get('/sneakers/{id}', [SneakerController::class, 'show'])->name('show');
