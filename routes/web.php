<?php

use App\Http\Controllers\{HomeController, LoginController, AdminController, BeforeLoginController, PagoController, RegisterController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'loginget']);
Route::post('/login', [LoginController::class, 'loginpost']);

Route::get('/beforeLogin', [BeforeLoginController::class, 'beforeget']);
Route::post('/beforeLogin', [BeforeLoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion

Route::get('/perfiladmin', [AdminController::class, 'adminget'])->name('perfiladminget');
Route::post('/perfiladmin', [AdminController::class, 'adminpost']);

Route::get('/perfiladmin/usuario',[AdminController::class, 'adminusuarioget']);
Route::post('/perfiladmin/usuario',[AdminController::class, 'adminusuariopost']);

Route::get('/perfiladmin/pago',[PagoController::class, 'pagoget']);
Route::post('/perfiladmin/pago',[PagoController::class, 'pagopost']);

Route::get('/perfiladmin/perfil',[AdminController::class, 'admin']);

Route::get('/perfiladmin/promociones',[AdminController::class, 'adminusuario']);

Route::get('/perfiladmin/suscripciones', [AdminController::class, 'editar']);



Route::get('/register', [RegisterController::class, 'registerget']);
Route::post('/register', [RegisterController::class, 'registerpost']);


//Route::get('/login/{rol}', [RolController::class, 'index']);