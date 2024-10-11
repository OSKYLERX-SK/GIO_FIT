<?php

use App\Http\Controllers\{AdminController, HomeController, LoginController, RolController};
use App\Models\Administrativo;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'indexget']);
Route::post('/login', [LoginController::class, 'indexpost']);
Route::get('/beforeLogin', [LoginController::class, 'beforeget']);
Route::post('/beforeLogin', [LoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion
Route::get('/register', [LoginController::class, 'registerget']);
Route::post('/register', [LoginController::class, 'registerpost']);
Route::get('/perfiladmin', [AdminController::class, 'index']);
Route::post('/perfiladmin', [AdminController::class, 'index']);


//Route::get('/login/{rol}', [RolController::class, 'index']);