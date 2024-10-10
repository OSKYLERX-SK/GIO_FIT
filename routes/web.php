<?php

use App\Http\Controllers\{HomeController, LoginController, RolController};
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'indexget']);
Route::get('/login/{rol}', [RolController::class, 'index']);
Route::post('/login', [LoginController::class, 'indexget']);
Route::get('/beforeLogin', [LoginController::class, 'beforeget']);
Route::post('/beforeLogin', [LoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion
Route::get('/register', [LoginController::class, 'registerget']);
Route::post('/register', [LoginController::class, 'registerpost']);
