<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

Route::get('/',[UserController::class,'index']);

//Route::get('/{name}',[Controllers\TestClass::class,'test']);
//use App\Http\Controllers\UserController;

//Route::get('/', [UserController::class, 'index']);
