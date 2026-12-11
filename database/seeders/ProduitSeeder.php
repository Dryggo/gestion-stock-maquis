<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $bierre = Categorie::where('nom', 'Bières')->firstOrFail();
        $boissons_sans_alcool = Categorie::where('nom', 'Boissons sans alcool')->firstOrFail();
        $grillades = Categorie::where('nom', 'Grillades')->firstOrFail();
        $plats = Categorie::where('nom', 'Plats')->firstOrFail();
        $accompagnements = Categorie::where('nom', 'Accompagnements')->firstOrFail();
        $snacks = Categorie::where('nom', 'Snacks')->firstOrFail();

        // creation des produits
        Produit::create(['nom' => 'Bière 65 cl', 'prix' => 700,  'stock' => 48, 'seuil_alerte' => 12, 'categorie_id' => $bierre->id, 'description' => 'Bière blonde bien fraîche, grande bouteille']);
        Produit::create(['nom' => 'Bière 33 cl', 'prix' => 500,  'stock' => 60, 'seuil_alerte' => 15, 'categorie_id' => $bierre->id, 'description' => 'Bière blonde, petite bouteille']);
        Produit::create(['nom' => 'Bière brune',        'prix' => 800,  'stock' => 0,  'seuil_alerte' => 6,  'categorie_id' => $bierre->id, 'description' => 'Bière brune au goût corsé']);
        Produit::create(['nom' => 'Jus de bissap',      'prix' => 300,  'stock' => 25, 'seuil_alerte' => 8,  'categorie_id' => $boissons_sans_alcool->id, 'description' => 'Jus d\'hibiscus fait maison']);
        Produit::create(['nom' => 'Jus de gingembre',   'prix' => 300,  'stock' => 6,  'seuil_alerte' => 8,  'categorie_id' => $boissons_sans_alcool->id, 'description' => 'Jus de gingembre bien relevé']);
        Produit::create(['nom' => 'Eau minérale 1,5 L', 'prix' => 500,  'stock' => 40, 'seuil_alerte' => 10, 'categorie_id' => $boissons_sans_alcool->id, 'description' => 'Bouteille d\'eau minérale']);
        Produit::create(['nom' => 'Soda 33 cl',         'prix' => 400,  'stock' => 36, 'seuil_alerte' => 10, 'categorie_id' => $boissons_sans_alcool->id, 'description' => 'Boisson gazeuse, plusieurs parfums']);
        Produit::create(['nom' => 'Poulet braisé',      'prix' => 4000, 'stock' => 12, 'seuil_alerte' => 4,  'categorie_id' => $grillades->id, 'description' => 'Demi-poulet braisé, sauce oignon']);
        Produit::create(['nom' => 'Poisson braisé',     'prix' => 3500, 'stock' => 8,  'seuil_alerte' => 3,  'categorie_id' => $grillades->id, 'description' => 'Carpe ou capitaine braisé, piment à part']);
        Produit::create(['nom' => 'Brochettes de bœuf', 'prix' => 1500, 'stock' => 30, 'seuil_alerte' => 10, 'categorie_id' => $grillades->id, 'description' => 'Lot de 5 brochettes']);
        Produit::create(['nom' => 'Garba',              'prix' => 1000, 'stock' => 20, 'seuil_alerte' => 6,  'categorie_id' => $plats->id, 'description' => 'Attiéké avec thon frit']);
        Produit::create(['nom' => 'Kédjenou de poulet', 'prix' => 3000, 'stock' => 6,  'seuil_alerte' => 3,  'categorie_id' => $plats->id, 'description' => 'Poulet mijoté à l\'étouffée']);
        Produit::create(['nom' => 'Attiéké',            'prix' => 500,  'stock' => 35, 'seuil_alerte' => 10, 'categorie_id' => $accompagnements->id, 'description' => 'Portion d\'attiéké']);
        Produit::create(['nom' => 'Alloco',             'prix' => 700,  'stock' => 4,  'seuil_alerte' => 8,  'categorie_id' => $accompagnements->id, 'description' => 'Bananes plantains frites']);
        Produit::create(['nom' => 'Arachides grillées', 'prix' => 200,  'stock' => 50, 'seuil_alerte' => 15, 'categorie_id' =>  $snacks->id, 'description' => 'Sachet d\'arachides grillées']);
    }
}
