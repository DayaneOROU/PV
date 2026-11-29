@extends('layout')

@section('title', 'Procès-Verbaux - ENEAM')
@section('heading', 'Procès-Verbaux (PV)')
@section('subheading', 'Consultation, recherche et gestion des délibérations académiques')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- MESSAGE DE SUCCES --}}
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
                <p class="stat-label">Total des PV</p>
                <p class="stat-value">{{ $pvs->total() }}</p>
                <p class="stat-hint">Documents enregistrés</p>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Départements</p>
                <p class="stat-value">{{ $departements->count() }}</p>
                <p class="stat-hint">Pôles académiques</p>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg class="i" aria-hidden="true"><use href="#building"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Sessions / Années</p>
                <p class="stat-value">{{ $annees->count() }}</p>
                <p class="stat-hint">Années académiques</p>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg class="i" aria-hidden="true"><use href="#calendar"/></svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p class="stat-label">Nouveaux ajouts</p>
                <p class="stat-value" style="font-size: 16px;">
                    <a href="{{ route('pvs.create') }}" style="color: var(--pri2); font-weight: 600; text-decoration: none;">+ Importer un PV</a>
                </p>
                <p class="stat-hint">Traitement OCR auto</p>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
            </div>
        </div>
    </div>

    {{-- ===== FILTRES DE RECHERCHE (Masqué pour alléger l'interface, code préservé) ===== --}}
    <div class="card-box" style="">
        <div class="card-box-header" style="cursor: pointer;" onclick="document.getElementById('filter-body').classList.toggle('hidden')">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#search"/></svg>
                </div>
                <div>
                    <h3 class="card-box-title" style="font-size: 17px;">Filtres multicritères</h3>
                    <p class="card-box-subtitle">Affinez votre recherche par département, filière, classe ou année</p>
                </div>
            </div>
            @if(request()->anyFilled(['annee_academique_id', 'filiere_id', 'niveau_id', 'classe_id']))
                <span class="badge-status badge-active" style="font-size: 11px;">Filtres actifs</span>
            @endif
        </div>

        <div class="card-box-body" id="filter-body" style="background: #fafbfc;">
            <form id="filter-form" action="{{ route('pvs.index') }}" method="GET">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                    
                    <div>
                        <label class="form-label" style="font-size: 12px;" for="annee_academique_id">Année Académique</label>
                        <select name="annee_academique_id" id="annee_academique_id" class="form-control-custom">
                            <option value="">Toutes les années</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" @selected(request('annee_academique_id') == $annee->id)>
                                    {{ $annee->libelle }} {{ $annee->est_active ? '★' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-size: 12px;" for="filter-departement">Département</label>
                        <select id="filter-departement" class="form-control-custom">
                            <option value="">Tous les départements</option>
                            @foreach($departements as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-size: 12px;" for="filter-filiere">Filière</label>
                        <select name="filiere_id" id="filter-filiere" class="form-control-custom">
                            <option value="">Toutes les filières</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-size: 12px;" for="filter-niveau">Niveau</label>
                        <select name="niveau_id" id="filter-niveau" class="form-control-custom">
                            <option value="">Tous les niveaux</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}" @selected(request('niveau_id') == $niveau->id)>{{ $niveau->code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-size: 12px;" for="filter-classe">Classe</label>
                        <select name="classe_id" id="filter-classe" class="form-control-custom">
                            <option value="">Toutes les classes</option>
                        </select>
                    </div>

                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--bd);">
                    <a href="{{ route('pvs.index') }}" class="btn-sec" style="font-size: 13px; padding: 8px 14px;">Réinitialiser</a>
                    <button type="submit" class="btn-pri" style="font-size: 13px; padding: 8px 16px;">
                        <svg class="i" style="width: 16px; height: 16px;" aria-hidden="true"><use href="#search"/></svg>
                        <span>Appliquer les filtres</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== TABLE CARD ===== --}}
    <div class="card-box">
        <div class="toolbar">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="toolbar-count">
                    <strong>{{ $pvs->total() }}</strong> PV trouvé{{ $pvs->total() > 1 ? 's' : '' }}
                </span>
                @if(request()->anyFilled(['annee_academique_id', 'filiere_id', 'niveau_id', 'classe_id']))
                    <a href="{{ route('pvs.index') }}" style="font-size: 12px; color: var(--pri2); text-decoration: underline;">
                        Effacer les filtres
                    </a>
                @endif
            </div>

            <div class="toolbar-right">
                <a href="{{ route('pvs.create') }}" class="btn-pri">
                    <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                    <span>Importer un PV</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">Doc</th>
                        <th>Référence</th>
                        <th>Filière & Département</th>
                        <th>Niveau / Classe</th>
                        <th>Année Académique</th>
                        <th>Date Délibération</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pvs as $pv)
                    <tr class="clickable-row" data-href="{{ route('pvs.show', $pv) }}" style="cursor: pointer;">
                        
                        {{-- Icône document --}}
                        <td style="text-align: center;">
                            <div style="width: 38px; height: 38px; border-radius: 8px; background: #fee2e2; color: #dc2626; display: inline-grid; place-items: center;" title="Document PDF">
                                <svg class="i" style="width: 20px; height: 20px;" aria-hidden="true"><use href="#file"/></svg>
                            </div>
                        </td>

                        {{-- Référence --}}
                        <td style="font-weight: 600; color: #1e293b;">
                            <span style="font-family: monospace; font-size: 13px; color: var(--pri2);">
                                {{ $pv->reference }}
                            </span>
                        </td>

                        {{-- Filière & Département --}}
                        <td>
                            <div style="font-weight: 500; color: var(--fg);">
                                {{ $pv->filiere?->nom ?? '—' }}
                            </div>
                            <small style="color: var(--mut); font-size: 12px;">
                                {{ $pv->filiere?->departement?->nom ?? '—' }}
                            </small>
                        </td>

                        {{-- Niveau & Classe --}}
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                                    {{ $pv->niveau?->code ?? '—' }}
                                </span>
                                @if($pv->classe)
                                    <span class="badge-pill" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">
                                        {{ $pv->classe->nom }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        {{-- Année --}}
                        <td>
                            <span style="font-size: 13px; font-weight: 500;">
                                {{ $pv->anneeAcademique?->libelle ?? '—' }}
                            </span>
                        </td>

                        {{-- Date Délibération --}}
                        <td>
                            <span style="font-size: 13px; color: var(--mut);">
                                {{ $pv->date_deliberation ? \Carbon\Carbon::parse($pv->date_deliberation)->format('d/m/Y') : '—' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td style="text-align: right;" onclick="event.stopPropagation();">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('pvs.show', $pv) }}" class="btn-action" title="Consulter le PV et l'OCR">
                                    <svg class="i" aria-hidden="true"><use href="#search"/></svg>
                                </a>
                                <a href="{{ Storage::url($pv->fichier_path) }}" target="_blank" class="btn-action" title="Ouvrir le PDF">
                                    <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                                </a>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                                <h4>Aucun procès-verbal trouvé</h4>
                                <p style="font-size: 13px; margin-top: 4px;">
                                    @if(request()->anyFilled(['annee_academique_id', 'filiere_id', 'niveau_id', 'classe_id']))
                                        Aucun PV ne correspond aux critères de recherche spécifiés.
                                    @else
                                        Importez votre premier document de délibération pour commencer.
                                    @endif
                                </p>
                                <div style="margin-top: 16px;">
                                    <a href="{{ route('pvs.create') }}" class="btn-pri">
                                        <svg class="i" aria-hidden="true"><use href="#plus"/></svg>
                                        <span>Importer un PV</span>
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($pvs->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--bd); background: #fafbfc;">
                {{ $pvs->links() }}
            </div>
        @endif

    </div>

</div>

{{-- DONNEES POUR LA CASCADE --}}
<div id="departements-data" data-json='@json($departements)' hidden></div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- 1. Gestion de la cascade (Filtres) ---
    const dataEl = document.getElementById('departements-data');
    if (!dataEl) return;

    const departementsData = JSON.parse(dataEl.dataset.json);
    const depSelect = document.getElementById('filter-departement');
    const filiereSelect = document.getElementById('filter-filiere');
    const niveauSelect = document.getElementById('filter-niveau');
    const classeSelect = document.getElementById('filter-classe');

    const currentFiliere = "{{ request('filiere_id') }}";
    const currentClasse = "{{ request('classe_id') }}";

    function populateFilieres(depId, selectedFiliere = null) {
        filiereSelect.innerHTML = '<option value="">Toutes les filières</option>';
        if (!depId) return;
        const dep = departementsData.find(d => d.id == depId);
        if (dep && dep.filieres) {
            dep.filieres.forEach(filiere => {
                const option = document.createElement('option');
                option.value = filiere.id;
                option.textContent = filiere.nom + (filiere.code ? ' (' + filiere.code + ')' : '');
                if (selectedFiliere && filiere.id == selectedFiliere) option.selected = true;
                filiereSelect.appendChild(option);
            });
        }
    }

    function populateClasses(filiereId, niveauId, selectedClasse = null) {
        classeSelect.innerHTML = '<option value="">Toutes les classes</option>';
        if (!filiereId || !niveauId) return;
        let classes = [];
        for (const dep of departementsData) {
            const filiere = dep.filieres.find(f => f.id == filiereId);
            if (filiere && filiere.classes) {
                classes = filiere.classes.filter(c => c.niveau_id == niveauId);
                break;
            }
        }
        classes.forEach(classe => {
            const option = document.createElement('option');
            option.value = classe.id;
            option.textContent = classe.nom;
            if (selectedClasse && classe.id == selectedClasse) option.selected = true;
            classeSelect.appendChild(option);
        });
    }

    depSelect.addEventListener('change', function() { 
        populateFilieres(this.value); 
        classeSelect.innerHTML = '<option value="">Toutes les classes</option>'; 
    });
    filiereSelect.addEventListener('change', function() { 
        populateClasses(this.value, niveauSelect.value); 
    });
    niveauSelect.addEventListener('change', function() { 
        populateClasses(filiereSelect.value, this.value); 
    });

    if (currentFiliere) {
        for (const dep of departementsData) {
            if (dep.filieres.some(f => f.id == currentFiliere)) {
                depSelect.value = dep.id;
                populateFilieres(dep.id, currentFiliere);
                break;
            }
        }
        if (niveauSelect.value) populateClasses(currentFiliere, niveauSelect.value, currentClasse);
    }

    // --- 2. Clic sur la ligne du tableau ---
    document.querySelectorAll('.clickable-row').forEach(row => {
        row.addEventListener('click', function() {
            if (this.dataset.href) {
                window.location.href = this.dataset.href;
            }
        });
    });
});
</script>
@endpush
@endsection
