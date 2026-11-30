@php
    // La section reste ouverte si une erreur de validation la concerne.
    $profOpen = $errors->has('name') || $errors->has('email') || session('status') === 'profile-updated';
@endphp

<div class="card-box">
    <div class="card-box-header">
        <div>
            <h2 class="card-box-title">Informations du profil</h2>
            <p class="card-box-subtitle">Votre nom affiché et votre adresse e-mail de connexion</p>
        </div>

        <button type="button" class="prof-toggle"
                data-prof-toggle="panneau-infos"
                data-label-closed="Modifier"
                data-label-open="Fermer"
                aria-controls="panneau-infos"
                aria-expanded="{{ $profOpen ? 'true' : 'false' }}">Modifier</button>
    </div>

    <div class="card-box-body">

        <div style="display: flex; gap: 28px; flex-wrap: wrap;">
            <div>
                <p class="stat-label">Nom</p>
                <p style="font-size: 14px; margin: 0;">{{ $user->name }}</p>
            </div>
            <div>
                <p class="stat-label">Adresse e-mail</p>
                <p style="font-size: 14px; margin: 0;">{{ $user->email }}</p>
            </div>
        </div>

        <div class="prof-panel" id="panneau-infos" @if(! $profOpen) hidden @endif>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group">
                    <label class="form-label" for="name">Nom complet</label>
                    <input id="name" name="name" type="text" class="form-control-custom"
                           value="{{ old('name', $user->name) }}" required autocomplete="name"
                           aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                    @error('name')
                        <p class="prof-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email" class="form-control-custom"
                           value="{{ old('email', $user->email) }}" required autocomplete="username"
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    @error('email')
                        <p class="prof-error">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="prof-hint">
                            Votre adresse e-mail n'est pas encore vérifiée.
                            <button form="send-verification" class="prof-danger" style="color: var(--pri2); text-decoration: underline;">
                                Renvoyer l'e-mail de vérification
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="prof-hint" style="color: #047857;">
                                Un nouveau lien de vérification vient d'être envoyé.
                            </p>
                        @endif
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="btn-pri">
                        <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                        <span>Enregistrer les modifications</span>
                    </button>
                    <button type="button" class="btn-sec" data-prof-close="panneau-infos">Annuler</button>

                    @if (session('status') === 'profile-updated')
                        <span class="badge-status badge-active">Modifications enregistrées</span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
