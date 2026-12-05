# CinéTech — Symfony 8 & TMA

Application de cinémathèque développée avec **Symfony 8**, **Twig 3**, **Doctrine ORM** (SQLite) et **Bootstrap 5**, reprise et fiabilisée dans le cadre de la **Maintenance Applicative (TMA)**.

## Installation & Base de données (`--env=dev`)

```bash
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n


## Comptes de test (`AppFixtures`)

- **Administrateur (`ROLE_ADMIN`)** : `admin@cinetech.fr` / `Admin123!`
- **Utilisateur (`ROLE_USER`)** : `user@cinetech.fr` / `User123!`

## Base de test & Lancement de PHPUnit (`--env=test`)

bash
php bin/console doctrine:database:create --env=test --if-not-exists
php bin/console doctrine:migrations:migrate --env=test -n
php bin/console doctrine:fixtures:load --env=test -n
php bin/phpunit


## Audit des dépendances

bash
composer audit


## Stratégie Git & Branches

- `main` : version stable
- `develop` : branche d'intégration
- Branches dédiées (`feat/...`, `fix/...`, `hotfix/...`) fusionnées via **Pull Request** (`Closes #XX`)
