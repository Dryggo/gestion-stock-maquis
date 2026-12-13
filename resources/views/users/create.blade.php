@extends('layouts.menu')
@section('titre', 'Ajout d\'un utilisateur')

@section('contenu')
    <h1>Nouveau user</h1>
    <form action="{{ route('users.store') }}" method="POST" class="formulaire" novalidate>
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')
        @csrf
        @include('users._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
