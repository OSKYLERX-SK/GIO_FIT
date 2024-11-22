<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index(){
        $ip = $_SERVER['REMOTE_ADDR']; 
        info("Index $ip");
        return view('index');
    }
}
