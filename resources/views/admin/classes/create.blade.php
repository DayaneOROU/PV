@extends('layout')

@section('title', 'Nouvelle Classe - ENEAM')
@section('heading', 'Nouvelle Classe')
@section('subheading', 'Création d\'une cohorte ou groupe d\'étudiants')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Formulaire de création</h2>
                <p class="card-box-subtitle">Associez la classe à sa filière et à son niveau d'études</p>
            </div>
            <a href="{{ route('admin.classes.index') }}" class="btn-sec">
                <svg class="i" aria-hidden="true"><use href="#arrow-left"/></svg>
                <span>Retour à la liste</span>
            </a>
        </div>

        <div class="card-box-body">
            <form action="{{ route('admin.classes.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="nom">Nom de la classe <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}" class="form-control-custom" placeholder="ex: IG1-A, FC2-B, ME1" required autofocus>
                    <small style="color: var(--mut); font-size: 12px; margin-top: 4px; display: block;">Identifiant usuel utilisé pour le groupe ou la division de promotion</small>
                    @error('nom') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="filiere_id">Filière d'appartenance <span style="color: #ef4444;">*</span></label>
                        <select id="filiere_id" name="filiere_id" class="form-control-custom" required>
                            <option value="">-- Sélectionner une filière --</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                                    {{ $filiere->nom }} ({{ $filiere->departement->nom ?? '—' }})
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="niveau_id">Niveau d'études <span style="color: #ef4444;">*</span></label>
                        <select id="niveau_id" name="niveau_id" class="form-control-custom" required>
                            <option value="">-- Sélectionner un niveau --</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}" @selected(old('niveau_id') == $niveau->id)>
                                    {{ $niveau->code }} - {{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('niveau_id') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 32px; padding-top: 20px; border-top: 1px solid var(--bd);">
                    <a href="{{ route('admin.classes.index') }}" class="btn-sec">Annuler</a>
                    <button type="submit" class="btn-pri">
                        <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                        <span>Enregistrer la classe</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
