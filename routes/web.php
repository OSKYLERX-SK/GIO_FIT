<?php

use App\Http\Controllers\{HomeController, LoginController, RolController,AdminController};
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class, 'index']);


Route::get('/login', [LoginController::class, 'indexget']);
Route::post('/login', [LoginController::class, 'indexpost']);
Route::get('/beforeLogin', [LoginController::class, 'beforeget']);
Route::post('/beforeLogin', [LoginController::class, 'beforepost']); //este dice que tipo de rol iniciara sesion
Route::get('/register', [LoginController::class, 'registerget']);
Route::post('/register', [LoginController::class, 'registerpost']);
//Route::get('/perfiladmin', function(){ return view('perfiladmin'); });
//Route::get('/perfiladmin', function(){ return view('perfiladmin'); });
Route::get('/perfiladmin', [AdminController::class,'indexget']);
Route::post('/perfiladmin', [AdminController::class,'indexpost']);

//Route::get('/login/{rol}', [RolController::class, 'index']);