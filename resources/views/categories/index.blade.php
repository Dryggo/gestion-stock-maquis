@extends('layouts.menu')
@section('titre', 'Catégories')

@section('contenu')
    <div class="carte">
        <h1>Liste des catégories</h1>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $categorie)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $categorie->nom }}</td>
                            <td>
                                <div class="tableau-actions">
                                    <a href="{{ route('categories.edit', $categorie) }}"
                                        class="btn btn-secondaire btn-petit">Modifier</a>
                                    <button type="button" class="btn btn-danger btn-petit"
                                        popovertarget="suppr-{{ $categorie->id }}">Supprimer</button>

                                    <div id="suppr-{{ $categorie->id }}" class="confirmation" popover>
                                        <h2 class="confirmation-titre">Supprimer cette catégorie ?</h2>
                                        <p>« {{ $categorie->nom }} » sera supprimée définitivement.</p>
                                        <form action="{{ route('categories.destroy', $categorie) }}" method="POST"
                                            class="confirmation-actions">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-secondaire"
                                                popovertarget="suppr-{{ $categorie->id }}"
                                                popovertargetaction="hide">Annuler</button>
                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Aucune catégorie disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
@endsection
