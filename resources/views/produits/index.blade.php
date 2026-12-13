@extends('layouts.menu')

@section('contenu')
    <div class="carte">
        <h1>Liste des produits</h1>
        <form method="GET" action="{{ route('produits.index') }}" class="filtres">
            <div class="champ">
                <label for="q">Rechercher un produit</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}"
                    placeholder="Nom, description ou catégorie" autocomplete="off">
            </div>

            <div class="champ">
                <label for="categorie_id">Catégorie</label>
                <select name="categorie_id" id="categorie_id">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="formulaire-actions">
                <button type="submit" class="btn">Rechercher</button>
                <a href="{{ route('produits.index') }}" class="btn btn-secondaire">Réinitialiser</a>
            </div>
        </form>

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
                        <tr data-recherche="{{ $produit->nom }} {{ $produit->description }} {{ $produit->categorie->nom }}">
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $produit->nom }}</td>
                            <td>{{ $produit->categorie->nom }}</td>
                            <td class="nombre">{{ $produit->prix }} FCFA</td>
                            <td class="nombre">{{ $produit->stock }}</td>
                            <td>
                                @if ($produit->stock <= 0)
                                    <span class="badge badge-rupture">Rupture</span>
                                @elseif ($produit->stock <= $produit->seuil_alerte)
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

                                    @if (in_array(auth()->user()->role, ['gerant', 'admin']))
                                        <a href="{{ route('produits.edit', $produit) }} "
                                            class="btn btn-secondaire btn-petit">Modifier</a>

                                        <button type="button" class="btn btn-danger btn-petit"
                                            popovertarget="suppr-{{ $produit->id }}">Supprimer</button>

                                        <div id="suppr-{{ $produit->id }}" class="confirmation" popover>
                                            <h2 class="confirmation-titre">Supprimer ce produit ?</h2>
                                            <p>« {{ $produit->nom }} » sera supprimé définitivement.</p>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST"
                                                class="confirmation-actions">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-secondaire"
                                                    popovertarget="suppr-{{ $produit->id }}"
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
                            <td colspan="8">
                                @if (request()->filled('q') || request()->filled('categorie_id'))
                                    Aucun produit ne correspond à ta recherche.
                                @else
                                    Aucun produit disponible.
                                @endif
                            </td>
                        </tr>
                    @endforelse

                    <tr id="aucun-resultat" hidden>
                        <td colspan="8">Aucun produit ne correspond à ta recherche.</td>
                    </tr>
                </tbody>
            </table>


        </div>
    </div>
@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/tom-select/tom-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/composants/select-recherche.css') }}">
@endpush

@push('scripts')
    <script>
        const champ = document.getElementById('q');
        const lignes = document.querySelectorAll('tbody tr[data-recherche]');
        const aucun = document.getElementById('aucun-resultat');

        function normaliser(texte) {
            return texte.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        champ.addEventListener('input', () => {
            const recherche = normaliser(champ.value.trim());
            let visibles = 0;

            lignes.forEach(ligne => {
                const trouve = normaliser(ligne.dataset.recherche).includes(recherche);
                ligne.hidden = !trouve;
                if (trouve) visibles++;
            });

            aucun.hidden = visibles > 0 || lignes.length === 0;
        });

        document.getElementById('categorie_id').addEventListener('change', e => e.target.form.submit());
    </script>

    <script src="{{ asset('assets/vendor/tom-select/tom-select.complete.min.js') }}"></script>
    <script>
        new TomSelect('#categorie_id', {
            plugins: ['dropdown_input'],
            allowEmptyOption: true,
            maxOptions: null,
        });
    </script>
@endpush
