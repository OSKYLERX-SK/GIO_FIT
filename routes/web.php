<?php

use App\Http\Controllers\{HomeController, LoginController, RolController, AdminController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'loginget']);
Route::post('/login', [LoginController::class, 'loginpost']);
Route::get('/beforeLogin', [LoginController::class, 'beforeget']);
Route::post('/beforeLogin', [LoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion
Route::get('/perfiladmin', [AdminController::class, 'adminget']);
Route::post('/perfiladmin', [AdminController::class, 'adminpost']);
Route::get('/register', [LoginController::class, 'registerget']);
Route::post('/register', [LoginController::class, 'registerpost']);
Route::get('/perfilcliente', [RolController::class, 'clienteget']);
Route::post('/perfilcliente', [RolController::class, 'clientepost']);


//Route::get('/login/{rol}', [RolController::class, 'index']);