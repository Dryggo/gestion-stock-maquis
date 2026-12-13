{{-- name user --}}
<div class="champ">
    <label for="name">Nom</label>
    <input type="text" id="name" name="name" placeholder="Ex. Koffi" value="{{ old('name', $user->name ?? '') }}"
        class="@error('name') invalide @enderror" required>
    @error('name')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

<div class="champ">
    <label for="email">Nom</label>
    <input type="text" id="email" name="email" placeholder="Ex. exemple@maquis.test"
        value="{{ old('email', $user->email ?? '') }}" class="@error('email') invalide @enderror" required>
    @error('email')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>
<div class="champ">
    <label for="role">Rôle</label>
    <select name="role" id="role" class="@error('role') invalide @enderror" required>
        <option value="employe" @selected(old('role', $user->role ?? '') === 'employe')>Employé</option>
        <option value="gerant" @selected(old('role', $user->role ?? '') === 'gerant')>Gérant</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Administrateur</option>
    </select>
    @error('role')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>

<div class="champ">
    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" autocomplete="new-password"
        class="@error('password') invalide @enderror" @required(!isset($user))>
    @isset($user)
        <small>Laisse vide pour ne pas changer le mot de passe.</small>
    @endisset
    @error('password')
        <small class="erreur">{{ $message }}</small>
    @enderror
</div>
