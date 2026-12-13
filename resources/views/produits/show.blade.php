@extends('layouts.menu')

@section('contenu')
    <a href="{{ route('produits.index') }}" class="btn btn-secondaire">← Retour</a>
    <section class="carte fiche-entete">

        <div class="fiche-icone" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M12 3l9 5-9 5-9-5 9-5z" />
                <path d="M3 8v8l9 5 9-5V8" />
                <path d="M12 13v8" />
            </svg>
        </div>

        <div>
            <div class="fiche-titre">
                <h1>{{ $produit->nom }}</h1>
                @if ($produit->stock <= 0)
                    <span class="badge badge-rupture">Rupture</span>
                @elseif ($produit->stock <= $produit->seuil_alerte)
                    <span class="badge badge-bas">Stock bas</span>
                @else
                    <span class="badge badge-ok">OK</span>
                @endif
            </div>

            @if ($produit->description)
                <p>{{ $produit->description }}</p>
            @endif

            @if (in_array(auth()->user()->role, ['gerant', 'admin']))
                <div class="actions-rapides">
                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-secondaire">Modifier</a>
                    <button type="button" class="btn btn-danger"
                        popovertarget="suppr-{{ $produit->id }}">Supprimer</button>
                </div>

                <div id="suppr-{{ $produit->id }}" class="confirmation" popover>
                    <h2 class="confirmation-titre">Supprimer ce produit ?</h2>
                    <p>« {{ $produit->nom }} » sera supprimé définitivement.</p>
                    <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="confirmation-actions">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondaire" popovertarget="suppr-{{ $produit->id }}"
                            popovertargetaction="hide">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            @endif
        </div>
    </section>

    <div class="fiche-grille">
        <section class="carte">
            <h2>Stock</h2>
            <p class="stock-quantite">{{ $produit->stock }}</p>

            <dl class="liste-infos">
                <div>
                    <dt>Seuil d'alerte</dt>
                    <dd>{{ $produit->seuil_alerte }}</dd>
                </div>
            </dl>
            <div class="actions-rapides">
                <button type="button" class="btn" popovertarget="mvt-entree">Entrée de stock</button>
                <button type="button" class="btn btn-secondaire" popovertarget="mvt-sortie">Sortie de stock</button>
            </div>
        </section>

        <section class="carte">
            <h2>Informations</h2>
            <dl class="liste-infos">
                <div>
                    <dt>Catégorie</dt>
                    <dd>{{ $produit->categorie->nom }}</dd>
                </div>
                <div>
                    <dt>Prix</dt>
                    <dd>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</dd>
                </div>
            </dl>
        </section>
    </div>
    <section class="carte">
        <div class="titre-lien">
            <h2>Historique des mouvements</h2> <a
                href="{{ route('mouvements.index', ['produit_id' => $produit->id]) }}">Voir
                tout l'historique</a>
        </div>
        @include('mouvements._tableau', ['afficherProduit' => false])
    </section>

    @include('mouvements._modale', ['type' => 'entree'])
    @include('mouvements._modale', ['type' => 'sortie'])
    @if ($errors->any() && in_array(old('type'), ['entree', 'sortie']))
        <script>
            document.getElementById('mvt-{{ old('type') }}').showPopover();
        </script>
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/produit-detail.css') }}">
@endpush
