# Migration vers Hostinger

Le site est une application **Laravel 12**. Il ne peut pas être importé comme
un site statique : il lui faut PHP 8.2+, une base MySQL, Composer et une racine
web pointée sur le dossier `public`.

Le dépôt Git : `https://github.com/Dexiste/quisolideo-project` (branche `main`).
Le code de l'application se trouve dans le sous-dossier `quisolideo-laravel/`.

## 1. Identifier l'offre

Le nom de l'offre est visible à plusieurs endroits dans hPanel :

- page d'accueil de hPanel, sur la carte de l'hébergement (Premium, Business,
  Cloud Startup, VPS…) ;
- menu **Facturation → Abonnements** ;
- e-mail de confirmation de commande.

Les étapes ci-dessous couvrent l'hébergement mutualisé (Premium/Business) et,
plus brièvement, le Cloud et le VPS.

| Offre | Git | SSH | Base MySQL | Racine web modifiable |
|---|---|---|---|---|
| Premium | selon la région | non | oui | généralement oui |
| Business | oui | oui | oui | oui |
| Cloud | oui | oui | oui | oui |
| VPS | oui | oui (root) | à installer | oui |

Si le menu **Git** n'existe pas, deux solutions de repli sont décrites plus bas.

## 2. Structure cible

```
domaines/<domaine>/
└── app/                          <- dépôt cloné
    ├── docs/
    ├── scripts/
    └── quisolideo-laravel/
        ├── public/               <- RACINE WEB
        ├── storage/
        ├── bootstrap/cache/
        └── .env
```

La racine web doit être **`.../quitolideo-laravel/public`**, jamais le dossier
`quitolideo-laravel` ni la racine du dépôt : sinon `.env`, les logs et le code
seraient exposés.

