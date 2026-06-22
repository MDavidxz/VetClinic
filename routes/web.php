<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\CitaController;

Route::get('/', function () { return view('welcome'); });
Route::post('/login', [AuthController::class, 'login']);

// Ruta actualizada para el dashboard con el controlador
Route::get('/dashboard', [CitaController::class, 'index']);

Route::post('/clientes', [ClienteController::class, 'store']);
Route::post('/mascotas', [MascotaController::class, 'store']);
Route::post('/citas', [CitaController::class, 'store']);