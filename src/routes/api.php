<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Agregar el controlador EventoController
use App\Http\Controllers\EventoController;

/**
 * Rutas para el recurso Evento;
 */

// Recuperar todos los eventos
Route::get('/eventos', [EventoController::class, 'index']);

// Almacenar un Evento nuevo
Route::post('/eventos', [EventoController::class, 'store']);

// recuperar un Evento específico
Route::get('/eventos/{id}', [EventoController::class, 'show']);

// Actualizar un Evento específico
Route::put('/eventos/{evento}', [EventoController::class, 'update']);

// Eliminar un Evento específico
Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);
