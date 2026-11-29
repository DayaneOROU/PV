<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartementController;
use App\Http\Controllers\Admin\FiliereController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\Admin\AnneeAcademiqueController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\JournalAccesController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\PvController;
use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;

// 1. Page d'accueil (Dashboard)
Route::get('/', function () {
    $anneeActive = AnneeAcademique::active();
    $stats = [
        'departements' => Departement::count(),
        'filieres' => Filiere::count(),
        'niveaux' => Niveau::count(),
        'annees' => AnneeAcademique::count(),
    ];
    return view('dashboard', compact('anneeActive', 'stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 2. Toutes les autres routes protégées par l'authentification
Route::middleware('auth')->group(function () {
    
    // --- Profil ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Module PV ---
    Route::resource('pvs', PvController::class)->except(['destroy']);
    Route::delete('/pvs/{pv}', [PvController::class, 'destroy'])->middleware('role:admin')->name('pvs.destroy');
    Route::post('/pvs/{pv}/ocr', [PvController::class, 'lancerOcr'])->name('pvs.ocr');

    // --- Recherche par matricule (si tu l'as gardée) ---
    Route::get('/recherche', [PvController::class, 'recherche'])->name('pvs.recherche');

    // --- Module Étudiant ---
    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiant.index');

    // --- Routes Admin (Préfixées par /admin) ---
    // --- Routes Admin (Préfixées par /admin) ---
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('departements', DepartementController::class);
        Route::resource('filieres', FiliereController::class);
        Route::resource('niveaux', NiveauController::class);
        Route::resource('classes', ClasseController::class);
        Route::resource('annees', AnneeAcademiqueController::class);
        Route::get('journal', [JournalAccesController::class, 'index'])->name('journal.index');
    });
    
});

// 3. Routes d'authentification (Login, Register, etc.)
require __DIR__.'/auth.php';