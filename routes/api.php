<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD Routes for Paciente
    Route::apiResource('pacientes', UserController::class);

    // Specific PDO Requirement Route
    Route::get('/raw-pacientes', [UserController::class, 'listRaw']);

    // Catálogos
    Route::get('/departamentos', [CatalogoController::class, 'departamentos']);
    Route::get('/municipios', [CatalogoController::class, 'municipios']);
    Route::get('/tipos-documento', [CatalogoController::class, 'tiposDocumento']);
    Route::get('/generos', [CatalogoController::class, 'generos']);
});
