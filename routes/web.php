<?php

use App\Http\Controllers\{HomeController, LoginController};
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);

Route::get('/login', [LoginController::class, 'index']);

Route::get('/beforeLogin', [LoginController::class, 'before']);

Route::get('/register', [LoginController::class, 'register']);
Route::post('/register', [LoginController::class, 'store']);
