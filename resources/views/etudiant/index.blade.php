@extends('layout')

@section('title', 'Étudiants - ENEAM')
@section('heading', 'Étudiants')
@section('subheading', 'Répertoire des étudiants enregistrés et reconnus dans les procès-verbaux')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== STATISTIQUES ===== --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <p class="stat-label">Étudiants</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Fiches enregistrées</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Filières couvertes</p>
                <p class="stat-value">{{ $stats['filieres'] }}</p>
                <p class="stat-hint">Rattachements renseignés</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Repérés par l'OCR</p>
                <p class="stat-value">{{ $stats['reconnus'] }}</p>
                <p class="stat-hint">Matricules retrouvés dans un PV</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== LISTE ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Répertoire</h2>
                <p class="card-box-subtitle">Recherche par matricule, nom ou prénoms</p>
            </div>
            <span class="badge-pill">{{ $etudiants->total() }} résultat{{ $etudiants->total() > 1 ? 's' : '' }}</span>
        </div>

        <form method="GET" action="{{ route('etudiant.index') }}" class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Matricule, nom ou prénoms…" aria-label="Rechercher un étudiant">
            </div>

            <select name="filiere_id" class="toolbar-filter" aria-label="Filtrer par filière">
                <option value="">Toutes les filières</option>
                @foreach($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected(request('filiere_id') == $filiere->id)>
                        {{ $filiere->code }} — {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>

            <div class="toolbar-right">
                @if(request()->anyFilled(['q', 'filiere_id']))
                    <a href="{{ route('etudiant.index') }}" class="btn-sec" style="font-size: 13px; padding: 8px 14px;">
                        <span>Réinitialiser</span>
                    </a>
                @endif
                <button type="submit" class="btn-pri" style="font-size: 13px; padding: 8px 16px;">
                    <svg class="i" style="width: 16px; height: 16px;" aria-hidden="true"><use href="#search"/></svg>
                    <span>Rechercher</span>
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom &amp; prénoms</th>
                        <th>Filière</th>
                        <th>Date de naissance</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                        <tr>
                            <td>
                                <span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--pri2);">
                                    {{ $etudiant->matricule }}
                                </span>
                            </td>

                            <td>
                                <div style="font-weight: 600; color: #1e293b;">{{ $etudiant->nom }}</div>
                                <small style="color: var(--mut); font-size: 12px;">{{ $etudiant->prenoms }}</small>
                            </td>

                            <td>
                                @if($etudiant->filiere)
                                    <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                                        {{ $etudiant->filiere->code }}
                                    </span>
                                @else
                                    <span class="badge-status badge-inactive">Non rattaché</span>
                                @endif
                            </td>

                            <td>
                                <span style="font-size: 13px; color: var(--mut);">
                                    {{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}
                                </span>
                            </td>

                            <td style="text-align: right;">
                                <a href="{{ route('etudiant.show', $etudiant) }}" class="btn-action" title="Voir la fiche de l'étudiant">
                                    <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg class="i" aria-hidden="true"><use href="#users"/></svg>
                                    <h4>Aucun étudiant trouvé</h4>
                                    <p style="font-size: 13px; margin-top: 4px;">
                                        @if(request()->anyFilled(['q', 'filiere_id']))
                                            Aucun étudiant ne correspond à ces critères.
                                        @else
                                            Importez le fichier <code>database/seeders/etudiants_a_importer.csv</code> pour alimenter le répertoire.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($etudiants->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd); background: #fafbfc;">
                {{ $etudiants->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
