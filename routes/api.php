<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// ── Auth JWT (publique) ───────────────────────────────────────
Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('/register', [AuthController::class, 'apiRegister'])->name('register');
    Route::post('/login',    [AuthController::class, 'apiLogin'])->name('login');
});

// ── Routes protégées JWT ──────────────────────────────────────
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('/logout',  [AuthController::class, 'apiLogout'])->name('api.logout');
    Route::post('/refresh', [AuthController::class, 'apiRefresh'])->name('api.refresh');
    Route::get('/me',       [AuthController::class, 'apiMe'])->name('api.me');
});

// ── Routes API par rôle ───────────────────────────────────────
Route::middleware(['auth:api', 'role:etudiant'])->prefix('etudiant')->group(function () {
    // Routes API étudiant ici
});

Route::middleware(['auth:api', 'role:enseignant'])->prefix('enseignant')->group(function () {
    // Routes API enseignant ici
});

Route::middleware(['auth:api', 'role:administrateur'])->prefix('admin')->group(function () {
    // Routes API admin ici
});
