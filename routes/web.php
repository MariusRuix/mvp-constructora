<?php

use App\Http\Controllers\ClientesController;
use App\Http\Controllers\ImportacionController;
use App\Http\Controllers\ObrasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ObrasController::class, 'index'])->name('obras.index');
Route::get('/obras/{obra}', [ObrasController::class, 'show'])->name('obras.show');
Route::get('/clientes', [ClientesController::class, 'index'])->name('clientes.index');
Route::get('/clientes/{cliente}', [ClientesController::class, 'show'])->name('clientes.show');
Route::get('/importar', [ImportacionController::class, 'create'])->name('importar');
Route::get('/importar/ejemplo', [ImportacionController::class, 'ejemplo'])->name('importar.ejemplo');
Route::post('/importar', [ImportacionController::class, 'store'])->name('importar.store');
Route::view('/datos-de-ejemplo', 'datos-ejemplo')->name('datos-ejemplo');
Route::view('/plan', 'plan')->name('plan');
Route::view('/alcance', 'alcance')->name('alcance');
