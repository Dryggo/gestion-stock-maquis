@extends('layouts.menu')
@section('titre', 'Nouveau mouvement')

@section('contenu')
    <h1>Nouveau mouvement</h1>

    <form action="{{ route('mouvements.store') }}" method="POST" class="formulaire" novalidate>
        @csrf

        <div class="champ">
            <label for="type">Type de mouvement</label>
            <select name="type" id="type" class="@error('type') invalide @enderror" required>
                <option value="entree" @selected(old('type', request('type')) === 'entree')>Entrée (réception, achat)</option>
                <option value="sortie" @selected(old('type', request('type')) === 'sortie')>Sortie (vente, casse)</option>
            </select>
            @error('type')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="champ">
            <label for="produit_id">Produit</label>
            <select name="produit_id" id="produit_id" class="@error('produit_id') invalide @enderror" required>
                <option value="" disabled @selected(old('produit_id', request('produit')) === null)>
                    Choisir un produit
                </option>
                @foreach ($produits as $produit)
                    <option value="{{ $produit->id }}" @selected(old('produit_id', request('produit')) == $produit->id)>
                        {{ $produit->nom }} (stock : {{ $produit->stock }})
                    </option>
                @endforeach
            </select>
            @error('produit_id')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="champ">
            <label for="quantite">Quantité</label>
            <input type="number" id="quantite" name="quantite" min="1" step="1" placeholder="Ex. 3"
                value="{{ old('quantite') }}" class="@error('quantite') invalide @enderror" required>
            @error('quantite')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="champ">
            <label for="motif">Motif (facultatif)</label>
            <input type="text" id="motif" name="motif" maxlength="255" placeholder="Ex. Vente, casse"
                value="{{ old('motif') }}" class="@error('motif') invalide @enderror">
            @error('motif')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="formulaire-actions">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondaire">Annuler</a>
        </div>
    </form>
@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/tom-select/tom-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/select-recherche.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/vendor/tom-select/tom-select.complete.min.js') }}"></script>
    <script>
        new TomSelect('#produit_id', {
            plugins: ['dropdown_input'],
            placeholder: 'Rechercher un produit…',
            maxOptions: null,
        });
    </script>
@endpush
