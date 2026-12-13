@extends('layouts.menu')

@section('contenu')
    <div class="carte">
        <h1>Liste des produits</h1>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th class="nombre">Prix</th>
                        <th class="nombre">Stock</th>
                        <th>État</th>
                        <th class="nombre">Seuil d'alerte</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produits as $produit)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $produit->nom }}</td>
                            <td>{{ $produit->categorie->nom }}</td>
                            <td class="nombre">{{ $produit->prix }} FCFA</td>
                            <td class="nombre">{{ $produit->stock }}</td>
                            <td>
                                @if ($produit->stock <= 0)
                                    <span class="badge badge-rupture">Rupture</span>
                                @elseif ($produit->stock <= $produit['seuil_alerte'])
                                    <span class="badge badge-bas">Stock bas</span>
                                @else
                                    <span class="badge badge-ok">OK</span>
                                @endif
                            </td>
                            <td class="nombre">{{ $produit->seuil_alerte }}</td>
                            <td>
                                <div class="tableau-actions">
                                    <a href="{{ route('produits.show', $produit) }}"
                                        class="btn btn-secondaire btn-petit">Détails</a>
                                    <a href="{{ route('produits.edit', $produit) }} "
                                        class="btn btn-secondaire btn-petit">Modifier</a>
                                    @if (in_array(auth()->user()->role, ['gerant', 'admin']))
                                        <button type="button" class="btn btn-danger btn-petit"
                                            popovertarget="suppr-{{ $produit['id'] }}">Supprimer</button>

                                        <div id="suppr-{{ $produit['id'] }}" class="confirmation" popover>
                                            <h2 class="confirmation-titre">Supprimer ce produit ?</h2>
                                            <p>« {{ $produit['nom'] }} » sera supprimé définitivement.</p>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST"
                                                class="confirmation-actions">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-secondaire"
                                                    popovertarget="suppr-{{ $produit['id'] }}"
                                                    popovertargetaction="hide">Annuler</button>
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Aucun produit disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>


        </div>
        {{ $produits->links() }}
    </div>
@endsection
