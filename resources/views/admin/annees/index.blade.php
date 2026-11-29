@extends('layout')

@section('title', 'Années Académiques - ENEAM')
@section('heading', 'Années Académiques')
@section('subheading', 'Gestion et activation des années universitaires')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    @if(session('success'))
        <div class="alert-custom alert-success">
            <svg class="i" style="color: #10b981;" aria-hidden="true"><use href="#check-circle"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ===== STAT CARDS ===== --}}
    <div class="stats-grid">
        <div class="stat-card" @if($stats['active']) style="border-left: 3px solid #16a34a;" @endif>
            <div>
                <p class="stat-label">Année en cours</p>
                <p class="stat-value" style="font-size: 20px;">{{ $stats['active']->libelle ?? 'Non définie' }}</p>
                <p class="stat-hint">Session active pour les PV</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Total Années</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Sessions enregistrées</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#calendar"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Années archivées</p>
                <p class="stat-value">{{ $stats['inactives'] }}</p>
                <p class="stat-hint">Sessions inactives</p>
            </div>
            <div class="stat-icon stat-icon-slate">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Dernière créée</p>
                <p class="stat-value" style="font-size: 18px;">{{ $stats['derniere']->libelle ?? '—' }}</p>
                <p class="stat-hint">{{ $stats['derniere'] ? $stats['derniere']->created_at->diffForHumans() : '' }}</p>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">

        <div class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="text" placeholder="Rechercher une année…" oninput="filterAnnees(this.value)">
            </div>
            <select class="toolbar-filter" onchange="filterStatut(this.value)" style="min-width: 140px;">
                <option value="">Tous les statuts</option>
                <option value="active">Actives</option>
                <option value="inactive">Inactives</option>
            </select>
            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} résultat{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.annees.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouvelle Année</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableAnnees">
                <thead>
                    <tr>
                        <th>Libellé de l'année</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($annees as $annee)
                    <tr data-nom="{{ strtolower($annee->libelle) }}" data-statut="{{ $annee->est_active ? 'active' : 'inactive' }}">
                        <td style="font-weight: 600; color: #1e293b; font-size: 15px;">
                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg class="i" style="color: var(--pri);" aria-hidden="true"><use href="#calendar"/></svg>
                                <span>{{ $annee->libelle }}</span>
                            </div>
                        </td>
                        <td>
                            @if($annee->est_active)
                                <span class="badge-status badge-active">
                                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #16a34a;"></span>
                                    En cours
                                </span>
                            @else
                                <span class="badge-status badge-inactive">
                                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #94a3b8;"></span>
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.annees.edit', $annee) }}" class="btn-action" title="Modifier"><svg class="i" aria-hidden="true"><use href="#edit"/></svg></a>
                                <form action="{{ route('admin.annees.destroy', $annee) }}" method="POST" onsubmit="return confirm('Supprimer cette année ?')" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-del" title="Supprimer"><svg class="i" aria-hidden="true"><use href="#trash"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#calendar"/></svg>
                                <h4>Aucune année enregistrée</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Créez la première année académique pour démarrer.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function filterAnnees(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tableAnnees tbody tr[data-nom]').forEach(function(r) {
        r.style.display = r.dataset.nom.includes(q) ? '' : 'none';
    });
}
function filterStatut(s) {
    document.querySelectorAll('#tableAnnees tbody tr[data-nom]').forEach(function(r) {
        r.style.display = (!s || r.dataset.statut === s) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
