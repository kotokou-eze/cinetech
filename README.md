# CinéTech — Symfony 8 & TMA

Application de cinémathèque développée avec **Symfony 8**, **Twig 3**, **Doctrine ORM** (SQLite) et **Bootstrap 5**, reprise, sécurisée et enrichie dans le cadre de la **Maintenance Applicative (TMA)**.

## Fonctionnalités principales

- **Catalogue de films (`/catalogue`) :** consultation publique optimisée via `MovieRepository::findAllForCatalog()` (jointures Doctrine), création, modification et suppression réservées aux administrateurs (`ROLE_ADMIN`).
- **Module Legacy Box-Office (`/legacy/rapport`) — v1.0.1 :** rapport statistique issu du service `LegacyBoxOfficeService` et du contrôleur `LegacyReportController`.
- **Ma Watchlist (`/watchlist`) — v1.1.0 :** gestion personnelle des films à voir (`WatchlistItem`) avec niveau de priorité (1 à 5), note personnelle, filtrage par utilisateur (`QueryBuilder`), contrôle anti-IDOR et protection CSRF.

## Installation & Base de données (`--env=dev`)

```bash
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

## Comptes de test (`AppFixtures`)

- **Administrateur (`ROLE_ADMIN`) :** `admin@cinetech.fr` / `Admin123!`
- **Utilisateur (`ROLE_USER`) :** `user@cinetech.fr` / `User123!`

## Base de test & Lancement de PHPUnit (`--env=test`)

```bash
php bin/console doctrine:database:create --env=test --if-not-exists
php bin/console doctrine:migrations:migrate --env=test -n
php bin/console doctrine:fixtures:load --env=test -n
php bin/console cache:clear --env=test
php vendor/bin/phpunit
```

## Audit des dépendances

```bash
composer audit
```

## Stratégie Git & Branches

- **`main` :** version stable de référence (branche par défaut)
- **`develop` :** branche d'intégration continue
- **Branches dédiées (`feat/...`, `fix/...`, `hotfix/...`) :** évolutions et correctifs fusionnés via Pull Request (`Closes #XX`)

## Livrable documentaire

- **Dossier Unifié (PDF) :** disponible à la racine du dépôt (`DOSSIER_UNIFIE_CINETECH.pdf`).
