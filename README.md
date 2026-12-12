# LAB 8 — API REST de produits avec Laravel

L’API permet de créer, consulter, modifier et supprimer des produits. La liste est paginée et prend en charge le tri et les filtres. Un produit peut être rattaché à une catégorie.

## Prérequis

- PHP 8.2 ou supérieur et Composer pour la version Laravel 12 de ce dépôt.
- MySQL et les extensions PHP `openssl`, `zip`, `fileinfo`, `mbstring`, `pdo_mysql`, `mysqli`, `intl` et `curl`.
- Les extensions `pdo_sqlite` et `sqlite3` pour les tests.

Pour installer PHP 8.4 sous Windows, utiliser `winget install --id PHP.PHP.8.4 -e`. Si nécessaire, copier `php.ini-development` vers `php.ini`, définir `extension_dir = "ext"` et activer les extensions. Les commandes `php --ini` et `composer diagnose` permettent de vérifier l’installation.

## Installation

Créer la base MySQL.

```sql
CREATE DATABASE IF NOT EXISTS lab8 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Dans PowerShell, exécuter les commandes suivantes. Si un fichier `.env` existe déjà, modifier ses paramètres MySQL directement.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8000
```

Renseigner l’utilisateur et le mot de passe MySQL avant la migration. Les routes API sont enregistrées dans `bootstrap/app.php`. Le seeder crée la catégorie Informatique et quinze produits pour tester la pagination.

## Requêtes et tests

Importer `postman/LAB8-Laravel-Products-API.postman_collection.json` dans Postman. La collection utilise `http://127.0.0.1:8000`. Si la base contenait déjà des catégories, renseigner l’identifiant d’Informatique dans la variable `category_id`.

La liste accepte `name`, `price_min`, `price_max`, `sort`, `direction` et `page`. Exemple de requête avec un tri sur deux colonnes.

```http
GET /api/products?sort=price,quantity&direction=desc&page=2
Accept: application/json
```

Lancer `php artisan test` pour la suite PHPUnit sur SQLite en mémoire. La collection Postman vérifie aussi les réponses 201, 204, 404 et 422.
