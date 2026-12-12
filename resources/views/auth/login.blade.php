@extends('layouts.menu')
@section('titre', 'Page de connexion')

@section('contenu')
    <h1>Nouvelle connexion</h1>
    <form action="{{ url('/connexion') }}" method="POST" class="formulaire" novalidate>
        {{-- fichier pour verifier les erreurs --}}
        @include('partials.erreurs')

        @csrf

        <div class="champ">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Ex. exemple@gmail.com"
                value="{{ old('email', $categorie->email ?? '') }}" class="@error('email') invalide @enderror" required>
            @error('email')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="@error('email') invalide @enderror" required>

            @error('password')
                <small class="erreur">{{ $message }}</small>
            @enderror
        </div>

        <div class="formulaire-actions">
            <button type="submit" class="btn">Se connecter</button>
        </div>
    </form>
@endsection
