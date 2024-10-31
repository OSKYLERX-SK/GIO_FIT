<?php

use App\Http\Controllers\{HomeController, LoginController, AdminController, BeforeLoginController, ClienteController, PagoController, RegisterController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'loginget']);
Route::post('/login', [LoginController::class, 'loginpost']);

Route::get('/beforeLogin', [BeforeLoginController::class, 'beforeget']);
Route::post('/beforeLogin', [BeforeLoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion

Route::get('/perfiladmin', [AdminController::class, 'adminget'])->name('perfiladminget');
Route::post('/perfiladmin', [AdminController::class, 'adminpost']);
Route::get('/perfiladmin/editar', [AdminController::class, 'editar']);
Route::get('/perfiladmin/eliminar', [AdminController::class, 'eliminar']);

Route::get('/perfilcliente',[ClienteController::class,'clienteget']);
Route::post('/perfilcliente',[ClienteController::class,'clientepost']);

Route::get('/register', [RegisterController::class, 'registerget']);
Route::post('/register', [RegisterController::class, 'registerpost']);


//Route::get('/login/{rol}', [RolController::class, 'index']);