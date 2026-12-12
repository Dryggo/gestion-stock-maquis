{{-- Nom produit --}}
<div class="champ">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" placeholder="Ex. Bière 65 cl"
        value="{{ old('nom', $produit->nom ?? '') }}" class="@error('nom') invalide @enderror" required>
    @error('nom')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

{{-- categorie produit --}}
<div class="champ">

    <label for="categorie_id">Catégorie</label>
    <select name="categorie_id" id="categorie_id" class="@error('categorie_id') invalide @enderror" required>
        <option value="" disabled @selected(old('categorie_id', $produit->categorie_id ?? null) === null)>
            Choisir une catégorie
        </option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id ?? null) == $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
    @error('categorie_id')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

{{-- prix produit --}}
<div class="champ">
    <label for="prix">Prix (FCFA)</label>
    <input type="number" id="prix" name="prix" placeholder="Ex. 1000"
        value="{{ old('prix', $produit->prix ?? '') }}" class="@error('prix') invalide @enderror" min="0"
        required>
    @error('prix')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

{{-- stock --}}
@unless (isset($produit))
    <div class="champ">
        <label for="stock">Stock actuel</label>
        <input type="number" id="stock" name="stock" placeholder="Ex. 40"
            value="{{ old('stock', $produit->stock ?? '') }}" class="@error('stock') invalide @enderror" min="0"
            step="1" required>
        @error('stock')
            <small class="erreur">{{ $message }}</small>
        @enderror
    </div>
@endunless


{{-- seuil_alerte --}}
<div class="champ">
    <label for="seuil_alerte">Seuil d'alerte</label>
    <input type="number" id="seuil_alerte" name="seuil_alerte" placeholder="Ex. 5"
        value="{{ old('seuil_alerte', $produit->seuil_alerte ?? '') }}"
        class="@error('seuil_alerte') invalide @enderror" min="0" step="1" required>
    @error('seuil_alerte')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

{{-- description --}}
<div class="champ">
    <label for="description">Description</label>
    <textarea name="description" id="description" rows="3">{{ old('description', $produit->description ?? '') }}</textarea>
    @error('description')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>
