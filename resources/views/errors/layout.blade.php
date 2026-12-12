<!DOCTYPE html>
<html lang="fr">

<head>
    @include('partials.head-base')
    <title>@yield('code') - @yield('titre')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/pages/erreur.css') }}">
</head>

<body>
    <div class="page-erreur">
        <p class="page-erreur-code">@yield('code')</p>
        <h1 class="page-erreur-titre">@yield('titre')</h1>
        <p>@yield('message')</p>
        <a href="@yield('lien', route('accueil'))" class="btn">@yield('lien-texte', 'Retour à l\'accueil')</a>
    </div>
</body>

</html>
