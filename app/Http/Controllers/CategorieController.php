<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    private function toutesLesCategories(): array
    {
        return [
            ['id' => 1, 'nom' => 'Bières'],
            ['id' => 2, 'nom' => 'Boissons sans alcool'],
            ['id' => 3, 'nom' => 'Grillades'],
            ['id' => 4, 'nom' => 'Plats'],
            ['id' => 5, 'nom' => 'Accompagnements'],
            ['id' => 6, 'nom' => 'Snacks'],
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //pour avoir les détails d'une catégorie, on peut utiliser la méthode toutesLesCategories() pour récupérer toutes les catégories et ensuite filtrer celle qui correspond à l'ID fourni. Voici un exemple de code pour la méthode show :
        $categories = $this->toutesLesCategories();
        $categorie = collect($categories)->firstWhere('id', $id);
        if (!$categorie) {
            abort(404, 'Catégorie non trouvée');
        }
        return view('categories.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
