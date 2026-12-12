@extends('layouts.menu')
@section('titre', 'Ajout d\'une catégorie')

@section('contenu')
    <h1>Nouvelle catégorie</h1>
    <form action="{{ route('categories.store') }}" method="POST" class="formulaire" novalidate>
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')

        @csrf
        @include('categories._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
