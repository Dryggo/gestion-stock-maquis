<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\MouvementController;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/connexion', [ConnexionController::class, 'afficher'])->name('login');
Route::post('/connexion', [ConnexionController::class, 'connecter']);

Route::middleware('auth')->group(function () {
    // toute personne connectée pourra voir les produits mais pas supprimer
    Route::resource('produits', ProduitController::class)->except(['destroy']);

    // seul le gerant et l'admin pourront supprimer un produit
    Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy')->middleware('role:admin,gerant');

    // seul l'admin et le gerant pourront voir les categories
    Route::middleware('role:admin,gerant')->group(function () {
        // les routes pour les pages de catégories

        Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
    });

    Route::resource('mouvements', MouvementController::class)->only(['store', 'index', 'create']);

    Route::post('/deconnexion', [ConnexionController::class, 'deconnecter'])->name('deconnexion');
});
