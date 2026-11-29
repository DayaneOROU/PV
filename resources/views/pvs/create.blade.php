@extends('layout')

@section('title', 'Importer un PV - ENEAM')
@section('heading', 'Importer un Procès-Verbal')
@section('subheading', 'Enregistrement, classification et numérisation des délibérations')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Formulaire d'importation</h2>
                <p class="card-box-subtitle">Sélectionnez la filière, la classe et importez le document PDF officiel</p>
            </div>
            <a href="{{ route('pvs.index') }}" class="btn-sec">
                <svg class="i" aria-hidden="true"><use href="#arrow-left"/></svg>
                <span>Retour à la liste</span>
            </a>
        </div>

        <div class="card-box-body">

            @if ($errors->any())
                <div class="alert-custom alert-error">
                    <svg class="i" style="color: #ef4444;" aria-hidden="true"><use href="#shield"/></svg>
                    <div>
                        <p style="font-weight: 600; margin-bottom: 4px;">Veuillez corriger les erreurs suivantes :</p>
                        <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('pvs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- SECTION 1 : HIERARCHIE ACADEMIQUE --}}
                <div style="margin-bottom: 24px;">
                    <p style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--mut); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <svg class="i" style="width: 16px; height: 16px; color: var(--pri);" aria-hidden="true"><use href="#building"/></svg>
                        <span>Affectation académique</span>
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                        
                        <!-- 1. Département (Filtre) -->
                        <div class="form-group">
                            <label class="form-label" for="select-departement">
                                Département <span style="color: #ef4444;">*</span>
                                @if(!empty($isChefDepartement))
                                    <span style="font-size: 11px; margin-left: 8px;">Votre département</span>
                                @endif
                            </label>
                            <select id="select-departement" class="form-control-custom" required @if(!empty($isChefDepartement)) disabled style="background-color: #f8fafc; cursor: not-allowed; border-color: #bfdbfe;" @endif>
                                @if(empty($isChefDepartement))
                                    <option value="">Sélectionner un département...</option>
                                @endif
                                @foreach($departements as $dep)
                                    <option value="{{ $dep->id }}" @selected(($userDepartementId ?? old('departement_id')) == $dep->id)>
                                        {{ $dep->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @if(!empty($isChefDepartement))
                                <small style="color: var(--pri2); font-size: 12px; margin-top: 4px; display: block; font-weight: 500;">
                                    Pré-rempli avec votre département de rattachement.
                                </small>
                            @else
                                <small style="color: var(--mut); font-size: 12px; margin-top: 4px; display: block;">Permet de filtrer les filières associées</small>
                            @endif
                        </div>

                        <!-- 2. Filière (Dépend du Département) -->
                        <div class="form-group">
                            <label class="form-label" for="select-filiere">Filière <span style="color: #ef4444;">*</span></label>
                            <select name="filiere_id" id="select-filiere" class="form-control-custom" required disabled>
                                <option value="">Choisissez d'abord un département...</option>
                            </select>
                            @error('filiere_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                        </div>

                        <!-- 3. Niveau -->
                        <div class="form-group">
                            <label class="form-label" for="select-niveau">Niveau <span style="color: #ef4444;">*</span></label>
                            <select name="niveau_id" id="select-niveau" class="form-control-custom" required>
                                <option value="">Sélectionner un niveau...</option>
                                @foreach($niveaux as $niveau)
                                    <option value="{{ $niveau->id }}" @selected(old('niveau_id') == $niveau->id)>{{ $niveau->code }} ({{ $niveau->nom }})</option>
                                @endforeach
                            </select>
                            @error('niveau_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                        </div>

                        <!-- 4. Classe (Dépend de la Filière et du Niveau) -->
                        <div class="form-group">
                            <label class="form-label" for="select-classe">Classe <span style="color: #ef4444;">*</span></label>
                            <select name="classe_id" id="select-classe" class="form-control-custom" required disabled>
                                <option value="">Choisissez d'abord une filière et un niveau...</option>
                            </select>
                            @error('classe_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                <div style="border-top: 1px solid var(--bd); margin-bottom: 24px;"></div>

                {{-- SECTION 2 : CONTEXTE TEMPOREL --}}
                <div style="margin-bottom: 24px;">
                    <p style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--mut); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <svg class="i" style="width: 16px; height: 16px; color: var(--pri);" aria-hidden="true"><use href="#calendar"/></svg>
                        <span>Session & Dates</span>
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                        
                        <!-- Année Académique -->
                        <div class="form-group">
                            <label class="form-label" for="annee_academique_id">Année Académique <span style="color: #ef4444;">*</span></label>
                            <select name="annee_academique_id" id="annee_academique_id" class="form-control-custom" required>
                                <option value="">Sélectionner une année...</option>
                                @foreach($annees as $annee)
                                    <option value="{{ $annee->id }}" @selected(old('annee_academique_id', $annee->est_active ? $annee->id : null) == $annee->id)>
                                        {{ $annee->libelle }} {{ $annee->est_active ? '★ (En cours)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('annee_academique_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                        </div>

                        <!-- Date Délibération -->
                        <div class="form-group">
                            <label class="form-label" for="date_deliberation">Date de délibération</label>
                            <input type="date" id="date_deliberation" name="date_deliberation" value="{{ old('date_deliberation') }}" class="form-control-custom">
                            <small style="color: var(--mut); font-size: 12px; margin-top: 4px; display: block;">Optionnel : date figurant sur le procès-verbal</small>
                            @error('date_deliberation') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                <div style="border-top: 1px solid var(--bd); margin-bottom: 24px;"></div>

                {{-- SECTION 3 : FICHIER PDF --}}
                <div style="margin-bottom: 28px;">
                    <p style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--mut); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <svg class="i" style="width: 16px; height: 16px; color: var(--pri);" aria-hidden="true"><use href="#file"/></svg>
                        <span>Document PDF</span>
                    </p>

                    <x-file-upload name="fichier_pdf" label="Sélectionner le document du PV" required />
                </div>

                {{-- BOUTONS D'ACTION --}}
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid var(--bd);">
                    <a href="{{ route('pvs.index') }}" class="btn-sec">Annuler</a>
                    <button type="submit" class="btn-pri">
                        <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                        <span>Importer et enregistrer le PV</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- DONNEES POUR LA CASCADE JAVASCRIPT --}}
<div id="data-departements" data-departements="{{ json_encode($departements) }}" style="display: none;"></div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dataDiv = document.getElementById('data-departements');
        if (!dataDiv) return;
        
        const departementsData = JSON.parse(dataDiv.dataset.departements);

        const depSelect = document.getElementById('select-departement');
        const filiereSelect = document.getElementById('select-filiere');
        const niveauSelect = document.getElementById('select-niveau');
        const classeSelect = document.getElementById('select-classe');

        // 1. Fonction pour charger les filières d'un département
        function populateFilieres(depId, selectedFiliereId = null) {
            filiereSelect.innerHTML = '<option value="">Sélectionner une filière...</option>';
            classeSelect.innerHTML = '<option value="">Choisissez d\'abord une filière et un niveau...</option>';
            classeSelect.disabled = true;

            if (!depId) {
                filiereSelect.disabled = true;
                return;
            }

            const dep = departementsData.find(d => d.id === parseInt(depId));
            if (dep && dep.filieres) {
                dep.filieres.forEach(filiere => {
                    const option = document.createElement('option');
                    option.value = filiere.id;
                    option.textContent = filiere.nom + (filiere.code ? ' (' + filiere.code + ')' : '');
                    if (selectedFiliereId && filiere.id === parseInt(selectedFiliereId)) {
                        option.selected = true;
                    }
                    filiereSelect.appendChild(option);
                });
                filiereSelect.disabled = false;
            }
        }

        // 2. Fonction pour charger les classes d'une filière et d'un niveau
        function updateClasses(selectedClasseId = null) {
            const filiereId = parseInt(filiereSelect.value);
            const niveauId = parseInt(niveauSelect.value);
            
            classeSelect.innerHTML = '<option value="">Sélectionner une classe...</option>';
            
            if (!filiereId || !niveauId) {
                classeSelect.disabled = true;
                return;
            }

            let classesDisponibles = [];
            for (const dep of departementsData) {
                const filiere = dep.filieres.find(f => f.id === filiereId);
                if (filiere && filiere.classes) {
                    classesDisponibles = filiere.classes.filter(c => c.niveau_id === niveauId);
                    break;
                }
            }

            if (classesDisponibles.length > 0) {
                classesDisponibles.forEach(classe => {
                    const option = document.createElement('option');
                    option.value = classe.id;
                    option.textContent = classe.nom;
                    if (selectedClasseId && classe.id === parseInt(selectedClasseId)) {
                        option.selected = true;
                    }
                    classeSelect.appendChild(option);
                });
                classeSelect.disabled = false;
            } else {
                classeSelect.innerHTML = '<option value="">Aucune classe trouvée pour ce niveau</option>';
            }
        }

        depSelect.addEventListener('change', function() {
            populateFilieres(this.value);
        });

        filiereSelect.addEventListener('change', function() {
            updateClasses();
        });

        niveauSelect.addEventListener('change', function() {
            updateClasses();
        });

        // 3. Pré-remplissage automatique (Chef de département ou valeurs old())
        const preselectedDeptId = "{{ $userDepartementId ?? old('departement_id') }}";
        const oldFiliereId = "{{ old('filiere_id') }}";
        const oldNiveauId = "{{ old('niveau_id') }}";
        const oldClasseId = "{{ old('classe_id') }}";

        if (preselectedDeptId) {
            depSelect.value = preselectedDeptId;
            populateFilieres(preselectedDeptId, oldFiliereId);

            if (oldFiliereId && oldNiveauId) {
                niveauSelect.value = oldNiveauId;
                updateClasses(oldClasseId);
            }
        }
    });
</script>
@endpush
@endsection
