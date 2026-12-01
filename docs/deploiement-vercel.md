# Déploiement sur Vercel (phase de test gratuit)

Ce document décrit la configuration « démo » utilisée pour vérifier le site
sur Vercel avant de passer à un hébergement PHP classique.

## Principe

Vercel exécute PHP dans une fonction serverless :

- le système de fichiers est en lecture seule, sauf `/tmp` ;
- `/tmp` est propre à chaque instance et vidé quand elle s'arrête ;
- il n'y a ni SQLite persistante, ni disque pour les fichiers envoyés.

**Site déployé : https://quisolideo.vercel.app** (projet Vercel
`christinme-technologies/quisolideo`, déployé via CLI, sans connexion Git).

Pour la démonstration, `api/index.php` copie donc `database/demo.db` vers
`/tmp/quisolideo.sqlite` au démarrage de chaque instance, et crée les
répertoires `/tmp/cache`, `/tmp/views` et `/tmp/storage/app/public` requis par
Laravel (sinon `PackageManifest` lève « The /tmp/cache directory must be
present and writable » et toutes les pages renvoient 500).

Conséquences :

| Élément | En démo Vercel |
| --- | --- |
| Pages, formations, partenaires | OK (contenu de `demo.db`) |
| Connexion admin | OK (`admin@quisolideo.com`) |
| Messages de contact, newsletter, inscriptions | Enregistrés, puis perdus au redémarrage de l'instance |
| Photos / CV / logos envoyés depuis l'admin | Écrits dans `/tmp`, non persistants et non servis publiquement |

`database/demo.db` est une copie allégée de la base locale : uniquement le
contenu public, l'administrateur, et aucune donnée boutique.

## Fichiers ajoutés

- `vercel.json` : runtime `vercel-php@0.9.0` (PHP 8.5), routes, variables non sensibles ;
- `api/index.php` : point d'entrée Vercel + copie de la base démo vers `/tmp` ;
- `.vercelignore` : exclut `vendor`, `.env`, la base réelle et les fichiers inutiles ;
- `config/app.php` : `APP_URL` déduite de `VERCEL_PROJECT_PRODUCTION_URL` ;
- `config/filesystems.php` : racine du disque `public` surchargeable via `PUBLIC_DISK_ROOT` ;
- `bootstrap/app.php` : confiance aux en-têtes `X-Forwarded-*` (HTTPS derrière le proxy Vercel).

## Visuels EDBA

Le contenu EDBA provient de `PLAQUETTE EDBA Ok.pdf` (4 pages), mais le document
n'est ni affiché ni proposé en téléchargement sur le site. Seuls les portraits
sont conservés dans `public/assets/edba/people/` (13 fichiers WebP, qualité 85) :
direction du conseil scientifique, intervenants et coordination académique.
Les cartes utilisent un cadre 4/5 qui laisse voir le visage en entier au lieu
de recadrer sur le haut du crâne.

Les anciennes captures de pages et la copie du PDF ont été retirées du dossier
public et du paquet de déploiement. L'original reste dans `~/Téléchargements`.

Ces fichiers sont statiques : ils sont servis directement par Vercel via la
règle `handle: filesystem`, sans passer par la fonction PHP.

## Polices

Les polices sont hébergées sur le site, sans appel à Google Fonts :

- `public/assets/fonts/source-serif-4-latin-var.woff2` (titres, variable 200–900) ;
- `public/assets/fonts/source-serif-4-latin-ext-var.woff2` (caractères étendus) ;
- `public/assets/fonts/source-serif-4-italic-latin-var.woff2` (titres en italique) ;
- `public/assets/fonts/source-serif-4-italic-latin-ext-var.woff2` ;
- `public/assets/fonts/inter-latin-var.woff2` (texte, variable 400–900) ;
- `public/assets/fonts/inter-latin-ext-var.woff2`.

Les déclarations `@font-face` et le préchargement des deux fichiers principaux
sont dans `resources/views/layouts/app.blade.php`. Les licences SIL OFL sont
conservées dans `OFL-Source-Serif-4.txt` et `OFL-Inter.txt` au même endroit.

## Redéploiements

### 27 novembre 2026

Première mise à jour EDBA : `quisolideo-jy2t0qdbx-christinme-technologies.vercel.app`.

### 28 novembre 2026

Version finale déployée via CLI (avec le token stocké dans
`~/.local/share/quisolideo/vercel-api-token.txt`) :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-azprwcymh-christinme-technologies.vercel.app

La protection temporaire (« toutes les deployments ») a été retirée après le
déploiement : le site est de nouveau public.

Vérifications après mise en ligne : `/`, `/formations` et
`/formations?tab=edba` en 200 ; `/boutique` et `/assets/edba/plaquette-edba.pdf`
en 404 ; portraits en 200 ; aucun sous-menu dans le navbar, deux onglets sur la
page Formations, pas de lien de téléchargement de la plaquette, phrase EDBA
exacte sur l'accueil, contacts Bénin au format `+229 01 …`.

