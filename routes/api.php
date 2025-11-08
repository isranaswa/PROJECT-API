<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;

// Route bawaan Laravel
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Endpoint login
Route::post('/login', [AuthController::class, 'login']);

// Endpoint mahasiswa (pakai token)
Route::middleware('auth:sanctum')->get('/mahasiswa', [MahasiswaController::class, 'index']);
