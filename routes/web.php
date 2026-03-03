<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\AuthController;


// Redireciona a raiz do site para a tela de login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de Autenticação (Públicas - qualquer um pode tentar logar)
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas do Sistema (PROTEGIDAS PELO MIDDLEWARE 'auth')
Route::resource('clientes', ClienteController::class)->middleware('auth');
Route::resource('produtos', ProdutoController::class)->middleware('auth');
