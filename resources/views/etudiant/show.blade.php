@extends('layout')

@section('title', $etudiant->nomComplet() . ' - ENEAM')
@section('heading', 'Fiche étudiant')
@section('subheading', 'Identité et présence du matricule dans les procès-verbaux')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <a href="{{ route('etudiant.index') }}" class="btn-sec">
            <svg class="i" aria-hidden="true"><use href="#arrow-left"/></svg>
            <span>Retour au répertoire</span>
        </a>
    </div>

    {{-- ===== IDENTITÉ ===== --}}
    <div class="card-box">
        <div class="card-box-body" style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
            <div style="width: 56px; height: 56px; border-radius: 14px; background: var(--soft); color: var(--pri); display: grid; place-items: center; font: 700 22px 'EB Garamond', serif; flex: none;">
                {{ mb_strtoupper(mb_substr($etudiant->nom, 0, 1)) }}
            </div>

            <div style="min-width: 0;">
                <p style="font: 700 20px 'EB Garamond', serif; color: var(--pri); margin: 0;">{{ $etudiant->nomComplet() }}</p>
                <p style="font-family: monospace; font-size: 13px; color: var(--mut); margin: 2px 0 8px;">{{ $etudiant->matricule }}</p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @if($etudiant->filiere)
                        <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                            {{ $etudiant->filiere->code }} — {{ $etudiant->filiere->nom }}
                        </span>
                    @else
                        <span class="badge-status badge-inactive">Filière non renseignée</span>
                    @endif

                    @if($etudiant->sexe)
                        <span class="badge-status badge-inactive">{{ $etudiant->sexe === 'F' ? 'Féminin' : 'Masculin' }}</span>
                    @endif

                    @if($etudiant->date_naissance)
                        <span class="badge-status badge-inactive">Né(e) le {{ $etudiant->date_naissance->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PRÉSENCE DANS LES PV ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Présence dans les procès-verbaux</h2>
                <p class="card-box-subtitle">PV où ce matricule a été détecté par la transcription OCR</p>
            </div>
            <span class="badge-pill">{{ $matricules->count() }} PV</span>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Référence du PV</th>
                        <th>Classe / Filière</th>
                        <th>Année</th>
                        <th>Page</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matricules as $matricule)
                        @php $pv = $matricule->pvOcr?->pv; @endphp
                        <tr>
                            <td>
                                @if($pv)
                                    <span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--pri2);">{{ $pv->reference }}</span>
                                @else
                                    <span style="font-size: 13px; color: var(--mut);">PV supprimé</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $pv?->classe?->nom ?? '—' }}</div>
                                <small style="color: var(--mut); font-size: 12px;">{{ $pv?->filiere?->nom ?? '—' }}</small>
                            </td>
                            <td><span style="font-size: 13px;">{{ $pv?->anneeAcademique?->libelle ?? '—' }}</span></td>
                            <td><span style="font-size: 13px; color: var(--mut);">{{ $matricule->page ?? '—' }}</span></td>
                            <td style="text-align: right;">
                                @if($pv)
                                    <a href="{{ route('pvs.show', $pv) }}" class="btn-action" title="Ouvrir le PV">
                                        <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                                    <h4>Aucune apparition détectée</h4>
                                    <p style="font-size: 13px; margin-top: 4px;">
                                        Ce matricule n'a encore été retrouvé dans aucun procès-verbal transcrit.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
