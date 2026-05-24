<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CategoriaController;

/*
|--------------------------------------------------------------------------
| API Routes  –  routes/api.php
|--------------------------------------------------------------------------
*/

Route::apiResource('libros',     LibroController::class)
     ->only(['index', 'store', 'destroy']);

Route::apiResource('categorias', CategoriaController::class)
     ->only(['index', 'store', 'destroy']);
