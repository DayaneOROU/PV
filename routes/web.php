<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PvController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pvs', PvController::class)->except(['destroy']);
    Route::delete('/pvs/{pv}', [PvController::class, 'destroy'])->middleware(['auth', 'role:admin'])->name('pvs.destroy');

    Route::get('/recherche', [PvController::class, 'recherche'])->name('pvs.recherche');

    Route::post('/pvs/{pv}/ocr', [PvController::class, 'lancerOcr'])->name('pvs.ocr');
Route::get('/naila', function () {
    return view('naila');
});

});


require __DIR__.'/auth.php';
