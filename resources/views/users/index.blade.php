@extends('layouts.menu')

@section('contenu')
    <div class="carte">
        <h1>Liste des utilisateurs</h1>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge badge-rupture">{{ $user->role }}</span>
                                @elseif ($user->role === 'gerant')
                                    <span class="badge badge-bas">{{ $user->role }}</span>
                                @else
                                    <span class="badge badge-ok">{{ $user->role }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="tableau-actions">

                                    <a href="{{ route('users.edit', $user) }} "
                                        class="btn btn-secondaire btn-petit">Modifier</a>

                                    <button type="button" class="btn btn-danger btn-petit"
                                        popovertarget="suppr-{{ $user->id }}">Supprimer</button>

                                    <div id="suppr-{{ $user->id }}" class="confirmation" popover>
                                        <h2 class="confirmation-titre">Supprimer ce utilisateur ?</h2>
                                        <p>« {{ $user->name }} » sera supprimé définitivement.</p>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            class="confirmation-actions">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-secondaire"
                                                popovertarget="suppr-{{ $user->id }}"
                                                popovertargetaction="hide">Annuler</button>
                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                        </form>
                                    </div>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Aucun Utilisateur disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>


        </div>
        {{ $users->links() }}
    </div>
@endsection
