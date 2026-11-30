{{--
    Coquille commune à toutes les pages d'authentification.
    Reproduit la page de connexion officielle ENEAM :
      - moitié gauche : photo + voile bleu + bloc institutionnel
      - moitié droite : contenu (slot) centré verticalement, largeur max 560 px
    Utilisée par : login, forgot-password, reset-password, confirm-password,
    verify-email, register.  CSS : public/css/auth.css

    Props :
      pageTitle  : titre de l'onglet
      heading    : titre principal affiché (ex. « Connexion »)
      intro      : texte explicatif optionnel sous le titre
--}}
@props([
    'pageTitle' => 'ENEAM',
    'heading' => 'Connexion',
    'intro' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — ENEAM</title>

    {{-- Typographie Poppins (Google Fonts) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    {{-- Favicon (comme le reste de l'application) --}}
    <link rel="icon" type="image/png" href="{{ asset('eneam.webp') }}">

    {{-- Styles communs aux pages d'authentification --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

<div class="auth-shell">

    {{-- ===================== MOITIÉ GAUCHE : photo + voile bleu ===================== --}}
    <section class="auth-visual"
             style="background-image: url('{{ asset('images/login-bg.jpg') }}');"
             aria-hidden="true">
        <div class="auth-veil"></div>

        <div class="auth-visual-content">
            <p class="auth-visual-title">
                Ecole Nationale d'Economie Appliquée et de Management (ENEAM)
            </p>

            {{-- Fin trait blanc sous le titre --}}
            <hr class="auth-visual-rule">

            <p class="auth-visual-tagline">Plateforme de gestion</p>
            <p class="auth-visual-copyright">&copy; ENEAM 2026 - Tous droits réservés</p>
        </div>
    </section>

    {{-- ===================== MOITIÉ DROITE : contenu de la page ===================== --}}
    <main class="auth-panel">
        <div class="auth-form-wrap">

            <h1 class="auth-title">{{ $heading }}</h1>

            {{-- Texte explicatif de la page --}}
            @if ($intro)
                <p class="auth-intro">{{ $intro }}</p>
            @endif

            {{-- Statut de session (ex. lien de réinitialisation envoyé) --}}
            @if (session('status'))
                <div class="auth-status" role="status">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Erreurs de validation non rattachées à un champ précis --}}
            @if ($errors->any() && ! $errors->has('email') && ! $errors->has('password') && ! $errors->has('name') && ! $errors->has('password_confirmation'))
                <div class="auth-alert" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}

        </div>
    </main>

</div>

</body>
</html>
