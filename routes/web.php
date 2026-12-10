<?php

use App\Http\Controllers\ObrasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ObrasController::class, 'index'])->name('obras.index');
Route::get('/obras/{obra}', [ObrasController::class, 'show'])->name('obras.show');
