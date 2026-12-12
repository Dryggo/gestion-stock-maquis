{{-- Nom Categorie --}}
<div class="champ">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" placeholder="Ex. Braisés"
        value="{{ old('nom', $categorie->nom ?? '') }}" class="@error('nom') invalide @enderror" required>
    @error('nom')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>
