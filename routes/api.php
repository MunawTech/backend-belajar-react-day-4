<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ✅ AUTH (JANGAN DI DALAM MIDDLEWARE)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ✅ KAS (boleh nanti pakai auth kalau mau)
Route::get('/kas', [KasController::class, 'index']);
Route::post('/kas', [KasController::class, 'store']);
Route::put('/kas/{id}', [KasController::class, 'update']);
Route::delete('/kas/{id}', [KasController::class, 'destroy']);
