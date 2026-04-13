<?php
use App\Http\Controllers\PlatilloController;
use Illuminate\Support\Facades\Route;

Route::apiResource('platillos', PlatilloController::class);

Route::get('/health', function () {
    return response()->json([
        'status'  => 'OK',
        'message' => 'API de Comida funcionando',
        'version' => '1.0',
    ]);
});