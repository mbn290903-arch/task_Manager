<?php
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TacheController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/projets', [ProjetController::class, 'index'])->middleware('auth:sanctum');
Route::post('/projets',[ProjetController::class, 'store'])->middleware('auth:sanctum');
Route::get('/projets/{id}', [ProjetController::class, 'show'])->middleware('auth:sanctum');
Route::put('/projets/{id}', [ProjetController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/projets/{id}', [ProjetController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('/projets/{id}/taches', [TacheController::class, 'index'])->middleware('auth:sanctum');
Route::post('/projets/{id}/taches', [TacheController::class, 'store'])->middleware('auth:sanctum');

Route::get('/projets/{id}/taches/{tacheId}', [TacheController::class, 'show'])->middleware('auth:sanctum');
Route::put('/projets/{id}/taches/{tacheId}', [TacheController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/projets/{id}/taches/{tacheId}', [TacheController::class, 'destroy'])->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');