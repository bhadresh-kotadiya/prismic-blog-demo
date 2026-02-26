<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrismicController;

Route::get('/', [PrismicController::class, 'index'])->name('welcome');
Route::get('/blog/{id}', [PrismicController::class, 'show'])->name('blog.show');
