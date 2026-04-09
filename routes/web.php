<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

Route::get('/',[UserController::class,'index']);
Route::get('/SignUp',[UserController::class,'SignUp']);

Route::post('/SignUp',[UserController::class,'UserCreate'])->name('UserCreate.create');
