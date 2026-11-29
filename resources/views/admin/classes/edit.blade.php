@extends('layout')

@section('title', 'Modifier la Classe - ENEAM')
@section('heading', 'Modifier la Classe : ' . $classe->nom)
@section('subheading', 'Mise à jour des informations de rattachement')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="card-box">
        <div class="card-box-header">
            <div>
                <h2 class="card-box-title">Formulaire de modification</h2>
                <p class="card-box-subtitle">Modifiez le libellé, la filière ou le niveau</p>
            </div>
            <a href="{{ route('admin.classes.index') }}" class="btn-sec">
                <svg class="i" aria-hidden="true"><use href="#arrow-left"/></svg>
                <span>Retour à la liste</span>
            </a>
        </div>

        <div class="card-box-body">
            <form action="{{ route('admin.classes.update', $classe) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="nom">Nom de la classe <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $classe->nom) }}" class="form-control-custom" required autofocus>
                    @error('nom') <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="filiere_id">Filière d'appartenance <span style="color: #ef4444;">*</span></label>
                        <select id="filiere_id" name="filiere_id" class="form-control-custom" required>
                            <option value="">-- Sélectionner une filière --</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" @selected(old('filiere_id', $classe->filiere_id) == $filiere->id)>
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
                                <option value="{{ $niveau->id }}" @selected(old('niveau_id', $classe->niveau_id) == $niveau->id)>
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
                        <span>Enregistrer les modifications</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
