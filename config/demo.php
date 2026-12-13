<?php

return [
    'actif' => env('DEMO_MODE', false),

    'comptes' => [
        'admin' => [
            'email'       => 'admin@maquis.test',
            'libelle'     => 'Administrateur',
            'description' => 'Gère les comptes utilisateurs, en plus de tout ce que fait le gérant.',
        ],
        'gerant' => [
            'email'       => 'gerant@maquis.test',
            'libelle'     => 'Gérant',
            'description' => 'Gère les produits et les catégories, consulte le tableau de bord.',
        ],
        'employe' => [
            'email'       => 'employe@maquis.test',
            'libelle'     => 'Employé',
            'description' => 'Enregistre les entrées et les sorties, consulte les produits et l\'historique.',
        ],
    ],
    'actions_bloquees' => [
        'users.store'        => 'Créer un compte',
        'users.update'       => 'Modifier un compte',
        'users.destroy'      => 'Supprimer un compte',
        'produits.destroy'   => 'Supprimer un produit',
        'categories.destroy' => 'Supprimer une catégorie',
    ],
];
