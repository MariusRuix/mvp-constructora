<?php

use App\Http\Controllers\ClientesController;
use App\Http\Controllers\ObrasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ObrasController::class, 'index'])->name('obras.index');
Route::get('/obras/{obra}', [ObrasController::class, 'show'])->name('obras.show');
Route::get('/clientes', [ClientesController::class, 'index'])->name('clientes.index');
Route::get('/clientes/{cliente}', [ClientesController::class, 'show'])->name('clientes.show');
