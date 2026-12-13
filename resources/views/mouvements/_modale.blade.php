@php
    $libelles = [
        'entree' => [
            'titre' => 'Entrée de stock',
            'quantite' => 'Quantité reçue',
            'motif' => 'Ex. Livraison fournisseur',
        ],
        'sortie' => ['titre' => 'Sortie de stock', 'quantite' => 'Quantité sortie', 'motif' => 'Ex. Vente, casse'],
    ];
    $texte = $libelles[$type];
    $enErreur = old('type') === $type;
@endphp

<div id="mvt-{{ $type }}" class="confirmation" popover>
    <h2 class="confirmation-titre">{{ $texte['titre'] }}</h2>
    <p>{{ $produit->nom }} · stock actuel : {{ $produit->stock }}</p>

    <form action="{{ route('mouvements.store') }}" method="POST" class="formulaire-modale">
        @csrf
        <input type="hidden" name="produit_id" value="{{ $produit->id }}">
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="champ">
            <label for="quantite-{{ $type }}">{{ $texte['quantite'] }}</label>
            <input type="number" id="quantite-{{ $type }}" name="quantite" min="1" step="1"
                value="{{ $enErreur ? old('quantite') : '' }}" required>
            @if ($enErreur)
                @error('quantite')
                    <small class="erreur">{{ $message }}</small>
                @enderror
            @endif
        </div>

        <div class="champ">
            <label for="motif-{{ $type }}">Motif (facultatif)</label>
            <input type="text" id="motif-{{ $type }}" name="motif" maxlength="255"
                placeholder="{{ $texte['motif'] }}" value="{{ $enErreur ? old('motif') : '' }}">
        </div>

        <div class="confirmation-actions">
            <button type="button" class="btn btn-secondaire" popovertarget="mvt-{{ $type }}"
                popovertargetaction="hide">Annuler</button>
            <button type="submit" class="btn">Enregistrer</button>
        </div>
    </form>
</div>
