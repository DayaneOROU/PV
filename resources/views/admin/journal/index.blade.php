@extends('layout')

@section('title', 'Journal d\'activité - ENEAM')
@section('heading', 'Journal d\'activité')
@section('subheading', 'Traçabilité et historique complet des actions sur la plateforme')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== STAT CARDS ===== --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <p class="stat-label">Total Événements</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-hint">Actions tracées</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Aujourd'hui</p>
                <p class="stat-value">{{ $stats['aujourdhui'] }}</p>
                <p class="stat-hint">Actions du jour</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#clock"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Connexions</p>
                <p class="stat-value">{{ $stats['connexions'] }}</p>
                <p class="stat-hint">Sessions ouvertes</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#shield"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <p class="stat-label">Utilisateurs actifs</p>
                <p class="stat-value">{{ $stats['actifs'] }}</p>
                <p class="stat-hint">Comptes ayant agi</p>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#users"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">

        {{-- Toolbar filtres (GET) --}}
        <form method="GET" action="{{ route('admin.journal.index') }}" class="toolbar">
            <div class="toolbar-search">
                <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher (utilisateur, détail, PV, IP)…">
            </div>

            <select name="action" class="toolbar-filter" onchange="this.form.submit()">
                <option value="">Toutes les actions</option>
                @foreach($actions as $act)
                    @php $meta = \App\Models\JournalAcces::actionMeta($act); @endphp
                    <option value="{{ $act }}" @selected(request('action') === $act)>{{ $meta['label'] }}</option>
                @endforeach
            </select>

            <select name="user_id" class="toolbar-filter" onchange="this.form.submit()">
                <option value="">Tous les utilisateurs</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>

            <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="toolbar-filter" style="min-width: 140px;" title="Date début" onchange="this.form.submit()">

            <div class="toolbar-right">
                <button type="submit" class="btn-pri" style="padding: 9px 14px; font-size: 13px;">Filtrer</button>
                @if(request()->hasAny(['q', 'action', 'user_id', 'date_debut', 'date_fin']) && collect(request()->only(['q', 'action', 'user_id', 'date_debut', 'date_fin']))->filter()->isNotEmpty())
                    <a href="{{ route('admin.journal.index') }}" class="btn-sec" style="padding: 9px 14px; font-size: 13px;">Réinitialiser</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Date &amp; Heure</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Détails / PV concerné</th>
                        <th>Adresse IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journaux as $log)
                    @php $meta = \App\Models\JournalAcces::actionMeta($log->action); @endphp
                    <tr>
                        <td style="white-space: nowrap; color: #475569; font-size: 13px;">
                            <div style="font-weight: 600; color: #1e293b;">{{ $log->date->format('d/m/Y') }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $log->date->format('H:i:s') }}</div>
                        </td>
                        <td>
                            @if($log->user)
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--soft); color: var(--pri); display: grid; place-items: center; font-weight: 700; font-size: 13px; flex: none;">
                                        {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span style="font-weight: 600; color: #1e293b; display: block;">{{ $log->user->name }}</span>
                                        <span style="font-size: 11px; color: #64748b;">{{ $log->user->role->nom ?? 'Utilisateur' }}</span>
                                    </div>
                                </div>
                            @else
                                <span style="color: #94a3b8;">Système</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border-color: {{ $meta['border'] }};">
                                {{ $meta['label'] }}
                            </span>
                        </td>
                        <td style="color: #334155;">
                            <div>{{ $log->details ?? '—' }}</div>
                            @if($log->pv)
                                <span style="font-size: 12px; color: var(--pri2); font-weight: 500;">
                                    PV : {{ $log->pv->reference }}
                                </span>
                            @endif
                        </td>
                        <td style="color: #64748b; font-size: 13px; font-family: monospace;">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
                                <h4>Aucune activité enregistrée</h4>
                                <p style="font-size: 13px; margin-top: 4px;">Les connexions, créations, modifications et consultations apparaîtront ici automatiquement.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($journaux->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd);">
                {{ $journaux->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
