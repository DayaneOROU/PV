@extends('layout')

@section('title', 'Utilisateurs - ENEAM')
@section('heading', 'Gestion des Utilisateurs')
@section('subheading', 'Administration des comptes et attributions de rôles')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    @if(session('success'))
        <div class="alert-custom alert-success">
            <svg class="i" style="color: #10b981;" aria-hidden="true"><use href="#check-circle"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="alert-custom alert-error">
            <svg class="i" style="color: #ef4444;" aria-hidden="true"><use href="#trash"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ===== STAT CARDS ===== --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <p class="stat-label">Total Utilisateurs</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Comptes enregistrés</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Rôles définis</p>
                <p class="stat-value">{{ $stats['roles_count'] }}</p>
                <p class="stat-hint">Types de permissions</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#shield"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Nouveaux (30j)</p>
                <p class="stat-value">{{ $stats['recent'] }}</p>
                <p class="stat-hint">Inscrits ce mois</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
            </div>
        </div>
        @if($stats['roles']->count() > 0)
        <div class="stat-card">
            <div>
                <p class="stat-label">Répartition des rôles</p>
                <div style="margin-top: 8px;">
                    @foreach($stats['roles'] as $role)
                        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                            <span style="width: 7px; height: 7px; border-radius: 50%; background: var(--pri2); flex: none;"></span>
                            <span style="font-size: 12px; color: #475569;">{{ $role->nom }}</span>
                            <span style="font-size: 11px; color: #94a3b8; margin-left: auto;">{{ $role->users_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#grid"/></svg>
            </div>
        </div>
        @endif
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">

        <div class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="text" placeholder="Rechercher un utilisateur…" oninput="filterUsers(this.value)">
            </div>
            <div class="toolbar-right">
                <span class="toolbar-count">{{ $stats['total'] }} utilisateur{{ $stats['total'] > 1 ? 's' : '' }}</span>
                <a href="{{ route('admin.users.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Nouvel Utilisateur</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="tableUsers">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Adresse e-mail</th>
                        <th>Rôle</th>
                        <th>Inscription</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr data-nom="{{ strtolower($user->name) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--soft); color: var(--pri); display: grid; place-items: center; font-weight: 700; font-size: 14px; flex: none;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span style="font-weight: 600; color: #1e293b; display: block;">{{ $user->name }}</span>
                                    @if(auth()->id() === $user->id)
                                        <span style="font-size: 11px; color: var(--pri2); font-weight: 500;">(Vous)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="color: #475569;">{{ $user->email }}</td>
                        <td>
                            <span class="badge-pill" style="background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe;">
                                {{ $user->role->nom ?? 'Aucun rôle' }}
                            </span>
                            @if($user->departement)
                                <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px; font-size: 12px; color: var(--mut);">
                                    <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#building"/></svg>
                                    <span>{{ $user->departement->nom }}</span>
                                </div>
                            @endif
                        </td>
                        <td style="color: #64748b; font-size: 13px;">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-action" title="Modifier"><svg class="i" aria-hidden="true"><use href="#edit"/></svg></a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')" style="display: inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-del" title="Supprimer"><svg class="i" aria-hidden="true"><use href="#trash"/></svg></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
                                <h4>Aucun utilisateur trouvé</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Créez un premier compte utilisateur.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd);">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function filterUsers(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tableUsers tbody tr[data-nom]').forEach(function(r) {
        r.style.display = r.dataset.nom.includes(q) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
