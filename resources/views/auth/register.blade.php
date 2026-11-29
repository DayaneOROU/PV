{{--
    Inscription (route Breeze conservée, mais aucun lien n'y mène depuis
    l'application : aucune inscription n'est proposée sur la page de connexion).

    ⚠️ LOGIQUE INTACTE : route('register'), @csrf, name="name", name="email",
    name="password", name="password_confirmation", old(), erreurs conservées.
--}}
<x-auth-shell
    page-title="Créer un compte"
    heading="Créer un compte"
    intro="Renseignez vos informations pour créer un compte sur la plateforme.">

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        {{-- Nom --}}
        <div class="auth-field">
            <label class="auth-label" for="name">Nom complet</label>

            <input id="name"
                   class="auth-input"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                   @if ($errors->has('name')) aria-describedby="name-error" @endif>

            @error('name')
                <p class="auth-field-error" id="name-error">{{ $message }}</p>
            @enderror
        </div>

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
                   autocomplete="new-password"
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   @if ($errors->has('password')) aria-describedby="password-error" @endif>

            @error('password')
                <p class="auth-field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirmation --}}
        <div class="auth-field">
            <label class="auth-label" for="password_confirmation">Confirmer le mot de passe</label>

            <input id="password_confirmation"
                   class="auth-input"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                   @if ($errors->has('password_confirmation')) aria-describedby="password-confirmation-error" @endif>

            @error('password_confirmation')
                <p class="auth-field-error" id="password-confirmation-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-submit">Créer le compte</button>
    </form>

    <a class="auth-back" href="{{ route('login') }}">&larr; Retour à la connexion</a>

</x-auth-shell>
