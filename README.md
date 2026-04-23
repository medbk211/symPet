# SymPet

SymPet est un projet Symfony 8 initialise pour le mini-projet de gestion d'une animalerie.

Le depot contient deja la base technique suivante:

- Symfony 8
- Doctrine ORM et Migrations
- Security, Twig, Form, Validator, Mailer, Messenger
- Asset Mapper et UX Turbo
- Docker Compose pour PostgreSQL et Mailpit

## Demarrage rapide

### Prerequis

- PHP 8.4
- Composer
- Docker et Docker Compose

### Installation

```bash
composer install
docker compose up -d
```

### Lancement local

```bash
symfony serve
```

Si tu n'as pas Symfony CLI:

```bash
php -S 127.0.0.1:8000 -t public
```

### Verification

```bash
composer test
```

## Environnements

Le projet utilise les fichiers suivants:

- `.env` pour les valeurs par defaut partagees
- `.env.dev` pour les overrides de developpement
- `.env.test` pour le contexte de test
- `.env.local` pour les overrides locaux non commits
- `compose.yaml` pour PostgreSQL
- `compose.override.yaml` pour les ports locaux et Mailpit

Si tu dois definir des valeurs specifiques a ta machine ou a GitHub Actions, utilise `.env.local` ou des variables d'environnement du workflow.

## Git workflow recommande

- `main` pour les versions stables
- `develop` pour l'integration
- `feature/*` pour les nouvelles fonctionnalites
- `fix/*` pour les corrections
- `docs/*` pour la documentation
- `test/*` pour les tests automatises

Convention de commit recommandee:

```text
type(scope): description courte
```

Exemples:

```text
chore(repo): initialize repository workflow
docs(readme): add project setup and run instructions
feat(auth): add user registration form
```

## CI GitHub Actions

Le workflow `.github/workflows/ci.yml` valide le projet sur chaque push et pull request vers `main` et `develop`.

## Documentation utile

- `docs/GUIDE_SYMFONY_DEBUTANT.md`
- `docs/repartition-professionnelle-binome-sympet.md`
- `docs/configuration-architecture-mvc-sympet.md`

