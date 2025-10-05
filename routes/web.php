<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\PhotoboothController;

Route::get('/', [PhotoboothController::class, 'index']);
Route::post('/save-photo', [PhotoboothController::class, 'savePhoto'])->name('save-photo');

