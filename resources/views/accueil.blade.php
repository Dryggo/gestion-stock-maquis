@extends('layouts.public')
@section('titre', 'Accueil')

@section('contenu')
    <section class="accueil-hero">
        <h1>Stock Maquis</h1>
        <p>
            Gérez le stock de votre maquis sans cahier : chaque entrée et chaque sortie de
            marchandise est enregistrée, et vous savez à tout moment ce qu'il reste et ce qu'il faut racheter.
        </p>
        <div class="formulaire-actions accueil-actions">
            <a href="{{ route('login') }}" class="btn">Se connecter</a>
            @if (config('demo.actif'))
                <a href="{{ route('demo') }}" class="btn btn-secondaire">Essayer la démo</a>
            @endif
        </div>
    </section>

    <section class="accueil-section">
        <h2>Comment ça marche</h2>
        <div class="etapes">
            <div class="carte">
                <p class="etape-numero">1</p>
                <h3>Préparer le catalogue</h3>
                <p>Le gérant crée les catégories (bières, boissons, grillades...) puis les produits, avec leur prix et leur
                    seuil d'alerte.</p>
            </div>
            <div class="carte">
                <p class="etape-numero">2</p>
                <h3>Enregistrer les mouvements</h3>
                <p>À chaque livraison, le personnel saisit une entrée. À chaque vente ou casse, une sortie, avec un motif
                    facultatif.</p>
            </div>
            <div class="carte">
                <p class="etape-numero">3</p>
                <h3>Le stock se met à jour</h3>
                <p>La quantité de chaque produit change toute seule. Une sortie plus grande que le stock disponible est
                    refusée.</p>
            </div>
            <div class="carte">
                <p class="etape-numero">4</p>
                <h3>Suivre et réapprovisionner</h3>
                <p>Le tableau de bord liste les produits à recommander. L'historique garde la trace de qui a fait quoi, et
                    quand.</p>
            </div>
        </div>
    </section>

    <section class="accueil-section">
        <h2>Qui peut faire quoi</h2>
        <div class="etapes">
            <div class="carte">
                <h3>Employé</h3>
                <p>Consulte les produits, enregistre les entrées et les sorties, consulte l'historique.</p>
            </div>
            <div class="carte">
                <h3>Gérant</h3>
                <p>Tout ce que fait l'employé, plus la gestion des produits et des catégories, et le tableau de bord.</p>
            </div>
            <div class="carte">
                <h3>Administrateur</h3>
                <p>Tout ce que fait le gérant, plus la gestion des comptes et des rôles.</p>
            </div>
        </div>
    </section>
@endsection