Dans hPanel : **Sites web → votre domaine → Paramètres → Dossier racine**
(le libellé varie selon l'offre), puis choisir `quitolideo-laravel/public`.

Si l'offre ne permet pas de changer la racine, créer un lien symbolique en SSH :

```bash
mv public_html public_html_old
ln -s ~/domaines/<domaine>/app/quitolideo-laravel/public public_html
```

## 3. Récupérer le code

### Avec Git (recommandé)

hPanel → **Avancé → Git** → créer un dépôt :

- URL : `https://github.com/Dexiste/quisolideo-project.git`
- branche : `main`
- dossier d'installation : `domaines/<domaine>/app`
- le dépôt est public : aucune clé SSH n'est nécessaire pour le cloner.

### Sans Git

En SSH :

```bash
cd ~/domaines/<domaine>
git clone https://github.com/Dexiste/quisolideo-project.git app
```

Ou, sans SSH : télécharger l'archive depuis GitHub
(**Code → Download ZIP**), l'envoyer avec le gestionnaire de fichiers et
l'extraire dans le dossier cible.

## 4. Base de données MySQL

hPanel → **Bases de données → MySQL** → créer une base et un utilisateur.

Noter :

- le nom de la base (souvent préfixé, ex. `u123456_quisolideo`) ;
- le nom d'utilisateur (souvent `u123456_user`) ;
- le mot de passe ;
- l'hôte : généralement `localhost`.

Créer ensuite le fichier `.env` à partir de `.env.example` :

```bash
cd ~/domaines/<domaine>/app/quisolideo-laravel
cp .env.example .env
nano .env
```

Contenu de production à adapter :

```dotenv
APP_NAME="Éditions Qui Soli Deo"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://www.<domaine>

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456_quisolideo
DB_USERNAME=u123456_user
DB_PASSWORD=<mot_de_passe_base>

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=local
LOG_CHANNEL=stack
LOG_LEVEL=warning

MAIL_MAILER=log
MAIL_FROM_ADDRESS="contact@quisolideo.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Ne pas créer de fichier `.env.local` ni `.env.production` sur le serveur : seul
`.env` doit exister. Générer la clé :

```bash
php artisan key:generate
```

## 5. Installer les dépendances et la base

En SSH, dans `quitolideo-laravel/` :

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan view:cache
```

Remarques :

- `migrate --seed` crée l'administrateur, les 7 formations et le partenaire
  ASMP. Ne l'exécuter qu'une fois ; ensuite utiliser `migrate --force`.
- Ne pas lancer `php artisan route:cache` : les routes contiennent des closures
  et Laravel refuserait de les mettre en cache. `config:cache` et `view:cache`
  suffisent.
- Si `composer` n'est pas disponible en SSH, utiliser l'outil Composer de hPanel
  ou installer Composer localement dans le dossier de l'application.
- Après chaque modification du `.env`, relancer `php artisan config:cache`.

### Permissions

```bash
chmod -R ug+rwX storage bootstrap/cache
```

Ne pas utiliser `777`. PHP tourne sous votre utilisateur chez Hostinger ; les
dossiers `storage` et `bootstrap/cache` doivent être inscriptibles.

## 6. Administrateur

- URL : `https://<domaine>/admin/entreprenariat/login`
- Identifiant créé par le seeder : `admin@quisolideo.com`
- Mot de passe par défaut : `changeme` — **à changer immédiatement**.

La commande suivante demande le nouveau mot de passe (12 caractères minimum,
saisie masquée) :

```bash
php artisan admin:password admin@quisolideo.com
```

Se déconnecter puis se reconnecter pour vérifier.

## 7. Vérifications après installation

Pages publiques :

- `/` : deux idées à égalité, citation EDBA, images et polices locales ;
- `/formations` et l'onglet EDBA (`/formations?tab=edba`) ;
- `/a-propos`, `/contact`, `/partners`, `/galerie`, `/mentions`, `/politique` ;
- `/boutique`, `/boutique/panier`, `/admin/boutique` → **404**.

Fonctionnel :

- formulaire de contact → message visible dans l'admin ;
- inscription à une formation → inscription visible dans l'admin ;
- connexion admin, modification d'une formation, envoi d'une image
  (`storage:link` nécessaire) ;
- affichage de 320 px à 1440 px, sans débordement.

Technique :

- `APP_DEBUG=false` ;
- HTTPS actif (certificat Hostinger/Let's Encrypt) ;
- `storage/logs/laravel.log` vide ou sans erreur critique ;
- aucune requête vers Google Fonts.

## 8. DNS, SSL et bascule

1. Tester d'abord le site sur l'URL temporaire fournie par Hostinger.
2. Activer le SSL sur le domaine dans hPanel.
3. Garder Vercel en production tant que la vérification n'est pas terminée.
4. Basculer le DNS (enregistrement A ou nameservers) seulement après validation.
5. Conserver la configuration Vercel quelques jours pour pouvoir revenir en
   arrière.

## 9. Mises à jour ultérieures

```bash
cd ~/domaines/<domaine>/app
git pull origin main
cd quisolideo-laravel
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan view:cache
```

## 10. Dépannage rapide

| Symptôme | Piste |
|---|---|
| Erreur 500 sur toutes les pages | `.env` absent ou incomplet, `APP_KEY` vide, permissions de `storage` |
| Toutes les pages en 404 | racine web mal pointée ou réécriture Apache inactive |
| CSS/images en 404 | racine web sur le mauvais dossier (doit être `public`) |
| Erreur de connexion MySQL | identifiants, nom de base préfixé, hôte `localhost` |
| Page blanche | passer temporairement `APP_DEBUG=true`, lire `storage/logs/laravel.log`, puis remettre `false` |
| Modification du `.env` sans effet | relancer `php artisan config:cache` |
| Mot de passe admin refusé | vérifier l'e-mail exact et relancer `admin:password` |

## 11. VPS (si l'offre est un VPS)

Installer Nginx (ou Apache), PHP 8.3-FPM, MySQL et Composer, puis configurer
un virtual host dont la racine est `.../quitolideo-laravel/public` :

```nginx
server {
    listen 80;
    server_name <domaine> www.<domaine>;
    root /home/<utilisateur>/app/quitolideo-laravel/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

Pour un VPS, ajouter la sécurisation SSH, le pare-feu et les mises à jour
système : ces sujets sortent du cadre de l'hébergement mutualisé.
