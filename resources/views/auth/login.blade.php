
<x-auth-shell page-title="Connexion" heading="Connexion">

    {{-- Statut de session et erreurs globales affichés par la coquille --}}

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        {{-- Adresse e-mail --}}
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

        {{-- Mot de passe --}}
        <div class="auth-field">
            <label class="auth-label" for="password">Mot de passe</label>

            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   @if ($errors->has('password')) aria-describedby="password-error" @endif>

            @error('password')
                <p class="auth-field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Se souvenir de moi (+ lien existant conservé, aucune nouvelle route) --}}
        <div class="auth-row is-split">
            <label class="auth-check" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Se souvenir de moi</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="auth-submit">Se connecter</button>
    </form>

</x-auth-shell>
