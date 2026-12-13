<?php

namespace App\Http\Controllers;

use App\Http\Requests\MouvementRequest;
use App\Models\Mouvement;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class MouvementController extends Controller
{

    // methode pour afficher les historiques
    public function index(Request $request)
    {
        // $request->validate([...]) : vérifie les paramètres de l'adresse.
        $request->validate([
            'type' => ['nullable', Rule::in(['entree', 'sortie'])],
            'produit_id' => ['nullable', 'integer'],
            'du' => ['nullable', 'date'],
            'au' => ['nullable', 'date', 'after_or_equal:du'], //after_or_equal:du : la date de fin ne peut pas précéder la date de début.
        ]);

        $mouvements = Mouvement::with(['produit', 'user'])
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->when($request->filled('produit_id'), fn($q) => $q->where('produit_id', $request->produit_id))
            ->when($request->filled('du'), fn($q) => $q->whereDate('created_at', '>=', $request->du)) //whereDate('created_at', '>=', ...) : compare uniquement la date, sans l'heure.
            ->when($request->filled('au'), fn($q) => $q->whereDate('created_at', '<=', $request->au))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $produits = Produit::orderBy('nom')->get(['id', 'nom']);
        return view('mouvements.index', compact('mouvements', 'produits'));
    }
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
                'user_id' => Auth::id(),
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
