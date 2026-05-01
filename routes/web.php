<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Etudiant\MemoireController;

use App\Http\Controllers\SearchController;
use App\Http\Controllers\Enseignant\EnseignantController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ValidationController;

// ── Authentification ─────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')->name('logout');

// ── Espace Étudiant ──────────────────────────────────────────
Route::middleware(['auth', 'role:etudiant'])
    ->prefix('etudiant')
    ->name('etudiant.')
    ->group(function () {
        Route::get('/dashboard', fn() => view('etudiant.dashboard'))->name('dashboard');

        // Mémoires
        Route::get('/memoires',                [MemoireController::class, 'index'])->name('memoires.index');
        Route::get('/memoires/creer',          [MemoireController::class, 'create'])->name('memoires.create');
        Route::post('/memoires',               [MemoireController::class, 'store'])->name('memoires.store');
        Route::get('/memoires/{memoire}',      [MemoireController::class, 'show'])->name('memoires.show');
        Route::post('/memoires/{memoire}/version', [MemoireController::class, 'update'])->name('memoires.update');
        Route::get('/memoires/{memoire}/telecharger', [MemoireController::class, 'telecharger'])->name('memoires.telecharger');
    });

// ── Routes publiques (recherche) ──────────────────────────────
Route::get('/', fn() => redirect()->route('search.index'));
Route::get('/recherche',              [SearchController::class, 'index'])->name('search.index');
Route::get('/memoires/{memoire}',     [SearchController::class, 'show'])->name('search.show');
Route::get('/memoires/{memoire}/telecharger', [SearchController::class, 'telecharger'])
     ->middleware('auth')->name('search.telecharger');
Route::get('/memoires/{memoire}/exporter/{format}', [SearchController::class, 'exporter'])
     ->middleware('auth')->name('search.exporter');

// ── Espace Enseignant ─────────────────────────────────────────
Route::middleware(['auth', 'role:enseignant'])
    ->prefix('enseignant')
    ->name('enseignant.')
    ->group(function () {
        Route::get('/dashboard',         [EnseignantController::class, 'dashboard'])->name('dashboard');
        Route::get('/mes-encadrements',  [EnseignantController::class, 'memoiresEncadres'])->name('encadres');
        Route::get('/mes-jurys',         [EnseignantController::class, 'memoiresJury'])->name('jury');
        Route::get('/memoires/{memoire}',[EnseignantController::class, 'show'])->name('memoires.show');
    });
    
// ── Espace Administrateur ────────────────────────────────────
Route::middleware(['auth', 'role:administrateur'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Validations
        Route::get('/validations',                    [ValidationController::class, 'index'])->name('validations.index');
        Route::get('/validations/{memoire}',          [ValidationController::class, 'show'])->name('validations.show');
        Route::post('/validations/{memoire}/decider', [ValidationController::class, 'decider'])->name('validations.decider');
        Route::get('/validations/historique',         [ValidationController::class, 'historique'])->name('validations.historique');
        Route::get('/validations/{memoire}/telecharger', [ValidationController::class, 'telecharger'])->name('validations.telecharger');

        // Filières
        Route::get('/filieres',              [AdminController::class, 'filieres'])->name('filieres');
        Route::get('/filieres/creer',        [AdminController::class, 'creerFiliere'])->name('filieres.create');
        Route::post('/filieres',             [AdminController::class, 'stockerFiliere'])->name('filieres.store');
        Route::get('/filieres/{filiere}',    [AdminController::class, 'modifierFiliere'])->name('filieres.edit');
        Route::put('/filieres/{filiere}',    [AdminController::class, 'mettreAJourFiliere'])->name('filieres.update');

        // Utilisateurs
        Route::get('/utilisateurs',                      [AdminController::class, 'utilisateurs'])->name('utilisateurs');
        Route::post('/utilisateurs/{user}/toggle',       [AdminController::class, 'toggleUtilisateur'])->name('utilisateurs.toggle');
    });
