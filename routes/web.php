<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

Route::get('/cuadratica', [OperacionesController::class, 'cuadratica']);
Route::get('/triangulo', [OperacionesController::class, 'triangulo']);
Route::get('/circulo', [OperacionesController::class, 'circulo']);
Route::get('/factorial', [OperacionesController::class, 'factorial']);
Route::get('/primo', [OperacionesController::class, 'primo']);
Route::get('/amigos', [OperacionesController::class, 'amigos']);