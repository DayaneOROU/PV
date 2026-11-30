@php
    $pwdOpen = $errors->updatePassword->any() || session('status') === 'password-updated';
@endphp

<div class="card-box">
    <div class="card-box-header">
        <div>
            <h2 class="card-box-title">Mot de passe</h2>
            <p class="card-box-subtitle">Utilisez un mot de passe long et difficile à deviner</p>
        </div>

        <button type="button" class="prof-toggle"
                data-prof-toggle="panneau-mdp"
                data-label-closed="Changer"
                data-label-open="Fermer"
                aria-controls="panneau-mdp"
                aria-expanded="{{ $pwdOpen ? 'true' : 'false' }}">Changer</button>
    </div>

    <div class="card-box-body">

        <p class="stat-label">Mot de passe actuel</p>
        <p style="font-size: 14px; margin: 0; letter-spacing: 2px;">••••••••</p>

        <div class="prof-panel" id="panneau-mdp" @if(! $pwdOpen) hidden @endif>

            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                    <label class="form-label" for="current_password">Mot de passe actuel</label>
                    <input id="current_password" name="current_password" type="password" class="form-control-custom"
                           autocomplete="current-password"
                           aria-invalid="{{ $errors->updatePassword->has('current_password') ? 'true' : 'false' }}">
                    @if($errors->updatePassword->has('current_password'))
                        <p class="prof-error">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control-custom"
                           autocomplete="new-password"
                           aria-invalid="{{ $errors->updatePassword->has('password') ? 'true' : 'false' }}">
                    @if($errors->updatePassword->has('password'))
                        <p class="prof-error">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmer le nouveau mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control-custom"
                           autocomplete="new-password">
                    @if($errors->updatePassword->has('password_confirmation'))
                        <p class="prof-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="btn-pri">
                        <svg class="i" aria-hidden="true"><use href="#shield"/></svg>
                        <span>Mettre à jour le mot de passe</span>
                    </button>
                    <button type="button" class="btn-sec" data-prof-close="panneau-mdp">Annuler</button>

                    @if (session('status') === 'password-updated')
                        <span class="badge-status badge-active">Mot de passe mis à jour</span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
