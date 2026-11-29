<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index() {
        $departements = Departement::withCount('filieres')->get();
        $stats = [
            'total' => $departements->count(),
            'with_filieres' => $departements->filter(fn($d) => $d->filieres_count > 0)->count(),
            'total_filieres' => Filiere::count(),
            'dernier' => $departements->sortByDesc('created_at')->first(),
        ];
        return view('admin.departements.index', compact('departements', 'stats'));
    }

    public function create() {
        return view('admin.departements.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:20|unique:departements,code',
        ]);
        Departement::create($request->all());
        return redirect()->route('admin.departements.index')->with('success', 'Département créé.');
    }

    public function edit(Departement $departement) {
        return view('admin.departements.edit', compact('departement'));
    }

    public function update(Request $request, Departement $departement) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:20|unique:departements,code,' . $departement->id,
        ]);
        $departement->update($request->all());
        return redirect()->route('admin.departements.index')->with('success', 'Département modifié.');
    }

    public function destroy(Departement $departement) {
        $departement->delete();
        return redirect()->route('admin.departements.index')->with('success', 'Département supprimé.');
    }
}
