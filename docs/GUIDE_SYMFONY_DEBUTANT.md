# Guide Symfony debutant

Hedha guide sghir bech y3awnek tebda tkhdem 3ala projet Symfony mte3ek b sur.

## 1. Les commandes li lazmek ta3refhom

### Commandes generales

- `php bin/console`
  Twarek toutes les commandes disponibles fi Symfony.
  Ken PHP global mte3ek ma y9rach `php.ini`, tnajjem esta3mel `php-local.bat bin/console`.

- `php bin/console about`
  Ywarik version Symfony, PHP, environment, cache, logs.

- `php bin/console debug:router`
  Ywarik les routes eli mawjoudin fi projet.

- `php bin/console cache:clear`
  Tfasakh cache ken fama mochkel wala tabdil ma dhaharch.

- `composer install`
  Tinstalli les dependances mta3 projet.
  Ken Composer y9ollek elli `openssl` mahouche disponible, d5ol lel dossier projet w esta3mel `composer-local.bat install`.

- `composer update`
  T7adheth les dependances. Ma testa3milhech dima, khater tnajem tbaddel versions.

### Lancement du projet

- `symfony serve`
  Ahsen tarekha ken 3andek Symfony CLI mnasab.

- `php -S 127.0.0.1:8000 -t public`
  Alternative simple ken ma 3andekch Symfony CLI.

- `docker compose up -d`
  Fi hedha projet fama PostgreSQL fi `compose.yaml`, donc commande hedhi tnajjem tlaunchi base de donnees.

### Creation de code

- `php bin/console make:controller NomController`
  Ycrei controller + template.

- `php bin/console make:entity`
  Ycrei Entity bech t5azen data fel base.

- `php bin/console make:migration`
  Ywalli tabdilat Entity en fichier migration.

- `php bin/console doctrine:migrations:migrate`
  Ytab9a migrations 3al base de donnees.

- `php bin/console make:crud`
  Ygeneri CRUD basic si 3andek Entity.

### Debug et verification

- `php bin/console debug:container`
  Ywarik services mta3 Symfony.

- `php bin/console debug:autowiring`
  Ywarik chnowa tnajjem ta3mel injection automatique.

- `php bin/console lint:twig templates`
  Yverifi templates Twig.

- `php bin/phpunit`
  Ylanci tests.

## 2. Structure mta3 hedha projet

### `src/`

Hna code PHP principal.

- `src/Controller/`
  Hna controllers. Kol controller yestanna request, ya3mel logique, ba3d yrenderi template.

  Tawa 3andek:
  - `TestController.php` -> route `/verifier/`
  - `GammeController.php` -> route `/gamme`
  - `ArticleController.php` -> route `/article/lister`

### `templates/`

Hna vues Twig.

- `templates/base.html.twig`
  Hedhi layout principale.

- `templates/test/index.html.twig`
  Vue mta3 `TestController`.

- `templates/gamme/Lister.html.twig`
  Vue mta3 `GammeController`.

- `templates/article/lister.html.twig`
  Vue mta3 `ArticleController`.

### `config/`

Hna configuration.

- `config/routes.yaml`
  M9oul elli routes mta3 controllers yet9raw automatiquement mel `#[Route(...)]`.

- `config/packages/doctrine.yaml`
  Configuration Doctrine ORM.

- `config/services.yaml`
  Configuration des services et autowiring.

### `public/`

Hedha dossier public eli serveur web yod5olou.

- `public/index.php`
  Entry point mta3 application.

- `public/css/`
  CSS public direct.

### `assets/`

Hna assets frontend (JS/CSS) eli yesta3melhom importmap / asset mapper.

### `.env`

Fih variables d'environnement kif `APP_ENV` w `DATABASE_URL`.

### `migrations/`

Fih fichiers migrations mta3 base de donnees.

### `tests/`

Fih les tests.

### `var/`

Fih cache et logs. Ma tmassehch yedawiyan illa ken ta3ref chnowa ta3mel.

