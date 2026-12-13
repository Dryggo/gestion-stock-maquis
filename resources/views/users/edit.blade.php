@extends('layouts.menu')
@section('titre', 'Modification d\'un utilisateur')

@section('contenu')
    <h1>Modification du user: {{ $user->name }}</h1>
    <form action="{{ route('users.update', $user) }}" method="POST" class="formulaire">
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')

        @csrf
        @method('PUT')
        @include('users._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Modifier</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
