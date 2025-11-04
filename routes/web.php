<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/home',[UserController::class,'UserHome']);
Route::get('/about',[UserController::class,'UserAbout']);
Route::get('/login',[UserController::class,'UserLogin']);