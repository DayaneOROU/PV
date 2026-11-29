@extends('layout')

@section('title', 'Niveaux - ENEAM')
@section('heading', 'Gestion des Niveaux')
@section('subheading', 'Administration des niveaux d\'études (Licence, Master, etc.)')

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
                <p class="stat-label">Total Niveaux</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Paliers enregistrés</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#cap"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Rang maximum</p>
                <p class="stat-value">{{ $stats['max_ordre'] }}</p>
                <p class="stat-hint">Ordre le plus élevé</p>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Dernier ajouté</p>
                <p class="stat-value" style="font-size: 18px;">{{ $stats['dernier']->nom ?? '—' }}</p>
                <p class="stat-hint">{{ $stats['dernier'] ? $stats['dernier']->created_at->diffForHumans() : '' }}</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">

        <div class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="text" placeholder="Rechercher un niveau…" oninput="filterNiveaux(this.value)">
            </div>
            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} résultat{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.niveaux.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouveau Niveau</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableNiveaux">
                <thead>
                    <tr>
                        <th style="width: 100px;">Ordre</th>
                        <th style="width: 120px;">Code</th>
                        <th>Nom complet du Niveau</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($niveaux as $niveau)
                    <tr data-nom="{{ strtolower($niveau->nom . ' ' . $niveau->code) }}">
                        <td>
                            <span class="badge-pill" style="font-weight: 700; background: #e2e8f0; color: #334155; border-color: #cbd5e1;">
                                Rang {{ $niveau->ordre }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-pill" style="background: var(--soft); color: var(--pri); font-weight: 600;">
                                {{ $niveau->code }}
                            </span>
                        </td>
                        <td style="font-weight: 600; color: #1e293b; font-size: 15px;">
                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg class="i" style="color: var(--pri);" aria-hidden="true"><use href="#cap"/></svg>
                                <span>{{ $niveau->nom }}</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.niveaux.edit', $niveau) }}" class="btn-action" title="Modifier"><svg class="i" aria-hidden="true"><use href="#edit"/></svg></a>
                                <form action="{{ route('admin.niveaux.destroy', $niveau) }}" method="POST" onsubmit="return confirm('Supprimer ce niveau ?')" style="display: inline;">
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
                                <svg class="i" aria-hidden="true"><use href="#cap"/></svg>
                                <h4>Aucun niveau trouvé</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Ajoutez des niveaux pour structurer vos parcours.</p>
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
function filterNiveaux(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tableNiveaux tbody tr[data-nom]').forEach(function(r) {
        r.style.display = r.dataset.nom.includes(q) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
