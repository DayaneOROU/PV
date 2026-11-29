@extends('layout')

@section('title', 'Départements - ENEAM')
@section('heading', 'Gestion des Départements')
@section('subheading', 'Administration des départements académiques')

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
        <div class="stat-card">
            <div>
                <p class="stat-label">Total Départements</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Pôles d'enseignement</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#building"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Avec filières</p>
                <p class="stat-value">{{ $stats['with_filieres'] }}</p>
                <p class="stat-hint">Départements actifs</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Total Filières</p>
                <p class="stat-value">{{ $stats['total_filieres'] }}</p>
                <p class="stat-hint">Toutes formations confondues</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Dernier ajouté</p>
                <p class="stat-value" style="font-size: 18px;">{{ $stats['dernier']->nom ?? '—' }}</p>
                <p class="stat-hint">{{ $stats['dernier'] ? $stats['dernier']->created_at->diffForHumans() : '' }}</p>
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
                <input type="text" placeholder="Rechercher un département…" oninput="filterDepts(this.value)">
            </div>
            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} résultat{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.departements.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouveau Département</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableDepts">
                <thead>
                    <tr>
                        <th>Nom du département</th>
                        <th>Code</th>
                        <th>Filières rattachées</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departements as $departement)
                    <tr data-nom="{{ strtolower($departement->nom) }}">
                        <td style="font-weight: 600; color: #1e293b;">
                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg class="i" style="color: var(--pri);" aria-hidden="true"><use href="#building"/></svg>
                                <span>{{ $departement->nom }}</span>
                            </div>
                        </td>
                        <td>
                            @if($departement->code)
                                <span class="badge-pill">{{ $departement->code }}</span>
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill" style="background: #f1f5f9; color: #334155; border-color: #cbd5e1;">
                                {{ $departement->filieres_count }} filière{{ $departement->filieres_count > 1 ? 's' : '' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.departements.edit', $departement) }}" class="btn-action" title="Modifier"><svg class="i" aria-hidden="true"><use href="#edit"/></svg></a>
                                <form action="{{ route('admin.departements.destroy', $departement) }}" method="POST" onsubmit="return confirm('Supprimer ce département ?')" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-del" title="Supprimer"><svg class="i" aria-hidden="true"><use href="#trash"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#building"/></svg>
                                <h4>Aucun département trouvé</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Créez un premier département pour organiser vos filières.</p>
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
function filterDepts(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tableDepts tbody tr[data-nom]').forEach(function(r) {
        r.style.display = r.dataset.nom.includes(q) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
