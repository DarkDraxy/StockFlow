<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;

Route::get('/', function () {
    return view('layouts.app');
});

Route::resource('categorias', CategoriaController::class);

Route::resource('articulos', ArticuloController::class);

Route::resource('prestamos', PrestamoController::class);

Route::resource('usuarios', UsuarioController::class);

Route::resource('roles', RolController::class);
