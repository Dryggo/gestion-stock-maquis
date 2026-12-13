<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ProduitController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //recupérer tous les produits
        // $produits = $this->tousLesProduits();
        $produits = Produit::with('categorie')->orderBy('nom')->paginate(8);

        return view('produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //recuperation des categories
        $categories = Categorie::orderBy('nom')->get();
        return view('produits.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProduitRequest  $request)
    {
        Produit::create($request->validated());

        return redirect()->route('produits.index')->with('succes', 'Produit ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        //pour avoir les détails d'un produit, on peut utiliser la méthode tousLesProduits() pour récupérer tous les produits et ensuite filtrer celui qui correspond à l'ID fourni. Voici un exemple de code pour la méthode show :
        $mouvements = $produit->mouvements()->with('user')->latest()->paginate(10);
        return view('produits.show', compact('produit', 'mouvements'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('produits.edit', compact('produit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProduitRequest $request, Produit $produit)
    {
        $produit->update($request->validated());
        return redirect()->route('produits.index')->with('succes', 'Produit modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')->with('succes', 'Produit supprimé avec succès.');
    }
}
