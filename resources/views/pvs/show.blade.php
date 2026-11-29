<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 1.5rem; font-weight: bold;">
            Détails du PV : {{ $pv->reference }}
        </h2>
    </x-slot>

    <div style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        <div style="margin-bottom: 1rem;">
            <a href="{{ route('pvs.index') }}" style="color: #3b82f6; text-decoration: none; font-weight: bold;">
                ← Retour à la liste des PV
            </a>
        </div>
        <!-- Cartouche d'informations -->
        <!-- Cartouche d'informations -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 1rem;">
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Département</p>
                    <p style="font-weight: bold;">{{ $pv->filiere?->departement?->nom ?? 'N/A' }}</p>
                </div>
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Filière</p>
                    <p style="font-weight: bold;">{{ $pv->filiere?->nom ?? 'N/A' }}</p>
                </div>
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Niveau</p>
                    <p style="font-weight: bold;">{{ $pv->niveau?->code ?? 'N/A' }}</p>
                </div>
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Classe</p>
                    <p style="font-weight: bold;">{{ $pv->classe?->nom ?? 'N/A' }}</p>
                </div>
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Année</p>
                    <p style="font-weight: bold;">{{ $pv->anneeAcademique?->libelle ?? 'N/A' }}</p>
                </div>
                <div>
                    <p style="color: gray; font-size: 0.9rem;">Date délibération</p>
                    <p style="font-weight: bold;">{{ $pv->date_deliberation ?? 'Non renseignée' }}</p>
                </div>
            </div>
        </div>

        <!-- Visionneuse PDF -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1.2rem; font-weight: bold;">Aperçu du document</h3>
                <div>
                    <!-- On peut toujours télécharger ou ouvrir en grand -->
                    <a href="{{ Storage::url($pv->fichier_path) }}" target="_blank" style="padding: 0.5rem 1rem; background: #10b981; color: white; text-decoration: none; border-radius: 4px; margin-right: 10px;">
                        Ouvrir dans un nouvel onglet
                    </a>
                    <a href="{{ Storage::url($pv->fichier_path) }}" download style="padding: 0.5rem 1rem; background: #6b7280; color: white; text-decoration: none; border-radius: 4px;">
                        Télécharger
                    </a>
                </div>
            </div>
            
            <!-- La visionneuse propre -->
            <!-- #toolbar=0&navpanes=0&scrollbar=0 masque les outils, le panneau latéral et la barre de défilement -->
            <div style="width: 100%; height: 600px; border: 1px solid #ccc; border-radius: 4px; overflow: hidden; background: #525659;">
                <iframe src="{{ Storage::url($pv->fichier_path) }}#toolbar=0&navpanes=0&scrollbar=0" style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
            <p style="text-align: center; color: gray; font-size: 0.8rem; margin-top: 0.5rem;">
                (Aperçu en lecture seule. Pour plus d'options, utilisez le bouton "Ouvrir dans un nouvel onglet").
            </p>
        </div>

        <!-- Section OCR -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h3 style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem;">Transcription OCR</h3>
            
            {{-- CAS 1 : Le traitement est en cours --}}
            @if($pv->ocr && $pv->ocr->statut === 'en_cours')
                <div style="background: #fffbeb; border: 1px solid #f59e0b; padding: 1rem; border-radius: 4px;">
                    <p style="color: #b45309; font-weight: bold; margin: 0;">
                        ⏳ Traitement en cours... 
                    </p>
                    <p style="color: #b45309; font-size: 0.9rem; margin-top: 0.5rem;">
                        Le document est en train d'être analysé. Actualisez la page dans quelques instants.
                    </p>
                </div>

            {{-- CAS 2 : Le traitement est terminé --}}
            @elseif($pv->ocr && $pv->ocr->statut === 'termine')
                <div style="background: #ecfdf5; border: 1px solid #10b981; padding: 1rem; border-radius: 4px;">
                    <p style="color: #047857; font-weight: bold; margin: 0 0 1rem 0;">
                        ✅ Transcription terminée ! ({{ $pv->ocr->matricules->count() }} matricules détectés)
                    </p>
                    
                    @if($pv->ocr->matricules->count() > 0)
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">
                            @foreach($pv->ocr->matricules as $matricule)
                                <div style="background: white; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 4px; font-family: monospace; text-align: center;">
                                    {{ $matricule->matricule }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="color: #b45309;">Aucun matricule n'a pu être extrait du document.</p>
                    @endif
                </div>

            {{-- CAS 3 : Echec du traitement --}}
            @elseif($pv->ocr && $pv->ocr->statut === 'echoue')
                <div style="background: #fef2f2; border: 1px solid #ef4444; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <p style="color: #b91c1c; font-weight: bold; margin: 0;">
                        ❌ La transcription a échoué.
                    </p>
                </div>
                <form action="{{ route('pvs.ocr', $pv) }}" method="POST">
                    @csrf
                    <button type="submit" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Réessayer la transcription
                    </button>
                </form>

            {{-- CAS 4 : Aucun traitement lancé --}}
            @else
                <p style="color: gray; margin-bottom: 1rem;">Lancez l'OCR pour extraire les matricules automatiquement.</p>
                <form action="{{ route('pvs.ocr', $pv) }}" method="POST">
                    @csrf
                    <button type="submit" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Lancer la transcription
                    </button>
                </form>
            @endif
        </div>

        <!-- Bouton de suppression (Admin uniquement) -->
        @if(auth()->user()->role->code === 'admin')
        <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end;">
            <form action="{{ route('pvs.destroy', $pv) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce PV ? Cette action le retirera de la liste.');">
                @csrf
                @method('DELETE')
                <button type="submit" style="background-color: #ef4444; color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer ce PV
                </button>
            </form>
        </div>
        @endif

    </div>
</x-app-layout>