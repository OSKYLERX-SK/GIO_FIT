<?php

use App\Http\Controllers\Administracion\AdminController;
use App\Http\Controllers\Administracion\PagoController;
use App\Http\Controllers\Administracion\PerfilController;
use App\Http\Controllers\Administracion\PromocionesController;
use App\Http\Controllers\Administracion\SuscripcionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NutricionistaController;
use App\Http\Controllers\Usuarios\LoginController;
use App\Http\Controllers\Usuarios\BeforeLoginController;
use App\Http\Controllers\Usuarios\ClienteController;
use App\Http\Controllers\Usuarios\UsuarioController;
use App\Models\Nutricionista;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/login', [LoginController::class, 'loginget']);
Route::post('/login', [LoginController::class, 'loginpost']);

Route::get('/beforeLogin', [BeforeLoginController::class, 'beforeget']);
Route::post('/beforeLogin', [BeforeLoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion

Route::get('/perfiladmin', [AdminController::class, 'adminget']);
Route::post('/perfiladmin', [AdminController::class, 'adminpost']);

Route::get('/perfiladmin/usuario', [UsuarioController::class, 'usuarioget']);
Route::post('/perfiladmin/usuario', [UsuarioController::class, 'usuariopost']);

Route::get('/perfiladmin/pago', [PagoController::class, 'pagoget']);
Route::post('/perfiladmin/pago', [PagoController::class, 'pagopost']);

Route::get('/perfiladmin/perfil', [PerfilController::class, 'perfilget']);
Route::post('/perfiladmin/perfil', [PerfilController::class, 'perfilpost']);

Route::get('/perfiladmin/suscripciones', [SuscripcionController::class, 'suscripcionget']);
Route::post('/perfiladmin/suscripciones', [SuscripcionController::class, 'suscripcionpost']);

Route::get('/perfiladmin/promociones', [PromocionesController::class, 'promocionesget']);
Route::post('/perfiladmin/promociones', [PromocionesController::class, 'promocionespost']);


Route::get('/perfilcliente',[ClienteController::class,'clienteget']);
Route::post('/perfilcliente',[ClienteController::class,'clientepost']);

Route::get('/perfilnutricionista',[NutricionistaController::class,'nutricionistaget']);
Route::pos('/perfilnutricionista',[NutricionistaController::class,'nutricionistaposrt']);


//Route::get('/login/{rol}', [RolController::class, 'index']);