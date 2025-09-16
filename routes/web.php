<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Users', [ClientController::class,'index'])->name('Users.index');
Route::get('/Users/Create', [ClientController::class,'create'])->name('Users.create');
Route::get('/Users/{id}',[ClientController::class,'show'])->name('Users.show');
Route::post('/Users', [ClientController::class,'store'])->name('Users.store');
Route::delete('/Users/{id}',[ClientController::class,'destory'])->name('Users.delete');