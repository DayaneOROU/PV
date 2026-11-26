<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartementController;
use App\Http\Controllers\Admin\FiliereController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\Admin\AnneeAcademiqueController;
use App\Http\Controllers\Admin\JournalAccesController;
use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;

Route::get('/', function () {
    // $anneeActive = AnneeAcademique::active();
    $stats = [
        'departements' => Departement::count(),
        'filieres' => Filiere::count(),
        'niveaux' => Niveau::count(),
        'annees' => AnneeAcademique::count(),
    ];
    return view('dashboard', ['anneeActive' => null, 'stats' => $stats]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Routes de profil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ROUTES ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        // Gestion des utilisateurs
        Route::resource('users', UserController::class);
        
        // Gestion des référentiels
        Route::resource('departements', DepartementController::class);
        Route::resource('filieres', FiliereController::class);
        Route::resource('niveaux', NiveauController::class);
        Route::resource('annees', AnneeAcademiqueController::class);
        
        // Journal d'accès
        Route::get('journal', [JournalAccesController::class, 'index'])->name('journal.index');
    });
});

require __DIR__.'/auth.php';