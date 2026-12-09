<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// les routes pour les pages de catégories
Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
// les routes pour les pages de l'application
Route::resource('produits', ProduitController::class);
