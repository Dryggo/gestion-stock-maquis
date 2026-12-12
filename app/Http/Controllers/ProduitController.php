<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    // les données statiques pour les produits
    private function tousLesProduits(): array
    {
        return [
            ['id' => 1,  'nom' => 'Bière 65 cl',        'prix' => 700,  'stock' => 48, 'seuil_alerte' => 12, 'categorie_id' => 1, 'description' => 'Bière blonde bien fraîche, grande bouteille'],
            ['id' => 2,  'nom' => 'Bière 33 cl',        'prix' => 500,  'stock' => 60, 'seuil_alerte' => 15, 'categorie_id' => 1, 'description' => 'Bière blonde, petite bouteille'],
            ['id' => 3,  'nom' => 'Bière brune',        'prix' => 800,  'stock' => 0,  'seuil_alerte' => 6,  'categorie_id' => 1, 'description' => 'Bière brune au goût corsé'],
            ['id' => 4,  'nom' => 'Jus de bissap',      'prix' => 300,  'stock' => 25, 'seuil_alerte' => 8,  'categorie_id' => 2, 'description' => 'Jus d\'hibiscus fait maison'],
            ['id' => 5,  'nom' => 'Jus de gingembre',   'prix' => 300,  'stock' => 6,  'seuil_alerte' => 8,  'categorie_id' => 2, 'description' => 'Jus de gingembre bien relevé'],
            ['id' => 6,  'nom' => 'Eau minérale 1,5 L', 'prix' => 500,  'stock' => 40, 'seuil_alerte' => 10, 'categorie_id' => 2, 'description' => 'Bouteille d\'eau minérale'],
            ['id' => 7,  'nom' => 'Soda 33 cl',         'prix' => 400,  'stock' => 36, 'seuil_alerte' => 10, 'categorie_id' => 2, 'description' => 'Boisson gazeuse, plusieurs parfums'],
            ['id' => 8,  'nom' => 'Poulet braisé',      'prix' => 4000, 'stock' => 12, 'seuil_alerte' => 4,  'categorie_id' => 3, 'description' => 'Demi-poulet braisé, sauce oignon'],
            ['id' => 9,  'nom' => 'Poisson braisé',     'prix' => 3500, 'stock' => 8,  'seuil_alerte' => 3,  'categorie_id' => 3, 'description' => 'Carpe ou capitaine braisé, piment à part'],
            ['id' => 10, 'nom' => 'Brochettes de bœuf', 'prix' => 1500, 'stock' => 30, 'seuil_alerte' => 10, 'categorie_id' => 3, 'description' => 'Lot de 5 brochettes'],
            ['id' => 11, 'nom' => 'Garba',              'prix' => 1000, 'stock' => 20, 'seuil_alerte' => 6,  'categorie_id' => 4, 'description' => 'Attiéké avec thon frit'],
            ['id' => 12, 'nom' => 'Kédjenou de poulet', 'prix' => 3000, 'stock' => 6,  'seuil_alerte' => 3,  'categorie_id' => 4, 'description' => 'Poulet mijoté à l\'étouffée'],
            ['id' => 13, 'nom' => 'Attiéké',            'prix' => 500,  'stock' => 35, 'seuil_alerte' => 10, 'categorie_id' => 5, 'description' => 'Portion d\'attiéké'],
            ['id' => 14, 'nom' => 'Alloco',             'prix' => 700,  'stock' => 4,  'seuil_alerte' => 8,  'categorie_id' => 5, 'description' => 'Bananes plantains frites'],
            ['id' => 15, 'nom' => 'Arachides grillées', 'prix' => 200,  'stock' => 50, 'seuil_alerte' => 15, 'categorie_id' => 6, 'description' => 'Sachet d\'arachides grillées'],
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //recupérer tous les produits
        // $produits = $this->tousLesProduits();
        $produits = Produit::with('categorie')->orderBy('nom')->get();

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

        return view('produits.show', compact('produit'));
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
