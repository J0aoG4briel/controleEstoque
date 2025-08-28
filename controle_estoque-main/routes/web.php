<?php

use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

Route::resource('produtos', ProdutoController::class);
Route::resource('clientes', ClienteController::class);
Route::get('/pro', [ProdutoController::class, 'index'])->name('inicial');