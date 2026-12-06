<?php

use App\Http\Controllers\pageController;
use Illuminate\Support\Facades\Route;



Route::get('/', [pageController::class, 'login']);
Route::get('/dashboard', [pageController::class, 'dashboard']);
Route::get('/register', [pageController::class, 'register']);
Route::get('/course/create', [pageController::class, 'create']);
Route::get('/course/edit/{id}', [pageController::class, 'edit']);