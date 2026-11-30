# Portfolio — Enzo Fournier

Code source de mon portfolio personnel et de son back-office d'administration, développé en PHP 8.2 / MySQL et déployé sous Docker derrière Traefik.

## Fonctionnalités

- **Pages publiques** : accueil (profil, stack technique interactive, centres d'intérêt, projets à la une, formation), catalogue `/projects` avec recherche et filtres à facettes synchronisés dans l'URL, fiches détaillées `/project-detail/{id}` avec galerie et support Markdown, page `/about` avec récupération des dépôts GitHub, `/price`, `/contact` (EmailJS + honeypot) et `/legal-mention`.
- **Back-office `/admin`** : tableau de bord avec graphique de visites sur 30 jours (Chart.js), gestion complète des projets (multi-images par glisser-déposer, ordre à la une, catégories et tags), compétences, passions, page À propos, tarifs, CV PDF et sécurité du compte.
- **Sécurité & exploitation** : authentification avec limitation de tentatives (rate-limiting par IP), jetons CSRF sur tous les formulaires POST, codes de secours à usage unique (`/recover`), migrations SQL versionnées et génération automatique de `sitemap.xml` / `robots.txt`.

## Stack technique

- **Backend** : PHP 8.2 (Apache), architecture MVC maison, `bramus/router`, `erusev/parsedown`
- **Base de données** : MySQL 8.0 (PDO + migrations dans `sql/migrations/`)
- **Frontend** : HTML5, CSS sur mesure (Ink-charbon + accent ambre, IBM Plex Sans & Mono), Bootstrap 5 (grille & utilitaires), Bootstrap Icons, JavaScript vanilla, Chart.js
- **Infrastructure** : Docker & Docker Compose, Traefik en production

## Lancer en développement (Docker)

### Prérequis

- Docker Desktop (ou Docker Engine + Compose v2)

### 1. Configurer l'environnement

Copier `.env.example` vers `.env` et adapter les valeurs si besoin :

```bash
cp .env.example .env
```

Les variables principales :

| Variable | Rôle |
| --- | --- |
| `NAME` | Préfixe des conteneurs et du sous-domaine en prod |
| `MYSQL_DATABASE`, `MYSQL_USERNAME`, `MYSQL_PASSWORD`, `MYSQL_ROOT_PASSWORD` | Accès MySQL |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Compte admin créé automatiquement au premier boot si la table `user` est vide |
| `PMA_BASIC_AUTH` | Authentification HTTP Traefik devant phpMyAdmin en prod (`$` doublés en `$$`) |
| `DB_REGENERATE` | Mettre à `true` pour régénérer `includes/db.php` au démarrage |

### 2. Démarrer la stack locale

L'overlay `dev/docker-compose.yml` monte le code source à chaud, active `display_errors` et expose les ports uniquement sur `127.0.0.1` (sans Traefik) :

```bash
docker compose -f docker-compose.yml -f dev/docker-compose.yml up -d --build
```

Services accessibles en local :

- **Site** : `http://127.0.0.1:8082`
- **phpMyAdmin** : `http://127.0.0.1:8081`
- **MySQL** : `127.0.0.1:3306`

### Commandes utiles en dev

```bash
# Suivre les logs de l'application
docker compose -f docker-compose.yml -f dev/docker-compose.yml logs -f app

# Arrêter les conteneurs (conserve la base)
docker compose -f docker-compose.yml -f dev/docker-compose.yml down

# Réinitialiser le mot de passe admin en CLI
docker compose exec app php sql/reset_admin.php
```

## Déploiement en production

Le `docker-compose.yml` racine cible un réseau externe Traefik (`web`) avec TLS automatique. Le script `deploy.sh` met à jour le dépôt depuis `main` puis reconstruit et relance la stack :

```bash
./deploy.sh
```

Les migrations SQL situées dans `sql/migrations/` sont exécutées au démarrage par `docker/entrypoint.sh` via `sql/migrate.php`.

## Structure du projet

```text
mon_portfolio/
├── assets/
│   ├── css/style.css              # Design system et styles globaux
│   ├── docs/                      # CV PDF, compteur, caches GitHub
│   ├── img/                       # Favicon et images des projets
│   └── js/                        # Modales accueil, drag & drop, tag-input, icon-picker
├── controllers/                   # Contrôleurs publics et administration
├── dev/                           # Overlay Docker Compose et config PHP de dev
├── docker/                        # Entrypoint et php.prod.ini
├── includes/                      # Header, footer, BDD, session, CSRF, SEO, Markdown
├── sql/
│   ├── migrations/                # Migrations SQL numérotées (000 à 019)
│   ├── migrate.php                # Exécuteur de migrations
│   └── reset_admin.php            # Réinitialisation CLI du compte admin
├── views/
│   ├── partials/                  # Fragments réutilisables (accueil, cartes, formulaires)
│   └── *.php                      # Vues publiques, erreurs (403/404/418/500) et admin
├── composer.json
├── deploy.sh
├── docker-compose.yml
├── Dockerfile
├── index.php
└── routes.php
```
