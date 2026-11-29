{{--
    Mot de passe oublié — demande d'envoi du lien de réinitialisation.

    ⚠️ LOGIQUE INTACTE : route('password.email'), @csrf, name="email",
    old('email'), erreurs de validation, session('status') (affiché par la coquille).
    Aucune nouvelle route, aucun nouveau champ.
--}}
<x-auth-shell
    page-title="Mot de passe oublié"
    heading="Mot de passe oublié"
    intro="Indiquez l'adresse e-mail associée à votre compte : nous vous enverrons un lien qui vous permettra de choisir un nouveau mot de passe.">

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="auth-field">
            <label class="auth-label" for="email">Adresse e-mail</label>

            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="votre@email.com"
                   required
                   autofocus
                   autocomplete="username"
                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                   @if ($errors->has('email')) aria-describedby="email-error" @endif>

            @error('email')
                <p class="auth-field-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-submit">Envoyer le lien de réinitialisation</button>
    </form>

    {{-- Retour à la connexion --}}
    <a class="auth-back" href="{{ route('login') }}">&larr; Retour à la connexion</a>

</x-auth-shell>
