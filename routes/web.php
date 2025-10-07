
<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Administracion\{UsuarioController, PagoController, PerfilController, PromocionesController, SuscripcionController};
use App\Http\Controllers\Disciplinas\DisciplinaController;
use App\Http\Controllers\Disciplinas\ReservaController;

use App\Http\Controllers\Disciplinas\SalaController;
use App\Http\Controllers\Usuarios\{LoginController, BeforeLoginController, ClienteController, NutricionistaController, AdminController, ClientePagoController};


Route::get('/', [HomeController::class, 'index']);

Route::get('/login', [LoginController::class, 'loginget']);
Route::post('/login', [LoginController::class, 'loginpost']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/beforeLogin', [BeforeLoginController::class, 'beforeget']);
Route::post('/beforeLogin', [BeforeLoginController::class, 'beforepost']);

Route::get('/perfiladmin', [AdminController::class, 'adminget']);
Route::post('/perfiladmin', [AdminController::class, 'adminpost']);

Route::get('/perfiladmin/usuario', [UsuarioController::class, 'usuarioget']);
Route::post('/perfiladmin/usuario', [UsuarioController::class, 'usuariopost']);


Route::get('/perfiladmin/perfil', [PerfilController::class, 'perfilget']);
Route::post('/perfiladmin/perfil', [PerfilController::class, 'perfilpost']);



Route::get('/perfilcliente',[ClienteController::class,'clienteget']);
Route::post('/perfilcliente',[ClienteController::class,'clientepost']);


Route::get('/perfilnutricionista',[NutricionistaController::class,'nutricionistaget']);
Route::post('/perfilnutricionista',[NutricionistaController::class,'nutricionistapost']);



//Route::get('/login/{rol}', [RolController::class, 'index']);