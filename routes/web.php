<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Redirection racine vers les factures (après login)
Route::get('/', fn () => redirect()->route('factures.index'));

// ── Vérification publique (accessible sans connexion) ─────────────────────────
Route::get('/verification/{ref}', [VerificationController::class, 'show'])->name('verification.show');
Route::get('/verification/{ref}/pdf',  [VerificationController::class, 'pdf'])->name('verification.pdf');

// ── Profil Breeze ────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Factures ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/factures',                [FactureController::class, 'index'])    ->name('factures.index');
    Route::get('/factures/create',         [FactureController::class, 'create'])   ->name('factures.create');
    Route::post('/factures',               [FactureController::class, 'store'])    ->name('factures.store');
    Route::get('/factures/{facture}',      [FactureController::class, 'show'])     ->name('factures.show');
    Route::get('/factures/{facture}/edit', [FactureController::class, 'edit'])     ->name('factures.edit');
    Route::put('/factures/{facture}',      [FactureController::class, 'update'])   ->name('factures.update');

    Route::post('/factures/{facture}/generer', [FactureController::class, 'generer'])    ->name('factures.generer');
    Route::post('/factures/{facture}/avoir',   [FactureController::class, 'creerAvoir']) ->name('factures.avoir');
    Route::post('/factures/{facture}/annuler', [FactureController::class, 'annuler'])    ->name('factures.annuler');
    Route::get('/factures/{facture}/pdf',      [FactureController::class, 'pdf'])        ->name('factures.pdf');

    // ── Clients ──────────────────────────────────────────────────────────────
    Route::get('/clients/lookup',  [ClientController::class, 'lookup'])  ->name('clients.lookup');
    Route::get('/clients/search',  [ClientController::class, 'search'])  ->name('clients.search');
    Route::post('/clients',        [ClientController::class, 'store'])   ->name('clients.store');
});

// Auth routes (login, register, etc.) fournis par Breeze
require __DIR__.'/auth.php';
