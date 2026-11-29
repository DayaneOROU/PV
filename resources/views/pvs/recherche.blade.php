@extends('layout')

@section('title', 'Recherche PV - ENEAM')
@section('heading', 'Recherche de Procès-Verbaux')
@section('subheading', 'Exploration ciblée, filtrage et investigation académique')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ===== BARRE DES MODES DE RECHERCHE (BOUTONS EN HAUT) ===== --}}
    <div class="card-box" style="padding: 12px 16px; background: #fafbfc;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                
                {{-- Bouton 1 : Explorateur & Tri des PV --}}
                <a href="{{ route('pvs.index') }}" class="btn-sec" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; padding: 10px 18px; border-radius: 10px;">
                    <svg class="i" style="width: 18px; height: 18px; color: var(--pri);" aria-hidden="true"><use href="#layers"/></svg>
                    <span>Explorateur & Tri des PV</span>
                </a>

                {{-- Bouton 2 : Recherche par Étudiant (Actif) --}}
                <a href="{{ route('pvs.recherche') }}" class="btn-pri" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; padding: 10px 18px; border-radius: 10px; box-shadow: 0 4px 12px rgba(30,58,95,.25);">
                    <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#user"/></svg>
                    <span>Recherche par Étudiant</span>
                    <span class="badge-pill" style="font-size: 10px; padding: 2px 8px; background: #eff6ff; color: #1e3a5f; margin-left: 4px; font-weight: 700;">
                        À venir
                    </span>
                </a>

            </div>

            <a href="{{ route('pvs.index') }}" class="btn-sec" style="font-size: 13px;">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                <span>Retour à la liste des PV</span>
            </a>
        </div>
    </div>

    {{-- ===== SECTION : RECHERCHE PAR ÉTUDIANT (ÉTAT "À VENIR") ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" style="width: 20px; height: 20px;" aria-hidden="true"><use href="#cap"/></svg>
                </div>
                <div>
                    <h2 class="card-box-title">Recherche par Étudiant & Matricule</h2>
                    <p class="card-box-subtitle">Consultation individuelle du parcours d'un étudiant dans les procès-verbaux</p>
                </div>
            </div>
            <span class="badge-status" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-weight: 700;">
                ⏳ Module à venir
            </span>
        </div>

        <div class="card-box-body" style="padding: 48px 24px; text-align: center;">
            <div style="width: 64px; height: 64px; border-radius: 16px; background: #eff6ff; color: var(--pri2); display: grid; place-items: center; margin: 0 auto 20px auto; border: 1px solid #bfdbfe;">
                <svg class="i" style="width: 34px; height: 34px; stroke-width: 1.6;" aria-hidden="true"><use href="#clock"/></svg>
            </div>

            <span class="badge-pill" style="background: #e0f2fe; color: #0369a1; border-color: #bae6fd; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 12px;">
                Fonctionnalité en cours de développement
            </span>

            <h3 style="font: 700 24px 'EB Garamond', serif; color: var(--pri); margin: 12px 0 8px 0;">
                Module "Recherche par Étudiant" bientôt disponible
            </h3>

            <p style="color: var(--mut); max-width: 540px; margin: 0 auto 24px auto; font-size: 14px; line-height: 1.6;">
                Cette fonctionnalité permettra d'interroger directement l'historique complet d'un étudiant par son numéro de matricule afin d'identifier instantanément l'ensemble de ses délibérations d'examens.
            </p>

            <div style="display: inline-flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('pvs.index') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
                    <span>Consulter l'Explorateur de PV</span>
                </a>
                <a href="{{ route('dashboard') }}" class="btn-sec">
                    <svg class="i" aria-hidden="true"><use href="#grid"/></svg>
                    <span>Tableau de bord</span>
                </a>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         CODE EXISTANT PRÉSERVÉ (COMMENTÉ CONFORMÉMENT À LA DEMANDE)
         ========================================================================= --}}
    {{--
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Recherche instantanée</h2>
                <p class="card-box-subtitle">Saisissez le matricule complet ou partiel de l'étudiant</p>
            </div>
            <a href="{{ route('pvs.index') }}" class="btn-sec">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                <span>Tous les PV</span>
            </a>
        </div>

        <div class="card-box-body">
            <form action="{{ route('pvs.recherche') }}" method="GET">
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 260px; position: relative;">
                        <input type="text" name="matricule" value="{{ $matricule }}" placeholder="Ex: 14439424 ou 2024..." class="form-control-custom" style="padding-left: 42px; font-family: monospace; font-size: 15px;" required autofocus>
                        <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--mut); pointer-events: none;">
                            <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#search"/></svg>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-pri" style="padding: 10px 24px;">
                        <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                        <span>Rechercher</span>
                    </button>

                    @if($matricule)
                        <a href="{{ route('pvs.recherche') }}" class="btn-sec">Réinitialiser</a>
                    @endif
                </div>
            </form>
            <p style="font-size: 12px; color: var(--mut); margin-top: 10px;">
                💡 La recherche s'effectue sur les matricules transcrits automatiquement par OCR dans les PV officiels.
            </p>
        </div>
    </div>

    @if($matricule)
        <div class="card-box">
            <div class="toolbar">
                <span class="toolbar-count">
                    Résultats pour le matricule : <strong style="color: var(--pri2); font-family: monospace;">"{{ $matricule }}"</strong>
                    ({{ $pvs->count() }} PV trouvé{{ $pvs->count() > 1 ? 's' : '' }})
                </span>
            </div>

            @if($pvs->isEmpty())
                <div class="empty-state">
                    <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                    <h4>Aucun procès-verbal associé</h4>
                    <p style="font-size: 13px; margin-top: 4px;">
                        Aucune correspondance trouvée pour le matricule <strong>"{{ $matricule }}"</strong>.<br>
                        Vérifiez que le PV concerné a bien été importé et que sa transcription OCR a été exécutée.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th style="width: 60px; text-align: center;">Doc</th>
                                <th>Référence PV</th>
                                <th>Filière & Département</th>
                                <th>Niveau / Classe</th>
                                <th>Année Académique</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pvs as $pv)
                            <tr class="clickable-row" data-href="{{ route('pvs.show', $pv) }}" style="cursor: pointer;">
                                <td style="text-align: center;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #fee2e2; color: #dc2626; display: inline-grid; place-items: center;">
                                        <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#file"/></svg>
                                    </div>
                                </td>

                                <td style="font-weight: 600;">
                                    <span style="font-family: monospace; font-size: 13px; color: var(--pri2);">
                                        {{ $pv->reference }}
                                    </span>
                                </td>

                                <td>
                                    <div style="font-weight: 500; color: var(--fg);">
                                        {{ $pv->filiere?->nom ?? '—' }}
                                    </div>
                                    <small style="color: var(--mut); font-size: 12px;">
                                        {{ $pv->filiere?->departement?->nom ?? '—' }}
                                    </small>
                                </td>

                                <td>
                                    <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                        <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                                            {{ $pv->niveau?->code ?? '—' }}
                                        </span>
                                        @if($pv->classe)
                                            <span class="badge-pill" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">
                                                {{ $pv->classe->nom }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span style="font-size: 13px; font-weight: 500;">
                                        {{ $pv->anneeAcademique?->libelle ?? '—' }}
                                    </span>
                                </td>

                                <td style="text-align: right;" onclick="event.stopPropagation();">
                                    <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                        <a href="{{ route('pvs.show', $pv) }}" class="btn-action" title="Consulter le PV">
                                            <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                                        </a>
                                        <a href="{{ Storage::url($pv->fichier_path) }}" target="_blank" class="btn-action" title="Voir le PDF">
                                            <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <div class="card-box">
            <div class="empty-state">
                <svg class="i" style="color: var(--pri);" aria-hidden="true"><use href="#user"/></svg>
                <h4>Prêt pour la recherche</h4>
                <p style="font-size: 13px; margin-top: 4px;">
                    Indiquez un matricule d'étudiant ci-dessus pour rechercher instantanément tous ses procès-verbaux de délibération.
                </p>
            </div>
        </div>
    @endif
    --}}

</div>
@endsection
