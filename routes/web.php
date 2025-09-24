<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

// Página inicial pública
Route::get('/', fn() => view('index'))->name('index');

// Páginas públicas
Route::get('/sobre', fn() => view('sobre'))->name('sobre');
Route::get('/aulas', fn() => view('aulas'))->name('aulas');
Route::get('/contato', fn() => view('contato'))->name('contato');

// Autenticação (login, register, logout etc.)
Auth::routes();

// Dashboard / área logada
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
});

Auth::routes();



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
