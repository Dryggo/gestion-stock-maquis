<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = ['nom'];

    // la methode pour recuperer tous les produits d'une categorie
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
