{{--
    Vérification de l'adresse e-mail.

    ⚠️ LOGIQUE INTACTE : deux formulaires conservés à l'identique —
    route('verification.send') (renvoi, @csrf) et route('logout') (@csrf).
    Le message de statut 'verification-link-sent' reste affiché.
--}}
<x-auth-shell
    page-title="Vérification de l'e-mail"
    heading="Vérifiez votre e-mail"
    intro="Un lien de vérification a été envoyé à votre adresse e-mail. Cliquez dessus pour activer votre compte. Vous ne l'avez pas reçu ? Demandez un nouvel envoi.">

    @if (session('status') == 'verification-link-sent')
        <div class="auth-status" role="status">
            <span>Un nouveau lien de vérification vient d'être envoyé à l'adresse associée à votre compte.</span>
        </div>
    @endif

    <div class="auth-stack">

        {{-- Renvoyer l'e-mail de vérification --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="auth-submit">Renvoyer l'e-mail de vérification</button>
        </form>

        {{-- Se déconnecter --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="auth-ghost">Se déconnecter</button>
        </form>

    </div>

</x-auth-shell>
