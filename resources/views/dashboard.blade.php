@extends('layout')

@section('title', 'Tableau de bord - ENEAM')
@section('heading', 'Tableau de bord')
@section('subheading', 'Plateforme de gestion académique et des procès-verbaux')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== BANDEAU D'ACCUEIL ===== --}}
    <div class="card-box" style="background: linear-gradient(135deg, var(--pri), #132742); color: #fff; border: none; padding: 26px 30px;">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 22px; flex-wrap: wrap;">
            <div style="max-width: 640px;">
                <span style="background: rgba(255,255,255,0.15); font-size: 12px; font-weight: 600; padding: 5px 13px; border-radius: 20px; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $anneeActive ? '#4ade80' : '#f87171' }};"></span>
                    Année académique active : {{ $anneeActive?->libelle ?? 'aucune' }}
                </span>

                <h2 style="font: 700 24px 'EB Garamond', serif; margin: 0 0 6px; color: #fff;">
                    Bonjour {{ Auth::user()->name }}
                </h2>

                <p style="font-size: 13.5px; color: #cbd5e1; line-height: 1.6; margin: 0;">
                    @if($canBulk)
                        Glissez-déposez vos procès-verbaux dans la zone ci-dessous pour en importer plusieurs d'un seul coup.
                    @else
                        Consultez, recherchez et importez les procès-verbaux de délibération.
                    @endif
                </p>
            </div>

            @if($canBulk)
                <a href="#pv-bulk" class="btn-pri" style="background: #fff; color: var(--pri); box-shadow: 0 4px 14px rgba(0,0,0,.22);">
                    <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
                    <span>Déposer des PV</span>
                </a>
            @else
                <a href="{{ route('pvs.index') }}" class="btn-pri" style="background: #fff; color: var(--pri); box-shadow: none;">
                    <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                    <span>Voir les PV</span>
                </a>
            @endif
        </div>
    </div>

    {{-- ===== IMPORT EN MASSE (élément principal de la page) ===== --}}
    @include('pvs.bulk-import')

    {{-- ===== STATISTIQUES ===== --}}
    <div class="stats-grid" style="margin-bottom: 0;">
        <div class="stat-card">
            <div>
                <p class="stat-label">PV enregistrés</p>
                <p class="stat-value">{{ $stats['pvs'] }}</p>
                <p class="stat-hint">Documents consultables</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">PV de l'année</p>
                <p class="stat-value">{{ $stats['pvs_annee'] }}</p>
                <p class="stat-hint">{{ $anneeActive?->libelle ?? 'Année non définie' }}</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#calendar"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Comptes</p>
                <p class="stat-value">{{ $stats['comptes'] }}</p>
                <p class="stat-hint">Utilisateurs actifs</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>

        @if($isAdmin)
            <div class="stat-card">
                <div>
                    <p class="stat-label">Journal</p>
                    <p class="stat-value">{{ $stats['journal'] }}</p>
                    <p class="stat-hint">Actions enregistrées</p>
                </div>
                <div class="stat-icon stat-icon-slate">
                    <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
                </div>
            </div>
        @endif
    </div>

    {{-- ===== DERNIERS PV + ACTIVITÉ RÉCENTE ===== --}}
    <div class="dash-split{{ $isAdmin ? ' is-split' : '' }}">

        <div class="card-box">
            <div class="card-box-header">
                <div>
                    <h2 class="card-box-title">Derniers PV ajoutés</h2>
                    <p class="card-box-subtitle">Les cinq imports les plus récents</p>
                </div>
                <a href="{{ route('pvs.index') }}" class="btn-sec" style="font-size: 13px; padding: 8px 14px;">
                    <span>Tout voir</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Classe</th>
                            <th>Année</th>
                            <th>Ajouté le</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($derniersPvs as $pv)
                            <tr class="clickable-row" data-href="{{ route('pvs.show', $pv) }}" style="cursor: pointer;">
                                <td>
                                    <span style="font-family: monospace; font-size: 13px; color: var(--pri2); font-weight: 600;">{{ $pv->reference }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $pv->classe?->nom ?? '—' }}</div>
                                    <small style="color: var(--mut); font-size: 12px;">{{ $pv->filiere?->nom ?? '—' }}</small>
                                </td>
                                <td><span style="font-size: 13px;">{{ $pv->anneeAcademique?->libelle ?? '—' }}</span></td>
                                <td><span style="font-size: 13px; color: var(--mut);">{{ $pv->created_at?->format('d/m/Y') ?? '—' }}</span></td>
                                <td style="text-align: right;">
                                    <a href="{{ route('pvs.show', $pv) }}" class="btn-action" title="Consulter le PV">
                                        <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                                        <h4>Aucun PV enregistré</h4>
                                        <p style="font-size: 13px; margin-top: 4px;">Le premier document importé apparaîtra ici.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($isAdmin)
            <div class="card-box">
                <div class="card-box-header">
                    <div>
                        <h2 class="card-box-title">Activité récente</h2>
                        <p class="card-box-subtitle">Dernières actions</p>
                    </div>
                    <a href="{{ route('admin.journal.index') }}" class="btn-sec" style="font-size: 13px; padding: 8px 14px;">
                        <span>Journal</span>
                    </a>
                </div>

                <div style="padding: 4px 0;">
                    @forelse($activite as $entree)
                        @php $meta = \App\Models\JournalAcces::actionMeta($entree->action); @endphp
                        <div style="display: flex; gap: 10px; align-items: flex-start; padding: 10px 20px; border-bottom: 1px solid #f1f5f9;">
                            <span class="badge-status" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border: 1px solid {{ $meta['border'] }}; flex: none;">
                                {{ $meta['label'] }}
                            </span>
                            <div style="min-width: 0;">
                                <p style="font-size: 13px; margin: 0; line-height: 1.4;">{{ \Illuminate\Support\Str::limit($entree->details, 60) }}</p>
                                <small style="font-size: 11.5px; color: var(--mut);">
                                    {{ $entree->user?->name ?? 'Système' }} · {{ $entree->date?->format('d/m à H:i') }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="padding: 32px 20px;">
                            <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
                            <p style="font-size: 13px; margin-top: 4px;">Aucune activité enregistrée.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</div>
@endsection

@push('styles')
<style>
.dash-split{display:grid;grid-template-columns:1fr;gap:20px}
.dash-split.is-split{grid-template-columns:minmax(0,2fr) minmax(0,1fr)}
@media(max-width:1100px){.dash-split.is-split{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.clickable-row').forEach(function (row) {
        row.addEventListener('click', function (event) {
            if (event.target.closest('a, button, form')) return;
            if (this.dataset.href) window.location.href = this.dataset.href;
        });
    });
});
</script>
@endpush
