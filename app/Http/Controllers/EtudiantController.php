<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\PvOcrMatricule;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index(Request $request)
    {
        $query = Etudiant::with('filiere');

        if ($request->filled('q')) {
            $recherche = trim((string) $request->input('q'));

            $query->where(function ($q) use ($recherche) {
                $q->where('matricule', 'like', "%{$recherche}%")
                    ->orWhere('nom', 'like', "%{$recherche}%")
                    ->orWhere('prenoms', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->input('filiere_id'));
        }

        $etudiants = $query->orderBy('nom')
            ->orderBy('prenoms')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Etudiant::count(),
            'filieres' => Etudiant::whereNotNull('filiere_id')->distinct()->count('filiere_id'),
            'reconnus' => PvOcrMatricule::whereNotNull('etudiant_id')->distinct()->count('etudiant_id'),
        ];

        $filieres = Filiere::orderBy('nom')->get();

        return view('etudiant.index', compact('etudiants', 'stats', 'filieres'));
    }

    public function show(Etudiant $etudiant)
    {
        $etudiant->load('filiere');

        $matricules = $etudiant->matricules()
            ->with(['pvOcr.pv.filiere', 'pvOcr.pv.classe', 'pvOcr.pv.anneeAcademique'])
            ->latest()
            ->get();

        return view('etudiant.show', compact('etudiant', 'matricules'));
    }
}
