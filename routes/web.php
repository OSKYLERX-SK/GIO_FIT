<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function(){
    return view('login');
});

Route::get('/beforeLogin', function(){
    return view('beforeLogin');
});

Route::get('/register', function(){
    return view('register');
});
