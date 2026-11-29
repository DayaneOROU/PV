<?php

namespace App\Http\Controllers;

use App\Models\Pv;
use App\Models\Filiere;
use App\Models\Niveau;
use \App\Models\Departement;
use \App\Models\Classe;
use App\Models\Semestre;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Jobs\ProcessOcrJob; 

class PvController extends Controller
{
    // 1. Afficher la liste des PV
    public function index()
    {
        $user = Auth::user();
        
        // On prépare la requête de base
        $query = Pv::with(['filiere', 'niveau', 'anneeAcademique', 'uploader']);

        // Si ce n'est pas un admin, on filtre par le département de l'utilisateur
        if ($user->role->code !== 'admin' && $user->departement_id) {
            $query->whereHas('filiere', function ($q) use ($user) {
                $q->where('departement_id', $user->departement_id);
            });
        }

        $pvs = $query->latest()->paginate(10);
                
        return view('pvs.index', compact('pvs'));
    }


    // 2. Afficher le formulaire de création
    public function create()
    {
        // On charge les départements avec leurs filières et les classes de ces filières
        $departements = Departement::with('filieres.classes')->get();
        $niveaux = Niveau::orderBy('ordre')->get();
        $annees = AnneeAcademique::orderBy('libelle', 'desc')->get();

        return view('pvs.create', compact('departements', 'niveaux', 'annees'));
    }  
    
    // 3. Enregistrer le nouveau PV
    public function store(Request $request)
    {
        // On retire 'type_pv' de la validation
        $validated = $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_academique_id' => 'required|exists:annees_academiques,id',
            'date_deliberation' => 'nullable|date',
            'fichier_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('fichier_pdf')) {
            $file = $request->file('fichier_pdf');
            $filename = date('YmdHis') . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $validated['fichier_path'] = $file->storeAs('pvs', $filename, 'public');
        }

        $validated['reference'] = 'PV-' . strtoupper(Str::random(8));
        $validated['uploaded_by'] = Auth::id();
        $validated['statut'] = 'brouillon';
        Pv::create($validated);

        return redirect()->route('pvs.index')->with('success', 'Le PV a été importé avec succès.');
    }

    // 4. Afficher un PV spécifique
    public function show(Pv $pv)
    {
        return view('pvs.show', compact('pv'));
    }

    public function recherche(Request $request)
    {
        $matricule = $request->input('matricule');
        $pvs = collect(); // Collection vide par défaut

        if ($matricule) {
            // On cherche les PV qui contiennent ce matricule dans leur OCR
            $pvs = Pv::whereHas('ocr.matricules', function ($query) use ($matricule) {
                $query->where('matricule', 'like', '%' . $matricule . '%');
            })->with(['filiere', 'niveau', 'anneeAcademique'])->get();
            
            // Note : pour l'instant, la table pv_ocr_matricules est vide, 
            // donc la recherche ne renverra rien. C'est normal.
        }

        return view('pvs.recherche', compact('matricule', 'pvs'));
    }



    public function lancerOcr(Pv $pv)
    {
        // On dispatch le Job en arrière-plan
        ProcessOcrJob::dispatch($pv);

        return redirect()->back()->with('success', 'La transcription OCR a été lancée en arrière-plan !');
    }


    public function destroy(Pv $pv)
    {
        // On supprime le fichier physique du serveur
        if (Storage::disk('public')->exists($pv->fichier_path)) {
            Storage::disk('public')->delete($pv->fichier_path);
        }

        // On supprime l'enregistrement en base de données (Soft Delete grâce au trait)
        $pv->delete();

        return redirect()->route('pvs.index')->with('success', 'Le PV a été supprimé avec succès.');
    }
}