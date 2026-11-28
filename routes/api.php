<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrintAgentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Solex Print Client Agent Ingestion Endpoints (v1)
Route::prefix('v1/agent')->group(function () {
    Route::post('/log-print', [PrintAgentController::class, 'logPrint']);
    Route::post('/heartbeat', [PrintAgentController::class, 'heartbeat']);
    Route::get('/printers', [PrintAgentController::class, 'getPrinters']);
});
