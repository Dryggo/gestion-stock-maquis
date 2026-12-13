<div class="tableau-conteneur">
    <table class="tableau">
        <thead>
            <tr>
                <th>Date</th>
                @if ($afficherProduit)
                    <th>Produit</th>
                @endif
                <th>Type</th>
                <th class="nombre">Quantité</th>
                <th>Motif</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mouvements as $mouvement)
                <tr>
                    <td>{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                    @if ($afficherProduit)
                        <td>{{ $mouvement->produit->nom }}</td>
                    @endif
                    <td>
                        @if ($mouvement->type === 'entree')
                            <span class="badge badge-entree">Entrée</span>
                        @else
                            <span class="badge badge-sortie">Sortie</span>
                        @endif
                    </td>
                    <td class="nombre">
                        {{ $mouvement->type === 'entree' ? '+' : '-' }}{{ $mouvement->quantite }}
                    </td>
                    <td>{{ $mouvement->motif ?? '—' }}</td>
                    <td>{{ $mouvement->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td class="ligne-aucun" colspan="{{ $afficherProduit ? 6 : 5 }}">Aucun mouvement ne correspond.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if (method_exists($mouvements, 'links'))
    {{ $mouvements->links() }}
@endif
