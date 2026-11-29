@extends('layout')

@section('title', 'Corbeille - ENEAM')
@section('heading', 'Corbeille')
@section('subheading', 'Éléments supprimés : restauration ou suppression définitive')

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
            <svg class="i" style="color: #ef4444;" aria-hidden="true"><use href="#shield"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ===== STAT CARDS ===== --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <p class="stat-label">PV supprimés</p>
                <p class="stat-value">{{ $pvs->total() }}</p>
                <p class="stat-hint">Restaurables</p>
            </div>
            <div class="stat-icon stat-icon-rose">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Comptes supprimés</p>
                <p class="stat-value">{{ $users->total() }}</p>
                <p class="stat-hint">Accès révoqués</p>
            </div>
            <div class="stat-icon stat-icon-slate">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== PROCÈS-VERBAUX SUPPRIMÉS ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Procès-verbaux supprimés</h2>
                <p class="card-box-subtitle">Le fichier PDF est conservé jusqu'à la suppression définitive</p>
            </div>
            <span class="badge-pill">{{ $pvs->total() }} élément{{ $pvs->total() > 1 ? 's' : '' }}</span>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">Doc</th>
                        <th>Référence</th>
                        <th>Filière / Classe</th>
                        <th>Année</th>
                        <th>Supprimé le</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pvs as $pv)
                    <tr>
                        <td style="text-align: center;">
                            <div style="width: 38px; height: 38px; border-radius: 8px; background: #fee2e2; color: #dc2626; display: inline-grid; place-items: center;" title="Document PDF">
                                <svg class="i" style="width: 20px; height: 20px;" aria-hidden="true"><use href="#file"/></svg>
                            </div>
                        </td>

                        <td>
                            <span style="font-family: monospace; font-size: 13px; color: var(--pri2); font-weight: 600;">{{ $pv->reference }}</span>
                            @unless(\Illuminate\Support\Facades\Storage::disk('public')->exists($pv->fichier_path))
                                <div><span class="badge-pill" style="background: #fef2f2; color: #b91c1c; border-color: #fecaca; font-size: 11px;">PDF manquant</span></div>
                            @endunless
                        </td>

                        <td>
                            <div style="font-weight: 500;">{{ $pv->filiere?->nom ?? '—' }}</div>
                            <small style="color: var(--mut); font-size: 12px;">{{ $pv->classe?->nom ?? '—' }}</small>
                        </td>

                        <td><span style="font-size: 13px; font-weight: 500;">{{ $pv->anneeAcademique?->libelle ?? '—' }}</span></td>

                        <td>
                            <span style="font-size: 13px; color: var(--mut);">
                                {{ $pv->deleted_at?->format('d/m/Y à H:i') ?? '—' }}
                            </span>
                            @if($pv->uploader)
                                <div><small style="color: var(--mut); font-size: 12px;">par {{ $pv->uploader->name }}</small></div>
                            @endif
                        </td>

                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <form action="{{ route('admin.corbeille.pvs.restore', $pv->id) }}" method="POST" style="display: inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-action" title="Restaurer ce PV">
                                        <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.corbeille.pvs.purge', $pv->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce PV et son fichier ? Cette action est irréversible.')" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-del" title="Supprimer définitivement">
                                        <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                                <h4>Aucun PV dans la corbeille</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Les procès-verbaux supprimés apparaîtront ici.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pvs->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd); background: #fafbfc;">
                {{ $pvs->links() }}
            </div>
        @endif
    </div>

    {{-- ===== COMPTES UTILISATEURS SUPPRIMÉS ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Comptes utilisateurs supprimés</h2>
                <p class="card-box-subtitle">Un compte supprimé ne peut plus se connecter jusqu'à sa restauration</p>
            </div>
            <span class="badge-pill">{{ $users->total() }} élément{{ $users->total() > 1 ? 's' : '' }}</span>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th>Département</th>
                        <th>Supprimé le</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $user->name }}</div>
                            <small style="color: var(--mut); font-size: 12px;">{{ $user->email }}</small>
                        </td>

                        <td>
                            <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                                {{ $user->role?->nom ?? '—' }}
                            </span>
                        </td>

                        <td><span style="font-size: 13px; color: var(--mut);">{{ $user->departement?->nom ?? '—' }}</span></td>

                        <td><span style="font-size: 13px; color: var(--mut);">{{ $user->deleted_at?->format('d/m/Y à H:i') ?? '—' }}</span></td>

                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <form action="{{ route('admin.corbeille.users.restore', $user->id) }}" method="POST" style="display: inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-action" title="Restaurer ce compte">
                                        <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.corbeille.users.purge', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce compte ? Cette action est irréversible.')" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-del" title="Supprimer définitivement">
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
                                <h4>Aucun compte dans la corbeille</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Les comptes supprimés apparaîtront ici.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd); background: #fafbfc;">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
