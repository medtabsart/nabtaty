# NABTATY

Marketplace agricole (Laravel 13, PHP 8.3) : produits, commandes, emplois, formations et diagnostic de plantes par IA.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows : type nul > database\database.sqlite
php artisan migrate --seed       # crée les catégories et le compte administrateur
php artisan storage:link         # nécessaire pour afficher les images des produits
php artisan serve
```

## Configuration (`.env`)

| Variable | Rôle |
|---|---|
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Compte admin créé par le seeder. Sans mot de passe, un mot de passe aléatoire est affiché une fois. |
| `GEMINI_API_KEY` | Clé pour le diagnostic des plantes. |
| `GEMINI_MODEL` | Modèle utilisé (par défaut `gemini-3.8-flash`). |
| `MAIL_*` | Par défaut les e-mails (réinitialisation) sont écrits dans `storage/logs`. |

## Rôles

- **Acheteur** : panier, commandes, wishlist, réclamations
- **Vendeur** : produits (validés par l'admin), commandes reçues
- **Travailleur** : profil, candidatures
- **Admin** : utilisateurs, produits, catégories, commandes, emplois, formations, réclamations

## Tests

```bash
php artisan test
```
