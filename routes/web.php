<?php

use App\Http\Controllers\{HomeController, LoginController};
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'index']);
Route::get('/beforeLogin', [LoginController::class, 'before']);
Route::post('/beforeLogin', [LoginController::class, 'beforedecide']); //este dice que tipo de rol iniciara sesion
Route::get('/register', [LoginController::class, 'register']);
Route::post('/register', [LoginController::class, 'store']);
