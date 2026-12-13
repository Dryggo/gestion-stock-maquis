@extends('layouts.menu')
@section('titre', 'Les mouvements')
@section('contenu')

    <form method="GET" action="{{ route('mouvements.index') }}" class="filtres">
        <div class="champ">
            <label for="type">Type</label>
            <select name="type" id="type">
                <option value="">Tous</option>
                <option value="entree" @selected(request('type') === 'entree')>Entrées</option>
                <option value="sortie" @selected(request('type') === 'sortie')>Sorties</option>
            </select>
        </div>

        <div class="champ">
            <label for="produit_id">Produit</label>
            <select name="produit_id" id="produit_id">
                <option value="">Tous les produits</option>
                @foreach ($produits as $produit)
                    <option value="{{ $produit->id }}" @selected(request('produit_id') == $produit->id)>
                        {{ $produit->nom }}
                    </option>
                @endforeach
            </select>

        </div>

        <div class="champ">
            <label for="du">Du</label>
            <input type="date" id="du" name="du" value="{{ request('du') }}">
        </div>

        <div class="champ">
            <label for="au">Au</label>
            <input type="date" id="au" name="au" value="{{ request('au') }}">
            @error('au')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="formulaire-actions">
            <button type="submit" class="btn">Filtrer</button>
            <a href="{{ route('mouvements.index') }}" class="btn btn-secondaire">Réinitialiser</a>
        </div>
    </form>

    <section class="carte">
        <h2>Historique des mouvements</h2>


        @include('mouvements._tableau', ['afficherProduit' => true])
    </section>

@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/historique.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendor/tom-select/tom-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/select-recherche.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/vendor/tom-select/tom-select.complete.min.js') }}"></script>
    <script>
        new TomSelect('#produit_id', {
            plugins: ['dropdown_input'],
            allowEmptyOption: true,
            // placeholder: 'Rechercher un produit…',

            maxOptions: null,
        });
    </script>
@endpush
