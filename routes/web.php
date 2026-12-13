<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return in_array(auth()->user()->role, ['gerant', 'admin'])
        ? redirect()->route('dashboard')
        : redirect()->route('produits.index');
})->middleware('auth')->name('accueil');


Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'afficher'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'connecter']);
});

Route::middleware('auth')->group(function () {
    // seul l'admin a acces
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Réservé au gérant et à l'administrateur (déclaré AVANT les routes produits publiques)
    Route::middleware('role:admin,gerant')->group(function () {
        Route::resource('produits', ProduitController::class)->except(['index', 'show']);
        Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
        Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');
    });

    // Tout le personnel connecté
    Route::resource('produits', ProduitController::class)->only(['index', 'show']);
    Route::resource('mouvements', MouvementController::class)->only(['index', 'create', 'store']);

    Route::post('/deconnexion', [ConnexionController::class, 'deconnecter'])->name('deconnexion');
});
