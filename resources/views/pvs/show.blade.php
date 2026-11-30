@extends('layout')

@section('title', 'PV ' . $pv->reference . ' - ENEAM')
@section('heading', 'Procès-Verbal : ' . $pv->reference)
@section('subheading', 'Fiche détaillée, consultation du document et transcription OCR')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- BARRE SUPERIEURE DE NAVIGATION --}}
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <a href="{{ route('pvs.index') }}" class="btn-sec">
            <svg class="i" aria-hidden="true"><use href="#arrow-left"/></svg>
            <span>Retour à la liste des PV</span>
        </a>

        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ Storage::url($pv->fichier_path) }}" target="_blank" class="btn-sec" title="Ouvrir dans un nouvel onglet">
                <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                <span>Nouvel onglet</span>
            </a>
            <a href="{{ Storage::url($pv->fichier_path) }}" download class="btn-pri" title="Télécharger le fichier PDF">
                <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                <span>Télécharger</span>
            </a>
        </div>
    </div>

    {{-- ALERTES EVENTUELLES --}}
    @if(session('success'))
        <div class="alert-custom alert-success">
            <svg class="i" style="color: #10b981;" aria-hidden="true"><use href="#check-circle"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ===== CARTOUCHE D'INFORMATIONS ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Informations académiques</h2>
                <p class="card-box-subtitle">Détails de classification et contexte d'évaluation</p>
            </div>
            <span class="badge-pill" style="font-family: monospace; font-size: 13px; background: var(--soft); color: var(--pri);">
                {{ $pv->reference }}
            </span>
        </div>

        <div class="card-box-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                
                {{-- Département --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#building"/></svg>
                        <span>Département</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->filiere?->departement?->nom ?? 'Non spécifié' }}
                    </p>
                </div>

                {{-- Filière --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#layers"/></svg>
                        <span>Filière</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->filiere?->nom ?? 'Non spécifiée' }}
                    </p>
                </div>

                {{-- Niveau --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#cap"/></svg>
                        <span>Niveau</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->niveau?->code ?? 'N/A' }} 
                        @if($pv->niveau?->nom)
                            <span style="font-size: 12px; font-weight: normal; color: var(--mut);">({{ $pv->niveau->nom }})</span>
                        @endif
                    </p>
                </div>

                {{-- Classe --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#users"/></svg>
                        <span>Classe</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->classe?->nom ?? 'Non renseignée' }}
                    </p>
                </div>

                {{-- Année Académique --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#calendar"/></svg>
                        <span>Année Académique</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->anneeAcademique?->libelle ?? 'N/A' }}
                    </p>
                </div>

                {{-- Date de Délibération --}}
                <div style="padding: 12px 16px; background: #fafbfc; border: 1px solid var(--bd); border-radius: 12px;">
                    <p style="font-size: 11px; text-transform: uppercase; font-weight: 600; color: var(--mut); margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <svg class="i" style="width: 14px; height: 14px; color: var(--pri2);" aria-hidden="true"><use href="#clock"/></svg>
                        <span>Date de Délibération</span>
                    </p>
                    <p style="font-weight: 600; color: var(--fg); font-size: 14px;">
                        {{ $pv->date_deliberation ? \Carbon\Carbon::parse($pv->date_deliberation)->format('d/m/Y') : 'Non renseignée' }}
                    </p>
                </div>

            </div>
        </div>
    </div>



    {{-- ===== VISIONNEUSE PDF ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Document original (PDF)</h2>
                <p class="card-box-subtitle">Consultation intégrée du procès-verbal</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ Storage::url($pv->fichier_path) }}" target="_blank" class="btn-sec" style="font-size: 13px;">
                    <svg class="i" aria-hidden="true"><use href="#file"/></svg>
                    <span>Ouvrir en plein écran</span>
                </a>
                <a href="{{ Storage::url($pv->fichier_path) }}" download class="btn-sec" style="font-size: 13px;">
                    <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                    <span>Télécharger</span>
                </a>
            </div>
        </div>

        <div class="card-box-body" style="padding: 0;">
            <div style="width: 100%; height: 680px; background: #525659; overflow: hidden;">
                <iframe src="{{ Storage::url($pv->fichier_path) }}#toolbar=0&navpanes=0&scrollbar=0" style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
            <div style="padding: 12px 20px; background: #fafbfc; border-top: 1px solid var(--bd); text-align: center;">
                <p style="font-size: 12px; color: var(--mut); margin: 0;">
                    Aperçu interactif sécurisé en lecture seule. Pour annoter ou imprimer, utilisez le bouton d'ouverture dans un nouvel onglet.
                </p>
            </div>
        </div>
    </div>

        {{-- ===== SECTION OCR & MATRICULES ===== --}}
    <div class="card-box">
        <div class="card-box-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
                    <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#search"/></svg>
                </div>
                <div>
                    <h2 class="card-box-title">Transcription & Indexation OCR</h2>
                    <p class="card-box-subtitle">Détection optique des matricules d'étudiants dans le document</p>
                </div>
            </div>

            <div>
                @if($pv->ocr && $pv->ocr->statut === 'termine')
                    <span class="badge-status badge-active">OCR Terminé</span>
                @elseif($pv->ocr && $pv->ocr->statut === 'en_attente')
                    <span class="badge-status" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">OCR En attente</span>
                @elseif($pv->ocr && $pv->ocr->statut === 'en_cours')
                    <span class="badge-status" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">OCR En cours</span>
                @elseif($pv->ocr && $pv->ocr->statut === 'echoue')
                    <span class="badge-status" style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">OCR Échoué</span>
                @else
                    <span class="badge-status badge-inactive">OCR Non lancé</span>
                @endif
            </div>
        </div>

        <div class="card-box-body">
            
            {{-- CAS 0 : En attente de traitement par la file d'attente --}}
            @if($pv->ocr && $pv->ocr->statut === 'en_attente')
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 12px; display: flex; align-items: flex-start; gap: 14px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #dbeafe; color: #1d4ed8; display: grid; place-items: center; flex: none;">
                        <svg class="i" aria-hidden="true"><use href="#clock"/></svg>
                    </div>
                    <div>
                        <p style="color: #1e40af; font-weight: 600; font-size: 15px; margin-bottom: 4px;">
                            Transcription en file d'attente
                        </p>
                        <p style="color: #1d4ed8; font-size: 13px; margin-bottom: 10px;">
                            La tâche est enregistrée. Elle démarre dès qu'un worker de file d'attente tourne
                            (<code>php artisan queue:work</code> ou <code>composer run dev</code>), puis cette page affichera les matricules extraits.
                        </p>
                        <a href="{{ route('pvs.show', $pv) }}" class="btn-sec" style="font-size: 12px; padding: 6px 12px;">
                            <svg class="i" style="width: 14px; height: 14px;" aria-hidden="true"><use href="#activity"/></svg>
                            <span>Actualiser le statut</span>
                        </a>
                    </div>
                </div>

            {{-- CAS 1 : Traitement en cours --}}
            @elseif($pv->ocr && $pv->ocr->statut === 'en_cours')
                <div style="background: #fffbeb; border: 1px solid #fde68a; padding: 20px; border-radius: 12px; display: flex; align-items: flex-start; gap: 14px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #fef3c7; color: #d97706; display: grid; place-items: center; flex: none;">
                        <svg class="i" aria-hidden="true"><use href="#clock"/></svg>
                    </div>
                    <div>
                        <p style="color: #92400e; font-weight: 600; font-size: 15px; margin-bottom: 4px;">
                            Traitement OCR en cours d'exécution...
                        </p>
                        <p style="color: #b45309; font-size: 13px;">
                            Le job de transcription analyse actuellement les pages du document. Veuillez actualiser la page dans quelques instants pour consulter les matricules extraits.
                        </p>
                    </div>
                </div>

            {{-- CAS 2 : Traitement terminé avec succès --}}
            @elseif($pv->ocr && $pv->ocr->statut === 'termine')
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 20px; border-radius: 12px; margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; border-radius: 10px; background: #d1fae5; color: #059669; display: grid; place-items: center; flex: none;">
                                <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                            </div>
                            <div>
                                <p style="font-weight: 600; color: #065f46; font-size: 15px; margin: 0;">
                                    Transcription réussie !
                                </p>
                                @php
                                    $total = $pv->ocr->matricules->count();
                                    $reconnus = $pv->ocr->matricules->whereNotNull('etudiant_id')->count();
                                    $aVerifier = $total - $reconnus;
                                @endphp
                                <p style="font-size: 13px; color: #047857; margin: 0;">
                                    <strong>{{ $total }}</strong> matricule{{ $total > 1 ? 's' : '' }} détecté{{ $total > 1 ? 's' : '' }}
                                    @if($reconnus > 0)
                                        · <strong>{{ $reconnus }}</strong> vérifié{{ $reconnus > 1 ? 's' : '' }} au répertoire
                                    @endif
                                    @if($aVerifier > 0)
                                        · <span style="color: #b45309; font-weight: 600;">{{ $aVerifier }} à vérifier</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('pvs.ocr', $pv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-sec" style="font-size: 12px; padding: 6px 12px;">
                                <svg class="i" style="width: 14px; height: 14px;" aria-hidden="true"><use href="#activity"/></svg>
                                <span>Relancer l'analyse</span>
                            </button>
                        </form>
                    </div>

                    @if($pv->ocr->matricules->count() > 0)
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; margin-top: 12px;">
                            @foreach($pv->ocr->matricules->sortByDesc(fn ($m) => $m->etudiant_id !== null) as $matricule)
                                @php $fiabilite = $matricule->confiance !== null ? (int) round($matricule->confiance * 100) : null; @endphp
                                <div style="background: #ffffff; padding: 8px 12px; border: 1px solid {{ $matricule->etudiant ? '#cbd5e1' : '#fde68a' }}; border-radius: 8px; text-align: center; box-shadow: 0 1px 2px rgba(0,0,0,.03);">
                                    <div style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--pri);">
                                        {{ $matricule->matricule }}
                                        @if($fiabilite !== null)
                                            <span title="Indice de confiance du rapprochement" style="font-size: 10px; font-weight: 500; color: {{ $fiabilite >= 100 ? '#047857' : ($fiabilite >= 80 ? '#b45309' : '#991b1b') }};">{{ $fiabilite }} %</span>
                                        @endif
                                    </div>
                                    @if($matricule->etudiant)
                                        <div style="font-size: 11px; color: #047857; margin-top: 2px;">
                                            {{ $matricule->etudiant->nomComplet() }}
                                        </div>
                                    @else
                                        <div style="font-size: 11px; color: #b45309; margin-top: 2px;">Non répertorié</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($pv->ocr->matricules->whereNull('etudiant_id')->count() > 0)
                            <p style="font-size: 12px; color: #92400e; margin: 10px 0 0;">
                                Les matricules « à vérifier » ne sont rattachés à aucun étudiant : ils n'apparaissent ni dans les fiches étudiants ni dans les statistiques.
                            </p>
                        @endif
                    @else
                        <p style="color: #b45309; font-size: 13px; margin: 0;">
                            L'analyse est terminée mais aucun matricule correspondant au format attendu n'a pu être extrait.
                        </p>
                    @endif
                </div>

            {{-- CAS 3 : Traitement échoué --}}
            @elseif($pv->ocr && $pv->ocr->statut === 'echoue')
                <div style="background: #fef2f2; border: 1px solid #fecaca; padding: 20px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #fee2e2; color: #dc2626; display: grid; place-items: center; flex: none;">
                            <svg class="i" aria-hidden="true"><use href="#shield"/></svg>
                        </div>
                        <div>
                            <p style="color: #991b1b; font-weight: 600; font-size: 14px; margin: 0;">
                                La transcription OCR a rencontré une erreur.
                            </p>
                            <p style="color: #b91c1c; font-size: 12px; margin-top: 2px;">
                                Assurez-vous que Ghostscript et Tesseract sont correctement configurés sur le serveur.
                            </p>
                        </div>
                    </div>
                    <form action="{{ route('pvs.ocr', $pv) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-pri" style="background: #dc2626;">
                            <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
                            <span>Réessayer la transcription</span>
                        </button>
                    </form>
                </div>

            {{-- CAS 4 : Aucun traitement lancé --}}
            @else
                <div style="padding: 24px; text-align: center; background: #fafbfc; border: 1.5px dashed var(--bd); border-radius: 12px;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: var(--soft); color: var(--pri); display: grid; place-items: center; margin: 0 auto 12px auto;">
                        <svg class="i" style="width: 24px; height: 24px;" aria-hidden="true"><use href="#search"/></svg>
                    </div>
                    <h3 style="font-size: 15px; font-weight: 600; color: var(--fg); margin-bottom: 4px;">
                        Aucune transcription n'a encore été effectuée
                    </h3>
                    <p style="font-size: 13px; color: var(--mut); max-width: 480px; margin: 0 auto 16px auto;">
                        Lancez l'OCR pour extraire automatiquement la liste des numéros matricules présents dans les délibérations de ce PV.
                    </p>
                    <form action="{{ route('pvs.ocr', $pv) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-pri">
                            <svg class="i" aria-hidden="true"><use href="#activity"/></svg>
                            <span>Lancer la transcription</span>
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>

    {{-- ===== ZONE DE DANGER : SUPPRESSION (ADMIN UNIQUEMENT) ===== --}}
    @if(auth()->user()?->role?->code === 'admin')
        <div class="card-box" style="border-color: #fecaca; background: #fffdfd;">
            <div class="card-box-body" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h3 style="font-size: 15px; font-weight: 600; color: #991b1b; margin-bottom: 2px;">
                        Suppression du Procès-Verbal
                    </h3>
                    <p style="font-size: 13px; color: #b91c1c; margin: 0;">
                        Cette action retirera ce PV de la liste publique et archivera l'enregistrement.
                    </p>
                </div>

                <form action="{{ route('pvs.destroy', $pv) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce PV ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-pri" style="background: #dc2626; border-color: #dc2626;">
                        <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                        <span>Supprimer ce PV</span>
                    </button>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection
