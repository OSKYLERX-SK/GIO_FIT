<?php

use App\Http\Controllers\{HomeController, LoginController, RolController,AdminController};
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'indexget']);
Route::post('/login', [LoginController::class, 'indexpost']);
Route::get('/beforeLogin', [LoginController::class, 'beforeget']);
Route::post('/beforeLogin', [LoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion
Route::get('perfiladmin/register', [LoginController::class, 'registerget']);
Route::post('perfiladmin/register', [LoginController::class, 'registerpost']);
Route::post('perfiladmin/eliminar', [AdminController::class, 'eliminar']);
Route::get('/perfiladmin', [AdminController::class, 'adminget']);
Route::post('/perfiladmin', [AdminController::class, 'editar']);
Route::get('/perfilcliente', [RolController::class, 'clienteget']);
Route::post('/perfilcliente', [RolController::class, 'clientepost']);


//Route::get('/login/{rol}', [RolController::class, 'index']);