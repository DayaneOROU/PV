<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartementController;
use App\Http\Controllers\Admin\FiliereController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\Admin\AnneeAcademiqueController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\CorbeilleController;
use App\Http\Controllers\Admin\JournalAccesController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\PvBulkController;
use App\Http\Controllers\PvController;
use App\Models\AnneeAcademique;
use App\Models\JournalAcces;
use App\Models\Pv;
use App\Models\User;

// 1. Page d'accueil (Dashboard)
Route::get('/', function () {
    $user = auth()->user();
    $anneeActive = AnneeAcademique::active();

    $isAdmin = $user->role && $user->role->code === 'admin';
    $isChef = $user->role && str_contains(strtolower($user->role->code), 'chef') && (bool) $user->departement_id;

    // Même périmètre que la liste des PV (un chef ne voit que son département).
    $pvQuery = function () use ($user, $isAdmin) {
        $query = Pv::query();

        if (! $isAdmin && $user->departement_id) {
            $query->whereHas('filiere', fn ($filiere) => $filiere->where('departement_id', $user->departement_id));
        }

        return $query;
    };

    $stats = [
        'pvs' => $pvQuery()->count(),
        'pvs_annee' => $anneeActive ? $pvQuery()->where('annee_academique_id', $anneeActive->id)->count() : 0,
        'comptes' => User::count(),
        'journal' => $isAdmin ? JournalAcces::count() : null,
    ];

    $derniersPvs = $pvQuery()
        ->with(['filiere', 'classe', 'niveau', 'anneeAcademique'])
        ->latest()
        ->take(5)
        ->get();

    $activite = $isAdmin
        ? JournalAcces::with('user')->orderByDesc('date')->take(6)->get()
        : collect();

    $canBulk = $isAdmin || $isChef;

    return view('dashboard', compact('anneeActive', 'stats', 'derniersPvs', 'activite', 'isAdmin', 'canBulk'));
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
    Route::post('/pvs/bulk', [PvBulkController::class, 'store'])->name('pvs.bulk.store');

    // --- Recherche par matricule (si tu l'as gardée) ---
    Route::get('/recherche', [PvController::class, 'recherche'])->name('pvs.recherche');

    // --- Module Étudiant ---
    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiant.index');
    Route::get('/etudiants/{etudiant}', [EtudiantController::class, 'show'])->name('etudiant.show');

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

        // Corbeille (soft delete)
        Route::prefix('corbeille')->name('corbeille.')->group(function () {
            Route::get('/', [CorbeilleController::class, 'index'])->name('index');
            Route::patch('pvs/{id}/restaurer', [CorbeilleController::class, 'restorePv'])->name('pvs.restore');
            Route::delete('pvs/{id}', [CorbeilleController::class, 'purgePv'])->name('pvs.purge');
            Route::patch('utilisateurs/{id}/restaurer', [CorbeilleController::class, 'restoreUser'])->name('users.restore');
            Route::delete('utilisateurs/{id}', [CorbeilleController::class, 'purgeUser'])->name('users.purge');
        });
    });
    
});

// 3. Routes d'authentification (Login, Register, etc.)
require __DIR__.'/auth.php';