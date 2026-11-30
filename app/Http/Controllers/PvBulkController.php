<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Pv;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Import en masse : un appel = un fichier, réponse JSON par fichier.
 * La logique est volontairement identique à PvController@store.
 */
class PvBulkController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role && ($user->role->code === 'admin' || str_contains(strtolower($user->role->code), 'chef')),
            403,
            "Accès refusé. L'import en masse est réservé aux chefs de département et aux administrateurs."
        );

        $validated = $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_academique_id' => 'required|exists:annees_academiques,id',
            'date_deliberation' => 'nullable|date',
            'fichier_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        if (str_contains(strtolower($user->role->code), 'chef') && $user->departement_id) {
            $filiereCheck = Filiere::find($validated['filiere_id']);
            if ($filiereCheck && $filiereCheck->departement_id != $user->departement_id) {
                abort(403, 'Accès refusé. Vous ne pouvez importer un PV que pour votre propre département.');
            }
        }

        if ($request->hasFile('fichier_pdf')) {
            $file = $request->file('fichier_pdf');
            $filename = date('YmdHis') . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $validated['fichier_path'] = $file->storeAs('pvs', $filename, 'public');
        }

        $classe = Classe::find($validated['classe_id']);
        $annee = AnneeAcademique::find($validated['annee_academique_id']);

        $validated['reference'] = 'PV-' . $classe->nom . '-' . $annee->libelle . '-' . strtoupper(Str::random(3));
        $validated['uploaded_by'] = Auth::id();

        $pv = Pv::create($validated);

        return response()->json([
            'ok' => true,
            'id' => $pv->id,
            'reference' => $pv->reference,
            'url' => route('pvs.show', $pv),
        ], 201);
    }
}
