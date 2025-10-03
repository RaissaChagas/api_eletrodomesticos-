<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstoqueController;

Route::prefix('estoque')->group(function () {
    Route::get('/', [EstoqueController::class, 'index']);
    Route::post('/', [EstoqueController::class, 'store']);
    Route::get('/{id}', [EstoqueController::class, 'show']);
    Route::put('/{id}', [EstoqueController::class, 'update']);
    Route::delete('/{id}', [EstoqueController::class, 'destroy']);
    Route::post('/{id}/saida', [EstoqueController::class, 'registrarSaida']);
});