@extends('layouts.menu')
@section('titre', 'Ajout d\'un produit')

@section('contenu')
    <h1>Nouveau produit</h1>
    <form action="{{ route('produits.store') }}" method="POST" class="formulaire" novalidate>
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')
        @csrf
        @include('produits._form')
        <div class="formulaire-actions">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
