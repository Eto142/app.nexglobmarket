<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'index'])->name('home');
Route::get('/profiles/{profile:slug}', [ProfileController::class, 'show'])->name('profiles.show');
