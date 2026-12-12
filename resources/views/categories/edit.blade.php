@extends('layouts.menu')
@section('titre', 'Modification d\'une catégorie')

@section('contenu')
    <h1>Modification de la catégorie: {{ $categorie->nom }}</h1>
    <form action="{{ route('categories.update', $categorie) }}" method="POST" class="formulaire">

        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')

        @csrf
        @method('PUT')
        @include('categories._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Modifier</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
