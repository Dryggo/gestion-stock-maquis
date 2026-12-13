<button type="button" class="fab" popovertarget="feuille-actions" aria-label="Actions rapides">+</button>

<div id="feuille-actions" class="feuille" popover>
    <h2 class="feuille-titre">Actions rapides</h2>
    <ul class="feuille-liste">
        @if (in_array(auth()->user()->role, ['gerant', 'admin']))
            <li><a href="{{ route('produits.create') }}">Ajouter un produit</a></li>
            <li><a href="{{ route('categories.create') }}">Ajouter une catégorie</a></li>
        @endif
        <li><a href="{{ route('mouvements.create', ['type' => 'sortie']) }}">Faire une vente</a></li>
        <li><a href="{{ route('mouvements.create', ['type' => 'entree']) }}">Faire un approvisionnement</a></li>
        @if (auth()->user()->estAdmin())
            <li><a href="{{ route('users.create') }}">Ajouter un nouvel utilisateur</a></li>
        @endif

    </ul>
</div>
