{{--
    Réinitialisation du mot de passe (arrivée depuis le lien reçu par e-mail).

    ⚠️ LOGIQUE INTACTE : route('password.store'), @csrf, champ caché "token"
    ($request->route('token')), name="email", name="password",
    name="password_confirmation", old('email', $request->email), erreurs conservées.
--}}
<x-auth-shell
    page-title="Nouveau mot de passe"
    heading="Nouveau mot de passe"
    intro="Choisissez un nouveau mot de passe pour votre compte, puis confirmez-le.">

    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf

        {{-- Jeton de réinitialisation (inchangé) --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Adresse e-mail --}}
        <div class="auth-field">
            <label class="auth-label" for="email">Adresse e-mail</label>

            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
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

        {{-- Nouveau mot de passe --}}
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

        <button type="submit" class="auth-submit">Réinitialiser le mot de passe</button>
    </form>

    <a class="auth-back" href="{{ route('login') }}">&larr; Retour à la connexion</a>

</x-auth-shell>
