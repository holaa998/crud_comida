<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlatilloController;
use Illuminate\Support\Facades\Route;

// ====================================
// RUTAS PUBLICAS (no requieren token)
// ====================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/health', function () {
    return response()->json([
        'status'  => 'OK',
        'message' => 'API de Comida funcionando',
        'version' => '2.0 - Con autenticacion',
    ]);
});

// ====================================
// RUTAS PROTEGIDAS (requieren token)
// ====================================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    Route::apiResource('platillos', PlatilloController::class);
});