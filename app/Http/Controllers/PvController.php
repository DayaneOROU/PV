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
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // 1. Requête de base
        $query = Pv::with(['filiere', 'niveau', 'anneeAcademique', 'classe', 'uploader']);

        // 2. Filtre de sécurité (Chef de département)
        if ($user->role->code !== 'admin' && $user->departement_id) {
            $query->whereHas('filiere', function ($q) use ($user) {
                $q->where('departement_id', $user->departement_id);
            });
        }

        // 3. Application des filtres de recherche
        if ($request->filled('annee_academique_id')) {
            $query->where('annee_academique_id', $request->annee_academique_id);
        }
        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->filiere_id);
        }
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        // 4. On récupère les résultats avec la pagination
        $pvs = $query->latest()->paginate(10)->withQueryString();

        // 5. Données pour les listes déroulantes
        $annees = AnneeAcademique::orderBy('libelle', 'desc')->get();
        $niveaux = Niveau::orderBy('ordre')->get();
        
        // On charge TOUS les départements avec leurs filières et classes
        // (le JavaScript fera le tri pour l'affichage)
        $departements = Departement::with('filieres.classes')->get();

        return view('pvs.index', compact('pvs', 'annees', 'niveaux', 'departements'));
    }


    // 2. Afficher le formulaire de création
    public function create()
    {
        $user = Auth::user();
        $isChefDepartement = ($user && $user->role && str_contains(strtolower($user->role->code), 'chef') && $user->departement_id);
        $userDepartementId = $isChefDepartement ? $user->departement_id : null;

        // On charge les départements avec leurs filières et les classes de ces filières
        $departements = Departement::with('filieres.classes')->get();
        $niveaux = Niveau::orderBy('ordre')->get();
        $annees = AnneeAcademique::orderBy('libelle', 'desc')->get();

        return view('pvs.create', compact('departements', 'niveaux', 'annees', 'userDepartementId', 'isChefDepartement'));
    }  
    
    // 3. Enregistrer le nouveau PV
public function store(Request $request)
{
    // 1. D'ABORD : La validation des données
    $validated = $request->validate([
        'filiere_id' => 'required|exists:filieres,id',
        'niveau_id' => 'required|exists:niveaux,id',
        'classe_id' => 'required|exists:classes,id',
        'annee_academique_id' => 'required|exists:annees_academiques,id',
        'date_deliberation' => 'nullable|date',
        'fichier_pdf' => 'required|mimes:pdf|max:10240',
    ]);

    // Sécurité chef de département : vérifier que la filière appartient bien à son département
    $user = Auth::user();
    if ($user && $user->role && str_contains(strtolower($user->role->code), 'chef') && $user->departement_id) {
        $filiereCheck = Filiere::find($validated['filiere_id']);
        if ($filiereCheck && $filiereCheck->departement_id != $user->departement_id) {
            abort(403, 'Accès refusé. Vous ne pouvez importer un PV que pour votre propre département.');
        }
    }

    // 2. ENSUITE : Gestion de l'upload du fichier
    if ($request->hasFile('fichier_pdf')) {
        $file = $request->file('fichier_pdf');
        $filename = date('YmdHis') . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $validated['fichier_path'] = $file->storeAs('pvs', $filename, 'public');
    }

    // 3. ENFIN : Récupération des infos pour créer la référence
    $filiere = Filiere::find($validated['filiere_id']);
    $niveau = Niveau::find($validated['niveau_id']);
    $classe = Classe::find($validated['classe_id']);
    $annee = AnneeAcademique::find($validated['annee_academique_id']);
    
    // Construction de la référence (ex: PV-IG-L1-IG-L1-A-2025-2026-ABC)
    $ref = 'PV-'. $classe->nom . '-' . $annee->libelle;
    $validated['reference'] = $ref . '-' . strtoupper(Str::random(3));

    // 4. On complète avec les infos systèmes
    $validated['uploaded_by'] = Auth::id();
    // $validated['statut'] = 'brouillon'; // (Si tu as supprimé la colonne en base, retire cette ligne)

    // 5. Création dans la base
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