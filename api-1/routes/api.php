<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, InitialLoadController, MarkController, VehicleController};

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas protegidas por JWT
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Disparar carga inicial (busca marcas FIPE e manda para fila)
    Route::post('/v1/carga-inicial', [InitialLoadController::class, 'index'])->middleware(['ability:carga-inicial']);
    
    // Marcas
    Route::get('/v1/marcas', [MarkController::class, 'index'])->middleware(['ability:marcas']);
    
    // Veículos
    Route::get('/v1/veiculos/{markId}', [VehicleController::class, 'byBrand'])->middleware(['ability:veiculos']);
    Route::put('/v1/veiculos/{id}', [VehicleController::class, 'update'])->middleware(['ability:veiculos-atualizar']);
});

Route::post('/v1/login', [AuthController::class, 'login']);

Route::fallback(function() {
    return response()->json([
        'status' => '403',
        'message' => 'Erro'
    ]);
});