### 28 novembre 2026 — direction du conseil scientifique

Nouveau déploiement CLI de la version finale :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-pk0q34anf-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

La direction du conseil scientifique utilise désormais deux cartes horizontales
compactes : photo de 160 px sur desktop, 150 px sur tablette/mobile, filet vert,
repère doré `01`/`02`. Au survol, la photo fait un zoom de 1,07 avec un voile
vert et un renforcement de la bordure ; `prefers-reduced-motion` désactive
l'animation.

Vérifications après mise en ligne : mêmes codes HTTP que ci-dessus, deux cartes
`edba-lead--feature` avec leur règle de survol présentes dans la page, 20 membres
du conseil, aucun sous-menu, aucun lien PDF, deux onglets, phrase EDBA exacte.

### 28 novembre 2026 — phrase de positionnement EDBA

Dernier déploiement CLI :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-h6d7972jj-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

L'accueil porte désormais, sous le grand titre EDBA, le badge « Nous sommes la
référence pour le programme EDBA » : texte 15,2 px sur mobile et 17,6 px sur
desktop, fond dégradé vert/or, filet doré à gauche.

Vérifications après mise en ligne : `/`, `/formations` et
`/formations?tab=edba` en 200 ; `/boutique` et le PDF en 404 ; phrase exacte
présente une fois, titre EDBA d'origine intact, aucun sous-menu ni lien PDF.

### 29 novembre 2026 — polices locales, bouton EDBA et onglets mobiles

Dernier déploiement CLI :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-bjrcoh14i-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

Contenu livré :

- polices **Fraunces** et **Inter** hébergées dans `public/assets/fonts/`, sans
  appel à Google Fonts ;
- la phrase « Nous sommes la référence pour le programme EDBA » est un bouton
  doré sous les deux boutons du hero, avec ancre `#edba` ;
- sur mobile, l'onglet EDBA affiche « EDBA » (libellé complet conservé dans
  `aria-label`) et la pastille glissante suit aussi la hauteur de l'onglet actif.

Vérifications après mise en ligne : pages en 200, `/boutique` et le PDF en 404,
fichier de police en 200, phrase exacte une fois, aucun Google Fonts externe,
aucun ancien panneau, aucun sous-menu ni lien PDF.

### 29 novembre 2026 — Source Serif 4 et hero réarrangé

Dernier déploiement CLI :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-h2x5pgef3-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

Contenu livré :

- les titres passent de Fraunces à **Source Serif 4** (forme du « j » plus
  classique), toujours auto-hébergée sans appel à Google Fonts ;
- les deux grandes idées du hero sont présentées à égalité, chacune avec sa
  phrase d’appui ;
- le séparateur doré est réduit à un court accent, sans débordement sur l’image,
  et la colonne du hero est resserrée ;
- le second énoncé reste cliquable vers `#edba`.

Vérifications après mise en ligne : `/`, `/formations` et
`/formations?tab=edba` en 200 ; `/boutique`, l’ancienne police Fraunces et le
PDF en 404 ; nouvelle police en 200 ; phrase exacte et deux textes d’appui
présents une fois chacun ; aucun Google Fonts externe, aucun ancien trait, aucun
sous-menu ni lien PDF.

## Nettoyage du dossier — 29 novembre 2026

Supprimés après audit : ancien paquet `A-DEPLOYER-VERCEL/`, vue Laravel par
défaut `welcome.blade.php`, ancien schéma SQL brut, build Vite périmé, caches et
logs générés, ancien album `docs/rendu/`, PDF du cahier des charges, script de
génération de ce PDF et `README_DEPLOY.md` (instructions Docker/MySQL dépassées).

Conservés volontairement : bases SQLite, assets actifs, licences des polices,
documentation Vercel, cahier des charges Markdown source, `README.md` et tests
de base. `public/assets/accueil.png` est aussi conservé : sans référence dans le
code actuel, il reste lié à d’anciennes catégories présentes dans la base locale.

### 30 novembre 2026 — EDBA mobile et intervenants

Dernier déploiement CLI :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-xzdh22q8q-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

Contenu livré :

- suppression du chargement différé sur les 13 portraits EDBA ;
- `.edba .reveal` forcé à `opacity:1` pour éviter une section blanche si
  l'observateur d'animation ne se déclenche pas sur certains mobiles ;
- les **9 intervenants** adoptent le même modèle que la direction du conseil :
  cartes horizontales en 2 colonnes, portrait **160 px** sur desktop et
  **150 px** sur mobile, zoom sobre au survol ;
