@extends('layout')

@section('title', 'Tableau de bord - ENEAM')
@section('heading', 'Tableau de bord')
@section('subheading', 'Plateforme de gestion académique et des procès-verbaux')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="card-box" style="background: linear-gradient(135deg, var(--pri), #132742); color: #fff; border: none; padding: 32px;">
        <div style="max-width: 650px;">
            <span style="background: rgba(255,255,255,0.15); font-size: 12px; font-weight: 600; padding: 5px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $anneeActive ? '#4ade80' : '#f87171' }};"></span>
                Année Académique Active : {{ $anneeActive?->libelle ?? 'Aucune définie' }}
            </span>
            <h2 style="font: 700 28px 'EB Garamond', serif; margin-bottom: 8px; color: #fff;">
                Bienvenue sur la plateforme ENEAM, {{ Auth::user()->name }}
            </h2>
            <p style="font-size: 14px; color: #cbd5e1; line-height: 1.6;">
                Gérez facilement les départements, les filières, les niveaux d'études et la saisie des procès-verbaux académiques.
            </p>
        </div>
    </div>

    <!-- Raccourcis d'administration -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
        
        <div class="card-box" style="padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div>
                    <span style="font-weight: 600; color: #475569; font-size: 12px; letter-spacing: .04em; display: block;">DÉPARTEMENTS</span>
                    <span style="font: 700 26px 'EB Garamond', serif; color: var(--pri);">{{ $stats['departements'] }}</span>
                </div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" aria-hidden="true"><use href="#building"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.departements.index') }}" class="btn-pri" style="width: 100%; justify-content: center; font-size: 13px; padding: 8px 14px; margin-top: 8px;">
                Gérer les départements
            </a>
        </div>

        <div class="card-box" style="padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div>
                    <span style="font-weight: 600; color: #475569; font-size: 12px; letter-spacing: .04em; display: block;">FILIÈRES</span>
                    <span style="font: 700 26px 'EB Garamond', serif; color: var(--pri);">{{ $stats['filieres'] }}</span>
                </div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" aria-hidden="true"><use href="#layers"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.filieres.index') }}" class="btn-pri" style="width: 100%; justify-content: center; font-size: 13px; padding: 8px 14px; margin-top: 8px;">
                Gérer les filières
            </a>
        </div>

        <div class="card-box" style="padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div>
                    <span style="font-weight: 600; color: #475569; font-size: 12px; letter-spacing: .04em; display: block;">NIVEAUX D'ÉTUDES</span>
                    <span style="font: 700 26px 'EB Garamond', serif; color: var(--pri);">{{ $stats['niveaux'] }}</span>
                </div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" aria-hidden="true"><use href="#cap"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.niveaux.index') }}" class="btn-pri" style="width: 100%; justify-content: center; font-size: 13px; padding: 8px 14px; margin-top: 8px;">
                Gérer les niveaux
            </a>
        </div>

        <div class="card-box" style="padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div>
                    <span style="font-weight: 600; color: #475569; font-size: 12px; letter-spacing: .04em; display: block;">ANNÉE ACTIVE</span>
                    <span style="font: 700 22px 'EB Garamond', serif; color: var(--pri);">{{ $anneeActive?->libelle ?? 'Aucune' }}</span>
                </div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #dcfce7; color: #166534; display: grid; place-items: center;">
                    <svg class="i" aria-hidden="true"><use href="#calendar"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.annees.index') }}" class="btn-pri" style="width: 100%; justify-content: center; font-size: 13px; padding: 8px 14px; margin-top: 8px;">
                Gérer les sessions ({{ $stats['annees'] }})
            </a>
        </div>

    </div>

</div>
@endsection
