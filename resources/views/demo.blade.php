@extends('layouts.public')
@section('titre', 'Démonstration')

@section('contenu')
    <h1>Essayer la démo</h1>
    <p>Choisis un rôle pour te connecter automatiquement. Les données sont fictives.</p>

    <div class="alerte alerte-info" role="note">
        <strong>Désactivé en démonstration :</strong>
        {{ mb_strtolower(implode(', ', config('demo.actions_bloquees'))) }}.
        Ces actions pourraient casser la démo des autres visiteurs.
    </div>

    <div class="etapes">
        @foreach ($comptes as $role => $compte)
            <div class="carte">
                <h2>{{ $compte['libelle'] }}</h2>
                <p>{{ $compte['description'] }}</p>
                <form action="{{ route('demo.connecter', $role) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-bloc">Entrer comme {{ strtolower($compte['libelle']) }}</button>
                </form>
            </div>
        @endforeach
    </div>

    <p><a href="{{ route('accueil') }}">Retour à l'accueil</a></p>
@endsection
