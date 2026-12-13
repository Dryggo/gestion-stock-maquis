<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = ['nom', 'description', 'prix', 'stock', 'seuil_alerte', 'categorie_id'];

    // la methode pour recuperer la categorie d'une classe
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    // la methode pour recuperer les mouvements d'une classe
    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementModel::class);
    }
}
