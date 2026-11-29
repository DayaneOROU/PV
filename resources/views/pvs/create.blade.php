<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 1.5rem; font-weight: bold;">
            {{ __('Importer un nouveau PV') }}
        </h2>
    </x-slot>

    <div style="max-width: 800px; margin: 2rem auto; padding: 0 1rem;">
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 2rem;">
            
            <!-- Affichage des erreurs de validation -->
            @if ($errors->any())
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pvs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    
                    <!-- 1. Département (Filtre) -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Département *</label>
                        <select id="select-departement" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">Sélectionner un département...</option>
                            @foreach($departements as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. Filière (Dépend du Département) -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Filière *</label>
                        <select name="filiere_id" id="select-filiere" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" required disabled>
                            <option value="">Choisissez d'abord un département...</option>
                        </select>
                    </div>

                    <!-- 3. Niveau -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Niveau *</label>
                        <select name="niveau_id" id="select-niveau" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">Sélectionner un niveau...</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}">{{ $niveau->code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 4. Classe (Dépend de la Filière et du Niveau) -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Classe *</label>
                        <select name="classe_id" id="select-classe" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" required disabled>
                            <option value="">Choisissez d'abord une filière et un niveau...</option>
                        </select>
                    </div>

                    <!-- 5. Année Académique -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Année Académique *</label>
                        <select name="annee_academique_id" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">Sélectionner une année...</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}">{{ $annee->libelle }}</option>
                            @endforeach
                        </select>
                    </div>


                    <!-- 7. Date Délibération -->
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Date de délibération (Optionnel)</label>
                        <input type="date" name="date_deliberation" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                </div>

                <!-- Upload PDF -->
                <x-file-upload name="fichier_pdf" label="Fichier du PV (PDF uniquement)" required />
                
                <!-- Boutons d'action -->
                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
                    <a href="{{ route('pvs.index') }}" style="padding: 0.5rem 1rem; text-decoration: none; color: #4b5563; font-weight: bold; border: 1px solid #ccc; border-radius: 4px;">
                        Annuler
                    </a>
                    <button type="submit" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; font-weight: bold; border: none; border-radius: 4px; cursor: pointer;">
                        Importer le PV
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- 👇 LA DIV CACHÉE QUI CONTIENT LES DONNÉES 👇 -->
    <div id="data-departements" data-departements="{{ json_encode($departements) }}" style="display: none;"></div>

    <!-- Script pour le formulaire en cascade -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // On récupère les données de la div cachée
            const dataDiv = document.getElementById('data-departements');
            if (!dataDiv) return; // Sécurité
            
            const departementsData = JSON.parse(dataDiv.dataset.departements);

            const depSelect = document.getElementById('select-departement');
            const filiereSelect = document.getElementById('select-filiere');
            const niveauSelect = document.getElementById('select-niveau');
            const classeSelect = document.getElementById('select-classe');

            // 1. Quand on change de département, on met à jour les filières
            depSelect.addEventListener('change', function() {
                const depId = parseInt(this.value);
                filiereSelect.innerHTML = '<option value="">Sélectionner une filière...</option>';
                classeSelect.innerHTML = '<option value="">Choisissez d\'abord une filière et un niveau...</option>';
                classeSelect.disabled = true;

                if (!depId) {
                    filiereSelect.disabled = true;
                    return;
                }

                const dep = departementsData.find(d => d.id === depId);
                if (dep && dep.filieres) {
                    dep.filieres.forEach(filiere => {
                        const option = document.createElement('option');
                        option.value = filiere.id;
                        option.textContent = filiere.nom;
                        filiereSelect.appendChild(option);
                    });
                    filiereSelect.disabled = false;
                }
            });

            // 2. Quand on change de filière ou de niveau, on met à jour les classes
            function updateClasses() {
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
                        classeSelect.appendChild(option);
                    });
                    classeSelect.disabled = false;
                } else {
                    classeSelect.innerHTML = '<option value="">Aucune classe trouvée pour ce niveau</option>';
                }
            }

            filiereSelect.addEventListener('change', updateClasses);
            niveauSelect.addEventListener('change', updateClasses);
        });
    </script>
</x-app-layout>