@extends('layout')

@section('title', 'Recherche PV - ENEAM')
@section('heading', 'Recherche de Procès-Verbaux')
@section('subheading', 'Retrouvez un étudiant et tous les PV où il apparaît')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ===== BARRE DES MODES DE RECHERCHE ===== --}}
    <div class="card-box" style="padding: 12px 16px; background: #fafbfc;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('pvs.index') }}" class="btn-sec" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; padding: 10px 18px; border-radius: 10px;">
                    <svg class="i" style="width: 18px; height: 18px; color: var(--pri);" aria-hidden="true"><use href="#layers"/></svg>
                    <span>Explorateur & Tri des PV</span>
                </a>

                <a href="{{ route('pvs.recherche') }}" class="btn-pri" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; padding: 10px 18px; border-radius: 10px; box-shadow: 0 4px 12px rgba(30,58,95,.25);">
                    <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#user"/></svg>
                    <span>Recherche par Étudiant</span>
                </a>
            </div>

            <a href="{{ route('pvs.index') }}" class="btn-sec" style="font-size: 13px;">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                <span>Retour à la liste des PV</span>
            </a>
        </div>
    </div>

    {{-- ===== FORMULAIRE ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" style="width: 20px; height: 20px;" aria-hidden="true"><use href="#search"/></svg>
                </div>
                <div>
                    <h2 class="card-box-title">Recherche par étudiant</h2>
                    <p class="card-box-subtitle">Matricule, nom ou prénoms</p>
                </div>
            </div>
        </div>

        <div class="card-box-body">
            <form action="{{ route('pvs.recherche') }}" method="GET">
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 240px; position: relative;">
                        <input type="text" name="q" value="{{ $recherche }}" placeholder="Ex : 14439424, AGOSSOU, Ornella…" class="form-control-custom" style="padding-left: 42px; font-size: 15px;" autofocus>
                        <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--mut); pointer-events: none;">
                            <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#search"/></svg>
                        </div>
                    </div>

                    <button type="submit" class="btn-pri" style="padding: 10px 24px;">
                        <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                        <span>Rechercher</span>
                    </button>

                    @if($recherche !== '')
                        <a href="{{ route('pvs.recherche') }}" class="btn-sec">Réinitialiser</a>
                    @endif
                </div>
            </form>

            <p style="font-size: 12px; color: var(--mut); margin-top: 10px;">
                La recherche porte sur le répertoire des étudiants et sur les matricules transcrits automatiquement (OCR) dans les PV.
            </p>
        </div>
    </div>

    @if($recherche !== '')
        @php
            $total = $etudiants->count() + $pvs->count();
        @endphp

        {{-- ===== ÉTUDIANTS TROUVÉS ===== --}}
        @if($etudiants->isNotEmpty())
            <div class="card-box">
                <div class="card-box-header">
                    <div>
                        <h2 class="card-box-title">Étudiants</h2>
                        <p class="card-box-subtitle">{{ $etudiants->count() }} correspondance{{ $etudiants->count() > 1 ? 's' : '' }}{{ $etudiants->count() >= 50 ? ' (50 premiers affichés)' : '' }}</p>
                    </div>
                </div>

                <div class="card-box-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 10px;">
                        @foreach($etudiants as $etudiant)
                            <a href="{{ route('etudiant.show', $etudiant) }}"
                               style="display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid var(--bd); border-radius: 10px; background: #fff; text-decoration: none;">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center; font-weight: 700; flex: 0 0 38px;">
                                    {{ strtoupper(mb_substr($etudiant->nom, 0, 1) . mb_substr($etudiant->prenoms, 0, 1)) }}
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 600; color: var(--fg); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $etudiant->nomComplet() }}
                                    </div>
                                    <div style="font-family: monospace; font-size: 12px; color: var(--pri2);">
                                        {{ $etudiant->matricule }}
                                        <span style="font-family: inherit; color: var(--mut);">· {{ $etudiant->filiere?->nom ?? '—' }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- ===== PV TROUVÉS ===== --}}
        <div class="card-box">
            <div class="toolbar">
                <span class="toolbar-count">
                    PV contenant <strong style="color: var(--pri2); font-family: monospace;">"{{ $recherche }}"</strong>
                    ({{ $pvs->count() }} trouvé{{ $pvs->count() > 1 ? 's' : '' }})
                </span>
            </div>

            @if($pvs->isEmpty())
                <div class="empty-state">
                    <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                    <h4>Aucun procès-verbal associé</h4>
                    <p style="font-size: 13px; margin-top: 4px;">
                        @if($etudiants->isNotEmpty())
                            Cet étudiant n'apparaît encore dans aucun PV transcrit.
                        @else
                            Aucune correspondance pour <strong>"{{ $recherche }}"</strong>.<br>
                            Vérifiez que le PV concerné est importé et que sa transcription OCR a été exécutée.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th style="width: 60px; text-align: center;">Doc</th>
                                <th>Référence PV</th>
                                <th>Filière &amp; Département</th>
                                <th>Niveau / Classe</th>
                                <th>Année académique</th>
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
                                        <span style="font-family: monospace; font-size: 13px; color: var(--pri2);">{{ $pv->reference }}</span>
                                    </td>

                                    <td>
                                        <div style="font-weight: 500; color: var(--fg);">{{ $pv->filiere?->nom ?? '—' }}</div>
                                        <small style="color: var(--mut); font-size: 12px;">{{ $pv->filiere?->departement?->nom ?? '—' }}</small>
                                    </td>

                                    <td>
                                        <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                            <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">{{ $pv->niveau?->code ?? '—' }}</span>
                                            @if($pv->classe)
                                                <span class="badge-pill" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">{{ $pv->classe->nom }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td><span style="font-size: 13px; font-weight: 500;">{{ $pv->anneeAcademique?->libelle ?? '—' }}</span></td>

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
                    Saisissez un matricule (même partiel) ou un nom pour retrouver un étudiant et tous les PV où il figure.
                </p>
            </div>
        </div>
    @endif

</div>
@endsection
