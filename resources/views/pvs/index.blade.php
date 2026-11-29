<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 1.5rem; font-weight: bold;">
            {{ __('Liste des PV') }}
        </h2>
    </x-slot>

    <div style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulaire de Filtres -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 1.5rem;">
            <form id="filter-form" action="{{ route('pvs.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 1rem; align-items: end;">
                
                <div>
                    <label style="display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.5rem;">Année</label>
                    <select name="annee_academique_id" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">Toutes</option>
                        @foreach($annees as $annee)
                            <option value="{{ $annee->id }}" {{ request('annee_academique_id') == $annee->id ? 'selected' : '' }}>{{ $annee->libelle }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.5rem;">Département</label>
                    <select id="filter-departement" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">Tous</option>
                        @foreach($departements as $dep)
                            <option value="{{ $dep->id }}">{{ $dep->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.5rem;">Filière</label>
                    <select name="filiere_id" id="filter-filiere" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">Toutes</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.5rem;">Niveau</label>
                    <select name="niveau_id" id="filter-niveau" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">Tous</option>
                        @foreach($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>{{ $niveau->code }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.9rem; font-weight: bold; margin-bottom: 0.5rem;">Classe</label>
                    <select name="classe_id" id="filter-classe" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">Toutes</option>
                    </select>
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Filtrer</button>
                    <a href="{{ route('pvs.index') }}" style="padding: 0.5rem 1rem; background: #e5e7eb; color: #374151; text-decoration: none; border-radius: 4px; font-weight: bold;">Réinitialiser</a>
                </div>
            </form>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('pvs.create') }}" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                + Importer un nouveau PV
            </a>
        </div>

        <!-- Le tableau -->
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                    <tr>
                        <th style="padding: 1rem; width: 80px;">Aperçu</th>
                        <th style="padding: 1rem;">Référence</th>
                        <th style="padding: 1rem;">Département</th>
                        <th style="padding: 1rem;">Filière</th>
                        <th style="padding: 1rem;">Niveau</th>
                        <th style="padding: 1rem;">Classe</th>
                        <th style="padding: 1rem;">Année</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pvs as $pv)
                    <!-- La ligne est cliquable via l'attribut data-href -->
                    <tr style="border-bottom: 1px solid #e5e7eb; cursor: pointer; transition: background-color 0.2s;" 
                        class="clickable-row" 
                        data-href="{{ route('pvs.show', $pv) }}"
                        onmouseover="this.style.backgroundColor='#f9fafb'" 
                        onmouseout="this.style.backgroundColor='transparent'">
                        
                        <!-- Miniature PDF -->
                        <td style="padding: 0.5rem; text-align: center;">
                            <div style="width: 60px; height: 40px; overflow: hidden; border: 1px solid #ddd; border-radius: 4px; position: relative; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                                <embed src="{{ Storage::url($pv->fichier_path) }}#toolbar=0&navpanes=0&scrollbar=0" type="application/pdf" style="width: 200%; height: 200%; position: absolute; top: -50%; left: -50%; pointer-events: none;" />
                            </div>
                        </td>

                        <td style="padding: 1rem; font-weight: bold; color: #1e40af;">{{ $pv->reference }}</td>
                        <td style="padding: 1rem;">{{ $pv->filiere?->departement?->nom ?? 'N/A' }}</td>
                        <td style="padding: 1rem;">{{ $pv->filiere?->nom ?? 'N/A' }}</td>
                        <td style="padding: 1rem;">{{ $pv->niveau?->code ?? 'N/A' }}</td>
                        <td style="padding: 1rem;">{{ $pv->classe?->nom ?? 'N/A' }}</td>
                        <td style="padding: 1rem;">{{ $pv->anneeAcademique?->libelle ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 2rem; text-align: center; color: gray;">
                            Aucun PV n'a été importé pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $pvs->links() }}
        </div>

    </div>

    <!-- Scripts (Cascade + Clic sur la ligne) -->
    <div id="departements-data" data-json='@json($departements)' hidden></div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. Gestion de la cascade (Filtres) ---
            const departementsData = JSON.parse(document.getElementById('departements-data').dataset.json);
            const depSelect = document.getElementById('filter-departement');
            const filiereSelect = document.getElementById('filter-filiere');
            const niveauSelect = document.getElementById('filter-niveau');
            const classeSelect = document.getElementById('filter-classe');

            const currentFiliere = "{{ request('filiere_id') }}";
            const currentClasse = "{{ request('classe_id') }}";

            function populateFilieres(depId, selectedFiliere = null) {
                filiereSelect.innerHTML = '<option value="">Toutes</option>';
                if (!depId) return;
                const dep = departementsData.find(d => d.id == depId);
                if (dep && dep.filieres) {
                    dep.filieres.forEach(filiere => {
                        const option = document.createElement('option');
                        option.value = filiere.id;
                        option.textContent = filiere.nom;
                        if (selectedFiliere && filiere.id == selectedFiliere) option.selected = true;
                        filiereSelect.appendChild(option);
                    });
                }
            }

            function populateClasses(filiereId, niveauId, selectedClasse = null) {
                classeSelect.innerHTML = '<option value="">Toutes</option>';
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

            depSelect.addEventListener('change', function() { populateFilieres(this.value); classeSelect.innerHTML = '<option value="">Toutes</option>'; });
            filiereSelect.addEventListener('change', function() { populateClasses(this.value, niveauSelect.value); });
            niveauSelect.addEventListener('change', function() { populateClasses(filiereSelect.value, this.value); });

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

            // --- 2. Gestion du clic sur la ligne du tableau ---
            const rows = document.querySelectorAll('.clickable-row');
            rows.forEach(row => {
                row.addEventListener('click', function() {
                    window.location.href = this.dataset.href;
                });
            });
        });
    </script>
</x-app-layout>