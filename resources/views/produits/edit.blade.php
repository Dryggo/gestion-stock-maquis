@extends('layouts.menu')
@section('titre', 'Modification d\'un produit')

@section('contenu')
    <h1>Modification du produit: {{ $produit->nom }}</h1>
    <form action="{{ route('produits.update', $produit) }}" method="POST" class="formulaire">
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')

        @csrf
        @method('PUT')
        @include('produits._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Modifier</button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
