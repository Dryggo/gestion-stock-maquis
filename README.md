# Stock Maquis

Application web de gestion de stock pour un maquis (restaurant-bar ivoirien). Elle remplace le cahier papier : chaque entrée et chaque sortie de marchandise est enregistrée, le stock de chaque produit est connu à tout moment, une alerte signale les produits à racheter, et l'historique complet des mouvements reste consultable.

Projet réalisé dans le cadre de mon apprentissage personnel du mois 3, décembre 2026.

![Tableau de bord](docs/capture-tableau-de-bord.png)

## Fonctionnalités

- **Authentification** : connexion, déconnexion, trois rôles (employé, gérant, administrateur).
- **Catégories et produits** : création, modification, suppression, avec validation des données.
- **Mouvements de stock** : enregistrement des entrées et des sorties, avec motif facultatif. Le stock ne change que par un mouvement.
- **Historique** : liste paginée, du plus récent au plus ancien, filtrable par type, produit et période.
- **Tableau de bord** : nombre de produits, produits à recommander, produits en rupture, 10 derniers mouvements.
- **Gestion des comptes** : l'administrateur crée, modifie et supprime les comptes, et choisit leur rôle.
- **Pages d'erreur** personnalisées (401, 403, 404, 419, 500) et messages de succès et d'erreur clairs.
- **Interface adaptée au téléphone**, car le personnel peut saisir depuis un smartphone.

## Droits par rôle

| Action                                | Employé | Gérant | Administrateur |
| ------------------------------------- | :-----: | :----: | :------------: |
| Consulter les produits                |   oui   |  oui   |      oui       |
| Enregistrer une entrée ou une sortie  |   oui   |  oui   |      oui       |
| Consulter l'historique                |   oui   |  oui   |      oui       |
| Créer, modifier, supprimer un produit |   non   |  oui   |      oui       |
| Gérer les catégories                  |   non   |  oui   |      oui       |
| Consulter le tableau de bord          |   non   |  oui   |      oui       |
| Gérer les comptes utilisateurs        |   non   |  non   |      oui       |

Les droits sont contrôlés **côté serveur** (middleware de rôle et `authorize()` des requêtes). Masquer un lien dans le menu ne suffit pas à protéger une action.

## Règles de gestion

1. Le stock d'un produit n'est jamais négatif (contrôlé par la validation, la transaction et une contrainte `CHECK` en base).
2. Le stock ne change que par un mouvement.
3. Un produit est à recommander quand son stock est inférieur ou égal à son seuil d'alerte.
4. Une catégorie qui contient des produits ne peut pas être supprimée.
5. Un produit ou un utilisateur ayant de l'historique ne peut pas être supprimé : l'historique ne disparaît jamais.
6. Le nom d'une catégorie est unique.
7. Les prix sont des entiers en FCFA, sans centimes.
8. Une sortie ne peut pas dépasser le stock disponible.

## Technologies

- PHP 8.3 et Laravel 13
- MySQL (administrée avec phpMyAdmin)
- Vues Blade, HTML et CSS écrit à la main (sans framework CSS)
- [Tom Select](https://tom-select.js.org/) pour la liste de produits, de catégories avec recherche (fichiers inclus dans `public/assets/vendor/`)
- Composer pour les dépendances PHP

## Prérequis

- PHP 8.3 ou plus récent
- Composer
- MySQL 8.0.16 ou plus récent (ou MariaDB 10.2 ou plus récent). Les versions plus anciennes de MySQL ignorent silencieusement les contraintes `CHECK`.
- Git

Node.js n'est pas nécessaire pour lancer l'application.

## Installation

```bash
# 1. Récupérer le code
git clone https://github.com/Dryggo/gestion-stock-maquis.git
cd gestion-stock-maquis

# 2. Installer les dépendances PHP
composer install

# 3. Créer le fichier d'environnement
cp .env.example .env
```

Sous Windows (invite de commandes), remplacer `cp` par `copy`.

4. Créer une base de données vide nommée `gestion_stock_maquis` (par exemple avec phpMyAdmin), puis renseigner l'accès dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_stock_maquis
DB_USERNAME=root
DB_PASSWORD=
```

5. Générer la clé de l'application, créer les tables et les données de démonstration, puis lancer le serveur :

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

L'application est alors accessible sur <http://127.0.0.1:8000>.

Pour repartir d'une base propre à tout moment :

```bash
php artisan migrate:fresh --seed
```

## Comptes de démonstration

Ces comptes sont créés par le seeder et sont **réservés au développement**. Ne jamais les conserver en production.

| Rôle           | E-mail              | Mot de passe |
| -------------- | ------------------- | ------------ |
| Administrateur | admin@maquis.test   | password     |
| Gérant         | gerant@maquis.test  | password     |
| Employé        | employe@maquis.test | password     |

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/     ProduitController, CategorieController, MouvementController,
│   │                    DashboardController, UserController, ConnexionController
│   ├── Middleware/      contrôle du rôle
│   └── Requests/        validation (ProduitRequest, MouvementRequest, ...)
└── Models/              User, Categorie, Produit, Mouvement

database/
├── migrations/          tables, clés étrangères restreintes, contraintes CHECK
└── seeders/             catégories, produits et comptes de démonstration

resources/views/
├── layouts/             gabarit principal (menu)
├── partials/            éléments partagés (bouton flottant, en-tête)
├── produits/  categories/  mouvements/  users/
├── errors/              pages d'erreur
└── dashboard.blade.php

public/assets/css/
├── base/                variables, reset, typographie
├── layout/              page, menu
├── composants/          boutons, formulaires, tableaux, badges, alertes, cartes, pagination, filtres
└── pages/               styles propres à une seule page
```

Le CSS suit quatre couches, de la plus générale à la plus précise, avec des variables CSS pour les couleurs et les espacements, et une approche « mobile d'abord ».

## Sécurité

- Mots de passe hachés (cast `hashed`), jamais stockés en clair.
- Protection CSRF sur tous les formulaires.
- Validation de toutes les données par des classes `FormRequest`.
- Transaction avec verrou de ligne (`lockForUpdate`) pour chaque mouvement, afin d'éviter deux sorties simultanées sur le même stock.
- Contrôle des rôles côté serveur.
- Le fichier `.env` n'est jamais versionné. En production, mettre `APP_DEBUG=false`.

## Vérifier rapidement le fonctionnement

1. Se connecter avec un mauvais mot de passe : un message d'erreur s'affiche.
2. Connecté en employé, ouvrir `/categories` ou `/tableau-de-bord` : page 403.
3. Enregistrer une sortie supérieure au stock : le message « Stock insuffisant » s'affiche et le stock ne change pas.
4. Filtrer l'historique par type et par produit : seuls les mouvements correspondants s'affichent.
5. Lancer `php artisan migrate:fresh --seed` : l'application est de nouveau opérationnelle avec les comptes de démonstration.

## Auteur

KOUAME KOUAKOU RODRIGUE (Dryggo) · Développeur d'Applications
