<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('titre', 'Gestion des stocks maquis')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/base/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base/typographie.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/layout/page.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/layout/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/boutons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/alertes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/formulaires.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/tableaux.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/badges.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/cartes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/actions-flottantes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/confirmation.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/liste-infos.css') }}">
    @stack('styles')
</head>

<body>
    <nav class="menu">
        <input type="checkbox" id="menu-case" class="menu-case">

        <div class="menu-barre">
            <a href="{{ route('accueil') }}" class="menu-logo">Stock Maquis</a>
            <label for="menu-case" class="menu-bouton" aria-label="Ouvrir le menu">☰</label>
        </div>

        <ul class="menu-liens">
            {{-- @if (in_array(auth()->user()->role, ['gerant', 'admin']))
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'actif' : '' }}">Tableau de bord</a>
                </li>
            @endif --}}

            <li>
                <a href="{{ route('produits.index') }}"
                    class="{{ request()->routeIs('produits.*') ? 'actif' : '' }}">Produits</a>
            </li>

            {{-- <li>
                <a href="{{ route('mouvements.create') }}"
                    class="{{ request()->routeIs('mouvements.create') ? 'actif' : '' }}">Nouveau mouvement</a>
            </li>
            <li>
                <a href="{{ route('mouvements.index') }}"
                    class="{{ request()->routeIs('mouvements.index') ? 'actif' : '' }}">Historique</a>
            </li> --}}

            {{-- @if (in_array(auth()->user()->role, ['gerant', 'admin'])) --}}
            <li>
                <a href="{{ route('categories.index') }}"
                    class="{{ request()->routeIs('categories.*') ? 'actif' : '' }}">Catégories</a>
            </li>
            {{-- @endif --}}
            {{--
            @if (auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('users.index') }}"
                        class="{{ request()->routeIs('users.*') ? 'actif' : '' }}">Utilisateurs</a>
                </li>
            @endif

            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            </li> --}}
        </ul>
    </nav>
    <main class="contenu">
        @if (session('succes'))
            <div class="alerte alerte-succes" role="status">{{ session('succes') }}</div>
        @endif

        @if (session('erreur'))
            <div class="alerte alerte-erreur" role="alert">{{ session('erreur') }}</div>
        @endif

        @yield('contenu')
    </main>
    {{-- @auth --}}
    @include('partials.actions-flottantes')
    {{-- @endauth --}}
</body>

</html>
