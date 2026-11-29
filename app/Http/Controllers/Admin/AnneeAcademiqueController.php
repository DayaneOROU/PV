<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class AnneeAcademiqueController extends Controller
{
    public function index() {
        $annees = AnneeAcademique::orderBy('libelle', 'desc')->get();
        $stats = [
            'total' => $annees->count(),
            'active' => $annees->firstWhere('est_active', true),
            'inactives' => $annees->where('est_active', false)->count(),
            'derniere' => $annees->sortByDesc('created_at')->first(),
        ];
        return view('admin.annees.index', compact('annees', 'stats'));
    }

    public function create() {
        return view('admin.annees.create');
    }

    public function store(Request $request) {
        $request->validate([
            'libelle' => 'required|string|max:20|unique:annees_academiques,libelle',
            'est_active' => 'nullable|boolean',
        ]);

        $estActive = $request->boolean('est_active');

        if ($estActive) {
            AnneeAcademique::where('est_active', true)->update(['est_active' => false]);
        }

        AnneeAcademique::create([
            'libelle' => $request->libelle,
            'est_active' => $estActive,
        ]);

        return redirect()->route('admin.annees.index')->with('success', 'Année créée.');
    }

    public function edit(AnneeAcademique $annee) {
        return view('admin.annees.edit', compact('annee'));
    }

    public function update(Request $request, AnneeAcademique $annee) {
        $request->validate([
            'libelle' => 'required|string|max:20|unique:annees_academiques,libelle,' . $annee->id,
            'est_active' => 'nullable|boolean',
        ]);

        $estActive = $request->boolean('est_active');

        if ($estActive) {
            AnneeAcademique::where('id', '!=', $annee->id)->update(['est_active' => false]);
        }

        $annee->update([
            'libelle' => $request->libelle,
            'est_active' => $estActive,
        ]);

        return redirect()->route('admin.annees.index')->with('success', 'Année modifiée.');
    }

    public function destroy(AnneeAcademique $annee) {
        $annee->delete();
        return redirect()->route('admin.annees.index')->with('success', 'Année supprimée.');
    }
}
