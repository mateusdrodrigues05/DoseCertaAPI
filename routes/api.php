<?php


use App\Http\Controllers\IngredientesController;
use App\Http\Controllers\PacksController;
use App\Http\Controllers\PratosController;
use App\Http\Controllers\CarrinhoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinhaCarrinhoController;



Route::get('/pratos', [PratosController::class, 'index']);
Route::get('/prato/{prato}', [PratosController::class, 'show']);

Route::get('/packs', [PacksController::class, 'index']);


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    //user auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    //carrinho
    Route::get('/carrinho', [CarrinhoController::class, 'show']);
    Route::post('/carrinho', [CarrinhoController::class, 'store']);
    Route::post('/carrinho/pagar', [CarrinhoController::class, 'pagar']);
    //linhascarrinho
    Route::post('/carrinho/linhas', [LinhaCarrinhoController::class, 'store']);
    Route::delete('/carrinho/linhas/{id}', [LinhaCarrinhoController::class, 'destroy']);
});



//test for android api tokens
Route::get('/debug-token', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'token_received' => $request->bearerToken() !== null,
        'token_valid' => $request->bearerToken() !== null
            && \Laravel\Sanctum\PersonalAccessToken::findToken($request->bearerToken()) !== null,
    ]);
});