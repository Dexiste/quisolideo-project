# Éditions Qui Soli Deo — site officiel

Site vitrine de la maison : accueil, formations, programme EDBA, équipe
académique, partenaires et contact. Application **Laravel 12**, sans boutique.

## Contenu du dépôt

| Dossier | Rôle |
|---|---|
| `quitolideo-laravel/` | Application Laravel (code, vues, assets, base, admin) |
| `docs/` | Documentation de déploiement et présentation PDF |
| `scripts/` | Serveur de développement local |

**Racine web en production : `quitolideo-laravel/public`.**

## Démarrage local

Prérequis : PHP 8.2+, Composer, SQLite.

```bash
cd quisolideo-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
cd ..
./scripts/serve.sh
```

Le site est servi sur `http://127.0.0.1:8000`.

Compte admin créé par le seeder : `admin@quisolideo.com`. Le mot de passe par
défaut doit être changé avant toute mise en ligne :

```bash
php artisan admin:password admin@quisolideo.com
```

## Déploiement

La procédure complète est dans [`docs/deploiement-hostinger.md`](docs/deploiement-hostinger.md).

- Dépôt : `https://github.com/Dexiste/quisolideo-project` (branche `main`)
- PHP 8.2+, MySQL, Composer
- `.env` de production avec `APP_DEBUG=false`
- `php artisan migrate --seed --force`

## Présentation

Le PDF de présentation du site est dans
[`docs/presentation-quisolideo.pdf`](docs/presentation-quisolideo.pdf). Ses
sources et le script de génération sont dans `docs/presentation/`.

## Crédits

Contenu et visuels : Éditions Qui Soli Deo. Polices Source Serif 4 et Inter
auto-hébergées sous licence OFL.
