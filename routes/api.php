<?php


use App\Http\Controllers\IngredientesController;
use App\Http\Controllers\PacksController;
use App\Http\Controllers\PratosController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/pratos', [PratosController::class, 'index']);
Route::get('/prato/{prato}', [PratosController::class, 'show']);

Route::get('/packs', [PacksController::class, 'index']);


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});

Route::get('/debug-token', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'token_received' => $request->bearerToken() !== null,
        'token_valid' => $request->bearerToken() !== null
            && \Laravel\Sanctum\PersonalAccessToken::findToken($request->bearerToken()) !== null,
    ]);
});