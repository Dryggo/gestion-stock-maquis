@extends('layouts.menu')
@section('titre', 'Tableau de bord')

@section('contenu')
    <h1>Tableau de bord</h1>

    <div class="cartes">
        <div class="carte">
            <p class="carte-titre">Produits</p>
            <p class="carte-valeur">{{ $totalProduits }}</p>
        </div>
        <div class="carte carte-alerte">
            <p class="carte-titre">À recommander</p>
            <p class="carte-valeur">{{ $aRecommander->count() }}</p>
        </div>
        <div class="carte carte-danger">
            <p class="carte-titre">En rupture</p>
            <p class="carte-valeur">{{ $enRupture }}</p>
        </div>
    </div>

    <div class="dashboard-grille">
        <section class="carte">
            <h2>Produits à recommander</h2>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="nombre">Stock</th>
                            <th class="nombre">Seuil</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aRecommander as $produit)
                            <tr>
                                <td><a href="{{ route('produits.show', $produit) }}">{{ $produit->nom }}</a></td>
                                <td class="nombre">{{ $produit->stock }}</td>
                                <td class="nombre">{{ $produit->seuil_alerte }}</td>
                                <td>
                                    @if ($produit->stock <= 0)
                                        <span class="badge badge-rupture">Rupture</span>
                                    @else
                                        <span class="badge badge-bas">Stock bas</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="tableau-actions">
                                        <a href="{{ route('produits.show', $produit) }}"
                                            class="btn btn-secondaire btn-petit">Détails</a>

                                        <button type="button" class="btn" popovertarget="mvt-entree">Entrée de
                                            stock</button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Tous les stocks sont suffisants.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="carte">
            <h2>Derniers mouvements</h2>
            @include('mouvements._tableau', [
                'mouvements' => $derniersMouvements,
                'afficherProduit' => true,
            ])
            <a href="{{ route('mouvements.index') }}" class="btn btn-secondaire">Voir tout l'historique</a>
        </section>
    </div>

    @include('mouvements._modale', ['type' => 'entree'])
    @include('mouvements._modale', ['type' => 'sortie'])
    @if ($errors->any() && in_array(old('type'), ['entree', 'sortie']))
        <script>
            document.getElementById('mvt-{{ old('type') }}').showPopover();
        </script>
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/dashboard.css') }}">
@endpush
