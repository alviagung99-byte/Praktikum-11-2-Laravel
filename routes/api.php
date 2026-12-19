<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MateriController;
use App\Http\Controllers\Api\NilaiSiswaController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PUBLIK — tanpa token
// ============================================================
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login',    [AuthController::class, 'login']);

// Materi: lihat boleh tanpa login
Route::get('/materies',          [MateriController::class, 'index']);
Route::get('/materies/{id}',     [MateriController::class, 'show']);
Route::get('/materies/{id}/cover', [MateriController::class, 'cover']);

// ============================================================
// PROTEKSI — wajib membawa token Sanctum
// ============================================================
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/auth/me',       [AuthController::class, 'me']);
    Route::post('/auth/logout',  [AuthController::class, 'logout']);

    // Materi: tambah, ubah, hapus
    Route::post('/materies',         [MateriController::class, 'store']);
    Route::patch('/materies/{id}',   [MateriController::class, 'update']);
    Route::delete('/materies/{id}',  [MateriController::class, 'destroy']);

    // Nilai siswa: semua endpoint wajib login
    Route::get('/nilai',          [NilaiSiswaController::class, 'index']);
    Route::post('/nilai',         [NilaiSiswaController::class, 'store']);
    Route::get('/nilai/{id}',     [NilaiSiswaController::class, 'show']);
    Route::patch('/nilai/{id}',   [NilaiSiswaController::class, 'update']);
    Route::delete('/nilai/{id}',  [NilaiSiswaController::class, 'destroy']);
});
