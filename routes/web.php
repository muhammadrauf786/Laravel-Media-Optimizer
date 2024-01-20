<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaUploadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [MediaUploadController::class, 'create'])->name('media.create');
Route::post('/upload', [MediaUploadController::class, 'store'])->name('media.store');
