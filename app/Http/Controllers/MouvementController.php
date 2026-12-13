<?php

namespace App\Http\Controllers;

use App\Http\Requests\MouvementRequest;
use App\Models\Mouvement;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Nette\Schema\ValidationException;

class MouvementController extends Controller
{
    public function store(MouvementRequest $request)
    {
        DB::transaction(function () use ($request) {
            $produit = Produit::lockForUpdate()->findOrFail($request->produit_id);
            if ($request->type === 'sortie' && $request->quantite > $produit->stock) {
                throw ValidationException::withMessages([
                    'quantite' => "Stock insuffisant : il reste seulement {$produit->stock} en stock.",
                ]);
            }


            Mouvement::create([
                ...$request->validated(),
                'user_id' => auth()->id(),
            ]);
            if ($request->type === 'entree') {
                $produit->increment('stock', $request->quantite);
            } else {
                $produit->decrement('stock', $request->quantite);
            }
        });

        return redirect()
            ->route('produits.show', $request->produit_id)
            ->with('succes', 'Mouvement enregistré.');
    }

    public function create()
    {
        $produits = Produit::orderBy('nom')->get();

        return view('mouvements.create', compact('produits'));
    }
}
