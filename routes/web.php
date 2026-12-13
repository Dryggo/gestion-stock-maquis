<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\BloquerEnDemo;

// Accueil : ouvert à tous.
// Visiteur : page d'accueil. Utilisateur connecté : redirection selon son rôle.
Route::get('/', function () {
    if (! Auth::check()) {
        return view('accueil');
    }

    return in_array(Auth::user()->role, ['gerant', 'admin'])
        ? redirect()->route('dashboard')
        : redirect()->route('produits.index');
})->name('accueil');

// Réservé aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'afficher'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'connecter']);

    // Mode démonstration : ces routes n'existent que si DEMO_MODE=true
    if (config('demo.actif')) {
        Route::get('/demo', [DemoController::class, 'index'])->name('demo');
        Route::post('/demo/{role}', [DemoController::class, 'connecter'])
            ->whereIn('role', ['admin', 'gerant', 'employe'])
            ->middleware('throttle:10,1')
            ->name('demo.connecter');
        // throttle:10,1 : au plus 10 requêtes par minute, pour limiter les abus.
    }
});

// Réservé aux utilisateurs connectés. BloquerEnDemo bloque les actions risquées en mode démo.
Route::middleware(['auth', BloquerEnDemo::class])->group(function () {
    // seul l'admin a accès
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
