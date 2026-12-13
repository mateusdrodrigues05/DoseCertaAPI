<?php


use App\Http\Controllers\IngredientesController;
use App\Http\Controllers\PacksController;
use App\Http\Controllers\PratosController;
use Illuminate\Support\Facades\Route;


Route::get('/pratos', [PratosController::class, 'index']);
Route::get('/prato/{prato}', [PratosController::class, 'show']);

Route::get('/packs', [PacksController::class, 'index']);