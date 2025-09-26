<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
    
Route::get('custom-validation', [UserController::class, 'create']);
Route::post('custom-validation', [UserController::class, 'store'])->name('validate');

Route::get('/', function () {
    return view('welcome');
});