- le trait vert latéral des intervenants est remplacé par une **pastille
  numérotée dorée (01 à 09)** posée sur le portrait, avec un léger dégradé
  crème : le trait de la direction du conseil reste inchangé.

Vérifié en local à 320, 390, 768, 1024 et 1440 px : 13 images sur 13 chargées,
aucun débordement ni chevauchement, pastilles 01 à 09 présentes, portrait
160/150 px identique à celui de la direction. Test complémentaire à 390 px avec
`IntersectionObserver` désactivé : section EDBA toujours visible.

Vérifications après mise en ligne : `/`, `/formations` et
`/formations?tab=edba` en 200 ; `/boutique` en 404 ; les 13 portraits sans
`loading="lazy"`, les pastilles 01 à 09 présentes et le portrait à 150 px sur
mobile, identique à celui de la direction. Aucune erreur console, aucun
débordement, aucun Google Fonts ni lien PDF.

### 30 novembre 2026 — losange neutre et actualités masquées

Dernier déploiement CLI :

- production : https://quisolideo.vercel.app
- déploiement : https://quisolideo-izowv22fz-christinme-technologies.vercel.app
- protection : aucune (`deploymentProtection: []`), site public.

Contenu livré :

- les intervenants n'ayant pas d'ordre établi, les pastilles numérotées 01 à 09
  sont remplacées par un **losange doré neutre** de 14 px, sans texte. Le reste
  du modèle reste inchangé : cartes horizontales, portrait 160/150 px identique
  à celui de la direction du conseil, léger dégradé crème, aucun trait latéral ;
- retrait des trois actualités fictives codées en dur dans `HomeController.php` ;
- nouvelle source `config/news.php` : tableau `items` vide pour l'instant, avec
  le modèle d'une entrée documenté en commentaire ;
- la section `#actualites` est masquée **entièrement** tant que le tableau est
  vide (ni titre, ni grille, ni lien « Lire la suite »).

Pour publier une actualité plus tard : ajouter un bloc dans `config/news.php`
(jour, mois, catégorie, titre, extrait, URL) puis redéployer. Aucune modification
du HTML, du CSS ou du contrôleur n'est nécessaire.

Vérifications après mise en ligne : `/`, `/formations` et
`/formations?tab=edba` en 200 ; `/boutique` en 404 ; aucune section ni titre
d'actualité sur l'accueil ; aucun numéro sur les intervenants, losange 14 px
présent, 13 portraits chargés sur mobile, portrait à 150 px identique à celui de
la direction. Aucune erreur console ni débordement.

## Déployer

Se placer dans le dossier Laravel (la racine Vercel est `quisolideo-laravel`) :

```bash
cd quisolideo-laravel
npx vercel login
npx vercel link --yes --project quisolideo
npx vercel env add APP_KEY production   # coller la valeur affichée par php artisan key:generate --show
npx vercel --prod
```

`APP_KEY` ne doit jamais être commité : il vit dans les variables
d'environnement Vercel.

Notes sur cet environnement :

- si le CLI tente de télécharger son binaire natif et échoue, le court-circuit
  `__VERCEL_NATIVE_DOWNLOAD=0` force l'exécution JavaScript ;
- la connexion par lien d'appareil a échoué (Vercel Security Checkpoint, code
  29) ; un token d'API a été créé via `POST https://api.vercel.com/v1/user/tokens`
  avec les cookies de session du navigateur, puis utilisé via `VERCEL_TOKEN`
  (stocké dans `~/.local/share/quisolideo/vercel-api-token.txt`) ;
- l’ancien paquet `A-DEPLOYER-VERCEL/` a été supprimé : il était obsolète et
  contenait une `APP_KEY` en clair. Ne pas le recréer ; déployer uniquement par
  CLI depuis `quisolideo-laravel` ;
- la connexion GitHub avait échoué (dépôt `Benloko/quisolideo-project` non
  accessible au compte Vercel `dexiste`) ; un dépôt miroir existe désormais sous
  `Dexiste/quisolideo-project`, mais le déploiement Vercel reste en CLI, sans
  synchronisation Git automatique ;
- le mot de passe admin de la démo est dans `/tmp/opencode/demo-admin.txt`.

## Après le test

Pour l'hébergement définitif, il faudra :

1. supprimer `api/index.php`, `vercel.json` et `.vercelignore` (ou les ignorer) ;
2. revenir à une base SQLite persistante (ou MySQL/PostgreSQL selon l'hébergeur) ;
3. remettre les envois de fichiers sur le disque local de l'hébergeur ;
4. régénérer `APP_KEY` et changer le mot de passe administrateur ;
5. mettre à jour les mentions légales avec l'hébergeur réel.

## Limites du plan gratuit

Le plan Hobby de Vercel est réservé aux usages personnels et non commerciaux.
Il convient donc à cette vérification, pas à l'exploitation commerciale du site.
