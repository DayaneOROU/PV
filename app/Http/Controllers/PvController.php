<?php

namespace App\Http\Controllers;

use App\Models\Pv;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Niveau;
use \App\Models\Departement;
use \App\Models\Classe;
use App\Models\Semestre;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $annees = AnneeAcademique::trieesParProximite();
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
        $annees = AnneeAcademique::trieesParProximite();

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
        $recherche = trim((string) $request->input('q', $request->input('matricule', '')));

        $etudiants = collect();
        $pvs = collect();

        if ($recherche !== '') {
            $motif = '%' . $recherche . '%';

            // Étudiants dont le matricule, le nom ou les prénoms correspondent.
            $etudiants = Etudiant::with('filiere')
                ->where(function ($query) use ($motif) {
                    $query->where('matricule', 'like', $motif)
                        ->orWhere('nom', 'like', $motif)
                        ->orWhere('prenoms', 'like', $motif);
                })
                ->orderBy('nom')
                ->orderBy('prenoms')
                ->limit(50)
                ->get();

            // PV dont la transcription contient ce matricule.
            $pvs = Pv::whereHas('ocr.matricules', function ($query) use ($motif) {
                $query->where('matricule', 'like', $motif);
            })
                ->with(['filiere', 'niveau', 'classe', 'anneeAcademique'])
                ->orderByDesc('date_deliberation')
                ->get();
        }

        return view('pvs.recherche', compact('recherche', 'etudiants', 'pvs'));
    }



    public function lancerOcr(Pv $pv)
    {
        // Statut visible immédiatement, avant même que le worker ne prenne le job.
        $pv->ocr()->updateOrCreate(
            ['pv_id' => $pv->id],
            ['statut' => 'en_attente']
        );

        ProcessOcrJob::dispatch($pv);

        return redirect()->back()->with('success', 'La transcription a été lancée en arrière-plan');
    }


    public function destroy(Pv $pv)
    {
        // Suppression douce : le fichier PDF est conservé pour permettre la restauration
        // depuis la corbeille ; il n'est effacé du disque qu'à la suppression définitive.
        $pv->delete();

        return redirect()->route('pvs.index')->with('success', 'Le PV a été déplacé dans la corbeille.');
    }
}