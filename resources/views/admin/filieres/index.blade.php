@extends('layout')

@section('title', 'Filières - ENEAM')
@section('heading', 'Gestion des Filières')
@section('subheading', 'Administration des filières académiques de l\'ENEAM')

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
                <p class="stat-label">Total Filières</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Formations enregistrées</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Départements</p>
                <p class="stat-value">{{ $stats['departements'] }}</p>
                <p class="stat-hint">Pôles avec filières</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#building"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Filières codifiées</p>
                <p class="stat-value">{{ $stats['with_code'] }}</p>
                <p class="stat-hint">Avec un code attribué</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Dernière ajoutée</p>
                <p class="stat-value" style="font-size: 18px;">{{ $stats['derniere']->nom ?? '—' }}</p>
                <p class="stat-hint">{{ $stats['derniere'] ? $stats['derniere']->created_at->diffForHumans() : '' }}</p>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">

        {{-- Toolbar --}}
        <div class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="text" id="searchFilieres" placeholder="Rechercher une filière…" oninput="filterTable(this.value)">
            </div>
            <select class="toolbar-filter" id="filterDept" onchange="filterByDept(this.value)">
                <option value="">Tous les départements</option>
                @foreach($departements as $dept)
                    <option value="{{ $dept->nom }}">{{ $dept->nom }} ({{ $dept->filieres_count }})</option>
                @endforeach
            </select>
            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} résultat{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.filieres.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouvelle Filière</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableFilieres">
                <thead>
                    <tr>
                        <th>Nom de la filière</th>
                        <th>Code</th>
                        <th>Département</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filieres as $filiere)
                    <tr data-nom="{{ strtolower($filiere->nom) }}" data-dept="{{ $filiere->departement->nom ?? '' }}">
                        <td style="font-weight: 600; color: #1e293b;">{{ $filiere->nom }}</td>
                        <td>
                            @if($filiere->code)
                                <span class="badge-pill">{{ $filiere->code }}</span>
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: inline-flex; align-items: center; gap: 6px; color: #475569;">
                                <svg class="i" style="width: 16px; height: 16px; color: #64748b;" aria-hidden="true"><use href="#building"/></svg>
                                <span>{{ $filiere->departement->nom ?? 'Non assigné' }}</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.filieres.edit', $filiere) }}" class="btn-action" title="Modifier"><svg class="i" aria-hidden="true"><use href="#edit"/></svg></a>
                                <form action="{{ route('admin.filieres.destroy', $filiere) }}" method="POST" onsubmit="return confirm('Supprimer cette filière ?')" style="display: inline;">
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
                                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
                                <h4>Aucune filière trouvée</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Commencez par ajouter votre première filière.</p>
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
function filterTable(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tableFilieres tbody tr[data-nom]').forEach(function(r) {
        r.style.display = r.dataset.nom.includes(q) ? '' : 'none';
    });
}
function filterByDept(d) {
    document.querySelectorAll('#tableFilieres tbody tr[data-nom]').forEach(function(r) {
        r.style.display = (!d || r.dataset.dept === d) ? '' : 'none';
    });
    document.getElementById('searchFilieres').value = '';
}
</script>
@endpush
@endsection
