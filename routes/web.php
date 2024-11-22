<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Administracion\{UsuarioController, PagoController, PerfilController, PromocionesController, SuscripcionController};
use App\Http\Controllers\Disciplinas\DisciplinaController;
use App\Http\Controllers\Disciplinas\ReservaController;

use App\Http\Controllers\Disciplinas\SalaController;
use App\Http\Controllers\Usuarios\{LoginController, BeforeLoginController, ClienteController, NutricionistaController, AdminController};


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

Route::get('/perfilcliente/pago',[ClientePagoController::class],'index')->name('Pago');

Route::get('/perfilnutricionista',[NutricionistaController::class,'nutricionistaget']);
Route::post('/perfilnutricionista',[NutricionistaController::class,'nutricionistapost']);

Route::get('/perfiladmin/disciplinas', [DisciplinaController::class, 'disget']);
Route::post('/perfiladmin/disciplinas', [DisciplinaController::class, 'dispost']);

Route::get('/perfilcliente/reservas', [ReservaController::class, 'reservasget']);
Route::post('/perfilcliente/reservas', [ReservaController::class, 'reservaspost']);

Route::get('/perfiladmin/sala', [SalaController::class, 'salasget']);
Route::post('/perfiladmin/sala', [SalaController::class, 'salaspost']);

//Route::get('/login/{rol}', [RolController::class, 'index']);