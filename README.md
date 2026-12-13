# Stock Maquis

Application web de gestion de stock pour un maquis (restaurant-bar ivoirien). Elle remplace le cahier papier : chaque entrée et chaque sortie de marchandise est enregistrée, le stock de chaque produit est connu à tout moment, une alerte signale les produits à racheter, et l'historique complet des mouvements reste consultable.

Projet réalisé dans le cadre de mon apprentissage personnel du Mois 3 — Laravel : les fondamentaux , décembre 2026.

## Page d'accueil

La page d'accueil présente l'application et permet de se connecter ou d'essayer la démo.
![Page d'accueil](docs/screenshots/accueil.png)

## Tableau de bord

Le tableau de bord donne une vue d'ensemble de l'état du stock dès la connexion.
![Tableau de bord](docs/capture-tableau-de-bord.png)

## Fonctionnalités

- **Authentification** : connexion, déconnexion, trois rôles (employé, gérant, administrateur).
- **Catégories et produits** : création, modification, suppression, avec validation des données.
- **Mouvements de stock** : enregistrement des entrées et des sorties, avec motif facultatif. Le stock ne change que par un mouvement.
- **Historique** : liste paginée, du plus récent au plus ancien, filtrable par type, produit et période.
- **Tableau de bord** : nombre de produits, produits à recommander, produits en rupture, 10 derniers mouvements.
- **Gestion des comptes** : l'administrateur crée, modifie et supprime les comptes, et choisit leur rôle.
- **Recherche instantanée** dans la liste des produits (nom, description ou catégorie), complétée par un filtre de catégorie.
- **Page d'accueil publique** qui explique le fonctionnement du système, avec un **mode démonstration** : un clic suffit pour se connecter avec un compte de test.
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
- [Tom Select](https://tom-select.js.org/) pour la liste de produits avec recherche (fichiers inclus dans `public/assets/vendor/`)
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

## Mode démonstration

La page d'accueil (`/`) présente le système aux visiteurs non connectés. Quand le mode démonstration est activé, un bouton **Essayer la démo** mène à la page `/demo`, où un clic sur un rôle connecte automatiquement le visiteur avec le compte de test correspondant.

Pour l'activer, ajouter dans `.env` :

```env
DEMO_MODE=true
```

Par défaut (`DEMO_MODE` absent ou `false`), les routes `/demo` n'existent pas.

Quand le mode démonstration est actif :

- **Les actions risquées sont bloquées** et un message explique pourquoi : créer, modifier ou supprimer un compte, supprimer un produit, supprimer une catégorie. La liste se règle dans `config/demo.php` (clé `actions_bloquees`) et elle est appliquée côté serveur par le middleware `BloquerEnDemo`.
- **Un bandeau** signale le mode démonstration sur toutes les pages et indique les actions désactivées.
- **Les adresses e-mail de démonstration sont refusées sur le formulaire de connexion** : on ne peut entrer avec ces comptes que par la page `/demo`.

**Attention : ne jamais activer le mode démonstration sur une installation qui contient de vraies données.** Il donne un accès direct, sans mot de passe, aux trois rôles. Il est prévu pour le développement ou pour une instance de présentation avec des données fictives, réinitialisée régulièrement avec `php artisan migrate:fresh --seed`.

### Comptes de démonstration

Ces comptes sont créés par le seeder et sont **réservés au développement**.

| Rôle           | E-mail              | Mot de passe |
| -------------- | ------------------- | ------------ |
| Administrateur | admin@maquis.test   | password     |
| Gérant         | gerant@maquis.test  | password     |
| Employé        | employe@maquis.test | password     |

Les adresses e-mail doivent être identiques à celles de `config/demo.php`.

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

## Évolutions possibles

**À court terme**

- **Inventaire physique** : un mouvement de type « ajustement », avec justification obligatoire, pour corriger le stock après un comptage.
- **Archivage des produits** : masquer un produit qui n'est plus vendu au lieu de le supprimer, ce qui conserve son historique.
- **Export** de l'historique et de la liste des produits en PDF ou en Excel.
- **Réinitialisation du mot de passe** par e-mail.
- **Tests automatisés** (PHPUnit ou Pest) sur les règles de gestion, avec une intégration continue sur GitHub.

**À moyen terme**

- **Notifications** : e-mail, SMS ou message WhatsApp au gérant quand un produit passe sous son seuil d'alerte.
- **Statistiques** : graphiques des sorties par jour et par semaine, produits les plus vendus, produits qui se périment.
- **Prix d'achat et marges** : suivre la valeur du stock et la marge par produit.
- **Fournisseurs et bons de commande** : générer un bon de commande à partir de la liste des produits à recommander.
- **Photos des produits** et **dates de péremption** pour les denrées.
- **Journal d'audit** : qui a modifié quel produit, quand, et avec quelle valeur.

**À long terme**

- **Application installable (PWA)** avec un mode hors ligne, utile quand la connexion est instable : les mouvements sont enregistrés localement puis synchronisés.
- **Lecture de codes-barres ou de QR codes** avec la caméra du téléphone pour choisir un produit.
- **Plusieurs points de vente** ou plusieurs emplacements, avec des transferts entre eux.
- **Lien avec une caisse** pour que chaque vente crée automatiquement une sortie de stock.
- **Double authentification** pour les comptes administrateur et gérant.

## Auteur

KOUAME KOUAKOU RODRIGUE (Dryggo) · BTS Informatique, Développeur d'Applications · ESETEC
