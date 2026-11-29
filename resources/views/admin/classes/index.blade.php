@extends('layout')

@section('title', 'Classes - ENEAM')
@section('heading', 'Gestion des Classes')
@section('subheading', 'Administration des promotions et cohortes d\'étudiants par filière')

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
                <p class="stat-label">Total Classes</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Groupes pédagogiques</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Filières couvertes</p>
                <p class="stat-value">{{ $stats['filieres'] }}</p>
                <p class="stat-hint">Formations avec classes</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Niveaux actifs</p>
                <p class="stat-value">{{ $stats['niveaux'] }}</p>
                <p class="stat-hint">Niveaux d'études (L1, L2...)</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#cap"/></svg>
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
                <input type="text" id="searchClasses" placeholder="Rechercher une classe…" oninput="filterTable()">
            </div>

            <select class="toolbar-filter" id="filterFiliere" onchange="filterTable()">
                <option value="">Toutes les filières</option>
                @foreach($filieres as $filiere)
                    <option value="{{ strtolower($filiere->nom) }}">{{ $filiere->nom }}</option>
                @endforeach
            </select>

            <select class="toolbar-filter" id="filterNiveau" onchange="filterTable()" style="min-width: 140px;">
                <option value="">Tous les niveaux</option>
                @foreach($niveaux as $niveau)
                    <option value="{{ strtolower($niveau->code) }}">{{ $niveau->code }}</option>
                @endforeach
            </select>

            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} résultat{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.classes.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouvelle Classe</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableClasses">
                <thead>
                    <tr>
                        <th>Nom de la classe</th>
                        <th>Filière & Département</th>
                        <th>Niveau</th>
                        <th>PV associés</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $classe)
                    <tr data-nom="{{ strtolower($classe->nom) }}" 
                        data-filiere="{{ strtolower($classe->filiere->nom ?? '') }}" 
                        data-niveau="{{ strtolower($classe->niveau->code ?? '') }}">
                        
                        <td style="font-weight: 600; color: #1e293b;">
                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg class="i" style="color: var(--pri);" aria-hidden="true"><use href="#users"/></svg>
                                <span>{{ $classe->nom }}</span>
                            </div>
                        </td>

                        <td>
                            <div style="font-weight: 500; color: var(--fg);">
                                {{ $classe->filiere->nom ?? '—' }}
                            </div>
                            <small style="color: var(--mut); font-size: 12px;">
                                {{ $classe->filiere->departement->nom ?? '—' }}
                            </small>
                        </td>

                        <td>
                            <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                                {{ $classe->niveau->code ?? '—' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge-pill" style="background: #f1f5f9; color: #334155; border-color: #cbd5e1;">
                                {{ $classe->pvs_count }} PV{{ $classe->pvs_count > 1 ? 's' : '' }}
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.classes.edit', $classe) }}" class="btn-action" title="Modifier">
                                    <svg class="i" aria-hidden="true"><use href="#edit"/></svg>
                                </a>
                                <form action="{{ route('admin.classes.destroy', $classe) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette classe ?')" style="display: inline;">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-del" title="Supprimer">
                                        <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
                                <h4>Aucune classe enregistrée</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Créez une première classe pour permettre le rattachement précis des PV d'examens.</p>
                                <div style="margin-top: 16px;">
                                    <a href="{{ route('admin.classes.create') }}" class="btn-pri">
                                        <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                                        <span>Créer une classe</span>
                                    </a>
                                </div>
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
function filterTable() {
    const q = document.getElementById('searchClasses').value.toLowerCase();
    const f = document.getElementById('filterFiliere').value.toLowerCase();
    const n = document.getElementById('filterNiveau').value.toLowerCase();

    document.querySelectorAll('#tableClasses tbody tr[data-nom]').forEach(function(r) {
        const nom = r.dataset.nom || '';
        const filiere = r.dataset.filiere || '';
        const niveau = r.dataset.niveau || '';

        const matchSearch = nom.includes(q) || filiere.includes(q);
        const matchFiliere = !f || filiere.includes(f);
        const matchNiveau = !n || niveau === n;

        r.style.display = (matchSearch && matchFiliere && matchNiveau) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
