{{--
    Confirmation de mot de passe (zone sécurisée).

    ⚠️ LOGIQUE INTACTE : route('password.confirm'), @csrf, name="password",
    required, autocomplete="current-password", erreurs conservées.
--}}
<x-auth-shell
    page-title="Confirmer le mot de passe"
    heading="Confirmation requise"
    intro="Zone sécurisée : confirmez votre mot de passe pour continuer.">

    <form method="POST" action="{{ route('password.confirm') }}" novalidate>
        @csrf

        <div class="auth-field">
            <label class="auth-label" for="password">Mot de passe</label>

            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autofocus
                   autocomplete="current-password"
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   @if ($errors->has('password')) aria-describedby="password-error" @endif>

            @error('password')
                <p class="auth-field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-submit">Confirmer</button>
    </form>

    <a class="auth-back" href="{{ route('dashboard') }}">&larr; Retour au tableau de bord</a>

</x-auth-shell>
