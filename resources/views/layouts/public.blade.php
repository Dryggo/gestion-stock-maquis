<!DOCTYPE html>
<html lang="fr">

<head>
    @include('partials.head-base')
    <title>@yield('titre') - Stock Maquis</title>
    <link rel="stylesheet" href="{{ asset('assets/css/layout/page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/alertes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/cartes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages/accueil.css') }}">
</head>

<body>
    <header class="entete-public">
        <a href="{{ route('accueil') }}" class="entete-public-logo">Stock Maquis</a>
        <a href="{{ route('login') }}" class="btn  btn-petit">Se connecter</a>
    </header>

    <main class="contenu">
        @if (session('erreur'))
            <div class="alerte alerte-erreur" role="alert">{{ session('erreur') }}</div>
        @endif

        @yield('contenu')
    </main>
</body>

</html>
