<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   public function print1(){
    return "welcome prin Controller";
}
public function page(){
    return view('welcome');
}
public function login(){
    return view('loginpages.login');
}
}