## 3. Kifech request temchi fi Symfony

Flow normal:

1. User yod5ol URL, par exemple `/verifier/`.
2. Symfony ychouf route fi controller via `#[Route('/verifier/', name: 'app_test')]`.
3. Il appelle `TestController::index()`.
4. Controller y7adher data.
5. `render()` teb3ath data lel template Twig.
6. Twig y5arrej HTML.
7. Browser yaffichi page.

Donc logique simple hiya:

`Route -> Controller -> Template`

Ken fama base de donnees, twalli:

`Route -> Controller -> Entity/Repository -> Template`

## 4. Exemple men projetek

Fi `TestController.php` fama:

- `#[Route('/verifier/', name: 'app_test')]`
  Hedhi hiya route. Ya3ni ken temchi lel `/verifier/`, Symfony y3ayet lel methode `index`.

- `return $this->render('test/index.html.twig', [...])`
  Hna controller y7ell template `templates/test/index.html.twig` w yab3athlou data.

Fi `GammeController.php` fama tableau:

- `['ordinateur', 'imprimante', 'scanner', 'souris', 'clavier']`

Ba3d yeb3athou lel template `templates/gamme/Lister.html.twig`.

Fi `ArticleController.php` fama liste d'articles hard-coded, ba3d filtre par auteur bel query string.

Exemple:

- `/article/lister`
- `/article/lister?auteur=Ahmed`

## 5. Kifech tkhdem 3ala projet men 0

### Etape 1: installer dependances

```bash
composer install
```

Ken tetsadlek erreur `The openssl extension is required`, esta3mel:

```bash
composer-local.bat install
```

Hedhi wrapper sghira fi dossier `SymBook_DSI2_G1_2026/` tforce PHP y9ra `php.ini` locale mta3 projet.

### Etape 2: lancer la base de donnees si t7eb testi Doctrine

```bash
docker compose up -d
```

Projet hedha mheya base PostgreSQL fi `.env`:

```env
DATABASE_URL="postgresql://app:!ChangeMe!@127.0.0.1:5432/app?serverVersion=16&charset=utf8"
```

### Etape 3: lancer le serveur

Option 1:

```bash
symfony serve
```

Option 2:

```bash
php -S 127.0.0.1:8000 -t public
```

### Etape 4: verifier les routes

```bash
php bin/console debug:router
```

Tawa fi projetek fama deja:

- `/verifier/`
- `/gamme`
- `/gamme/`
- `/article/lister`

### Etape 5: zid page jdida

1. Cree controller:

```bash
php bin/console make:controller ProduitController
```

2. Symfony ycreilek controller + template.
3. Zid route fi attribute `#[Route(...)]`.
4. Hott logique fil controller.
5. Affichi data fi Twig.

## 6. Workflow s7i7 bech ma tetaffech

Quand t7eb ta3mel feature jdida:

1. T3aref route.
2. Tekteb controller.
3. Ken fama affichage, ta3mel template Twig.
4. Ken fama data persistante, ta3mel Entity.
5. Ta3mel migration.
6. Ttesti fil browser.
7. Tverifi erreurs bel terminal w `var/log/`.

## 7. Chnoua ta7fed tawwa bil priority

Ihfed hedhouma lawlin:

1. `php bin/console`
2. `php bin/console debug:router`
3. `php bin/console make:controller NomController`
4. `php bin/console make:entity`
5. `php bin/console make:migration`
6. `php bin/console doctrine:migrations:migrate`
7. `php bin/console cache:clear`
8. `composer install`
9. `docker compose up -d`
10. `php bin/phpunit`

## 8. Nsi7a sghira

Ma t7awelch ta7fed kol chay marra wa7da.

Ibda befhem hedha cycle:

`URL -> Route -> Controller -> Template -> Browser`

Ba3d zidhom:

`Entity -> Migration -> Database`

Ken fhemthom, bch twalli Symfony wadha7 barcha.
