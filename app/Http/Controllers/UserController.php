<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   function UserHome(){
    return view("home");
   }
   function UserAbout(){
    return view("about");
   }
   function UserLogin(){
    return view("login");
   }
}
