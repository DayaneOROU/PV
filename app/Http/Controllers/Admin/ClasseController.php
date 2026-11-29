<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::with(['filiere.departement', 'niveau'])->withCount('pvs')->get();
        $filieres = Filiere::with('departement')->orderBy('nom')->get();
        $niveaux = Niveau::orderBy('ordre')->get();

        $stats = [
            'total' => $classes->count(),
            'filieres' => $classes->pluck('filiere_id')->unique()->count(),
            'niveaux' => $classes->pluck('niveau_id')->unique()->count(),
            'derniere' => $classes->sortByDesc('created_at')->first(),
        ];

        return view('admin.classes.index', compact('classes', 'filieres', 'niveaux', 'stats'));
    }

    public function create()
    {
        $filieres = Filiere::with('departement')->orderBy('nom')->get();
        $niveaux = Niveau::orderBy('ordre')->get();

        return view('admin.classes.create', compact('filieres', 'niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        Classe::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Classe créée avec succès.');
    }

    public function edit(Classe $classe)
    {
        $filieres = Filiere::with('departement')->orderBy('nom')->get();
        $niveaux = Niveau::orderBy('ordre')->get();

        return view('admin.classes.edit', compact('classe', 'filieres', 'niveaux'));
    }

    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        $classe->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Classe modifiée avec succès.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Classe supprimée avec succès.');
    }
}
