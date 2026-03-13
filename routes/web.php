<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

// Tela de login
Route::get('/login', [AuthController::class, 'index'])->name('login');

// Processamento de login
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');

// Criação de usuario
Route::get('/create-user', [UserController::class, 'create'])->name('user.create');

Route::post('/store-user', [UserController::class, 'store'])->name('user.store');