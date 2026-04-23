# Repartition professionnelle du projet SymPet pour un binome

## 1. Objectif

Ce document propose une organisation de travail professionnelle pour realiser le mini-projet `SymPet` en binome.

Il couvre :

- la repartition detaillee des taches ;
- l'ordre de realisation ;
- la strategie Git ;
- les conventions de branches ;
- les conventions de messages de commit ;
- la methode de collaboration entre les deux membres.

Dans ce document :

- `Etudiant A` = toi
- `Etudiant B` = ton binome

## 2. Strategie de travail recommandee

Pour eviter les conflits et garder un rythme propre, il faut travailler par lots fonctionnels.

La bonne approche est :

1. definir ensemble la base technique et le modele de donnees ;
2. separer les modules en domaines presque independants ;
3. integrer chaque fonctionnalite dans `develop` apres verification ;
4. garder `main` uniquement pour les versions stables.

## 3. Strategie Git recommandee

### Branches principales

- `main`
  - contient uniquement les versions stables et presentables
- `develop`
  - contient l'integration continue du projet

### Branches de travail

- `feature/...`
  - pour les nouvelles fonctionnalites
- `fix/...`
  - pour les corrections de bugs
- `docs/...`
  - pour la documentation, UML, README, rapport
- `refactor/...`
  - pour les ameliorations internes sans changement fonctionnel
- `test/...`
  - pour les tests automatises

### Regles importantes

- ne jamais coder directement dans `main`
- eviter de coder directement dans `develop`
- chaque tache doit avoir sa propre branche
- chaque fusion vers `develop` doit etre relue par l'autre membre
- avant chaque nouvelle branche : faire un pull de `develop`

## 4. Convention de nommage des branches

Exemples conseilles :

- `feature/auth-registration`
- `feature/auth-email-verification`
- `feature/product-catalog`
- `feature/product-search`
- `feature/admin-product-crud`
- `feature/admin-category-crud`
- `feature/cart-management`
- `feature/checkout-order-flow`
- `feature/payment-integration`
- `feature/order-history`
- `feature/admin-dashboard`
- `feature/admin-user-management`
- `fix/cart-total-calculation`
- `docs/use-case-diagram`
- `docs/class-diagram`

## 5. Convention de messages de commit

La meilleure option est d'utiliser une forme simple de `Conventional Commits`.

Format recommande :

```text
type(scope): description courte
```

### Types a utiliser

- `feat` : nouvelle fonctionnalite
- `fix` : correction de bug
- `docs` : documentation
- `refactor` : refactorisation
- `style` : style ou mise en page sans logique
- `test` : tests
- `chore` : configuration, dependances, environnement

### Exemples de bons commits

```text
chore(symfony): initialize Symfony project structure
chore(git): add gitignore and base repository rules
docs(architecture): add MVC project structure document
feat(auth): add user registration form
feat(auth): add email verification workflow
feat(product): add catalog listing page
feat(product): add search by name and category
feat(cart): add add-to-cart and quantity update flow
feat(order): create order from active cart
feat(payment): add payment mode selection
feat(admin-product): add CRUD for products
feat(admin-category): add CRUD for categories
feat(admin-order): add order status management
feat(dashboard): add revenue and order analytics
fix(cart): prevent adding quantity greater than stock
fix(order): block checkout when cart is empty
refactor(service): extract order total calculation
test(cart): cover cart total calculation
test(order): add checkout workflow tests
```

### Regles a respecter pour les commits

- un commit = une idee claire
- ne pas faire de commit trop gros
- le message doit decrire ce qui a ete fait, pas ce qu'on va faire
- eviter les messages vagues comme :
  - `update`
  - `modification`
  - `work`
  - `final version`

## 6. Repartition globale des responsabilites

Pour reduire les conflits, je recommande la repartition suivante.

### Etudiant A - toi

Tu prends le socle technique et le noyau metier public :

- initialisation technique du projet Symfony
- architecture MVC
- authentification et securite
- gestion des comptes
- catalogue produit cote client
- recherche produit
- CRUD admin des produits et categories

### Etudiant B - ton binome

Il prend le flux e-commerce transactionnel et l'administration metier :

- panier
- validation du panier
- commande
- paiement
- historique des commandes
- gestion admin des commandes
- dashboard et statistiques
- gestion admin des utilisateurs

Cette repartition est bonne car :

- tu poses les bases du projet ;
- ton binome implemente le tunnel de vente ;
- les conflits de fichiers sont reduits ;
- chaque membre a un bloc coherent a presenter.

## 7. Taches communes a faire ensemble au debut

Avant la vraie separation, il faut faire une phase de cadrage commune.

### Tache C1 - Definition finale du besoin

**Responsables**

- Etudiant A
- Etudiant B

**Objectif**

- relire le cahier des charges
- valider les fonctionnalites obligatoires
- distinguer obligatoire / bonus

**Branche**

- `docs/project-scope`

**Commits possibles**

```text
docs(scope): define mandatory and optional features
docs(scope): add initial project backlog
```

### Tache C2 - Conception UML et architecture

**Responsables**

- Etudiant A
- Etudiant B

**Objectif**

- valider diagramme de classes
- valider diagramme de cas d'utilisation
- fixer la structure MVC

**Branche**

- `docs/uml-and-architecture`

**Commits possibles**

```text
docs(uml): add class diagram
docs(uml): add use case diagram
docs(architecture): add MVC structure and module split
```

### Tache C3 - Organisation du depot Git

**Responsables**

- Etudiant A

**Relecture**

- Etudiant B

**Objectif**

- creer la structure du depot
- definir `main` et `develop`
- ajouter README
- definir la convention de branches et commits

**Branche**

- `chore/repository-setup`

**Commits possibles**

```text
chore(repo): initialize repository workflow
docs(readme): add installation and collaboration guide
docs(git): add branch and commit conventions
```

## 8. Repartition detaillee par taches

## Bloc A - Etudiant A

### A1 - Initialisation technique Symfony

**Priorite**

- tres haute

**Dependances**

- aucune

**Objectif**

- installer Symfony
- configurer Twig, Doctrine, Security, Form, Validator, Mailer, Migrations
- creer la structure initiale MVC

**Branche**

- `feature/symfony-bootstrap`

**Commits conseilles**

```text
chore(symfony): initialize Symfony application
chore(config): add doctrine and twig configuration
chore(structure): create base MVC folders
```

### A2 - Configuration base de donnees et entites coeur

**Priorite**

- tres haute

**Dependances**

- A1

**Objectif**

- creer les entites :
  - `User`
  - `Produit`
  - `Categorie`
  - `Commande`
  - `LigneCommande`
  - `Panier`
  - `LignePanier`
  - `Paiement`
- generer les migrations

**Branche**

- `feature/domain-model-core`

**Commits conseilles**

```text
feat(entity): add user and product entities
feat(entity): add cart and order entities
feat(entity): add payment entity and enums
chore(migration): generate initial database schema
```

### A3 - Authentification et gestion des comptes

**Priorite**

- tres haute

**Dependances**

- A2

**Objectif**

- inscription
- login
- logout
- verification email
- reinitialisation du mot de passe

**Branche**

- `feature/auth-security`

**Commits conseilles**

```text
feat(auth): add registration flow
feat(auth): add login and logout
feat(auth): add email verification workflow
feat(auth): add password reset flow
```

### A4 - Catalogue produit cote client

**Priorite**

- haute

**Dependances**

- A2

**Objectif**

- afficher la liste des produits
- afficher les details d'un produit
- afficher image, nom, prix, stock, categorie

**Branche**

- `feature/front-product-catalog`

**Commits conseilles**

```text
feat(product): add product listing page
feat(product): add product details page
style(product): improve product card and details layout
```

### A5 - Recherche et filtre par categorie

**Priorite**

- haute

**Dependances**

- A4

**Objectif**

- recherche par nom
- filtre par categorie

**Branche**

- `feature/product-search`

**Commits conseilles**

```text
feat(search): add product search by name
feat(search): add filter by category
fix(search): preserve filters in pagination and navigation
```

### A6 - Administration des produits

**Priorite**

- haute

**Dependances**

- A2

**Objectif**

- CRUD des produits
- upload d'image
- gestion du stock

**Branche**

- `feature/admin-product-crud`

**Commits conseilles**

```text
feat(admin-product): add product creation form
feat(admin-product): add product update and delete actions
feat(admin-product): add stock and image management
```

### A7 - Administration des categories

**Priorite**

- haute

**Dependances**

- A2

**Objectif**

- CRUD des categories

**Branche**

- `feature/admin-category-crud`

**Commits conseilles**

```text
feat(admin-category): add category creation and listing
feat(admin-category): add category update and delete
```

### A8 - Validation et tests du bloc A

**Priorite**

- moyenne

**Dependances**

- A3 a A7

**Objectif**

- tester securite
- tester recherche
- tester CRUD admin produits/categories

**Branche**

- `test/block-a-validation`

**Commits conseilles**

```text
test(auth): add registration and login tests
test(product): add product search tests
test(admin): add product and category crud tests
```

## Bloc B - Etudiant B

### B1 - Gestion du panier

**Priorite**

- tres haute

**Dependances**

- A2

**Objectif**

- ajout au panier
- consultation panier
- modification quantites
- suppression de ligne
- calcul du total

**Branche**

- `feature/cart-management`

**Commits conseilles**

```text
feat(cart): add cart entity workflow
feat(cart): add add-to-cart action
feat(cart): add quantity update and line removal
feat(cart): add total calculation
```

### B2 - Validation du panier et creation de commande

**Priorite**

- tres haute

**Dependances**

- B1
- A2

**Objectif**

- valider panier
- creer commande
- creer lignes de commande
- decrementation du stock

**Branche**

- `feature/checkout-order-flow`

**Commits conseilles**

```text
feat(order): create order from active cart
feat(order): persist order lines from cart items
feat(order): update product stock after checkout
fix(order): block checkout when stock is insufficient
```

### B3 - Paiement

**Priorite**

- haute

**Dependances**

- B2

**Objectif**

- choix du mode de paiement
- paiement a la livraison
- simulation ou integration Stripe

**Branche**

- `feature/payment-flow`

**Commits conseilles**

```text
feat(payment): add payment mode selection
feat(payment): add payment entity and status tracking
feat(payment): integrate stripe checkout
fix(payment): handle failed payment response
```

### B4 - Historique des commandes client

**Priorite**

- haute

**Dependances**

- B2

**Objectif**

- liste des commandes du client
- detail d'une commande

**Branche**

- `feature/order-history`

**Commits conseilles**

```text
feat(order-history): add customer order history page
feat(order-history): add order details page
```

### B5 - Administration des commandes

**Priorite**

- haute

**Dependances**

- B2

**Objectif**

- voir commandes en attente, en cours, completees
- changer le statut d'une commande

**Branche**

- `feature/admin-order-management`

**Commits conseilles**

```text
feat(admin-order): add order listing by status
feat(admin-order): add order details in admin panel
feat(admin-order): add order status update actions
```

### B6 - Dashboard administrateur

**Priorite**

- moyenne

**Dependances**

- B5
- A6
- A7

**Objectif**

- produit le plus vendu
- nombre de commandes par periode
- chiffre d'affaires
- nombre de clients

**Branche**

- `feature/admin-dashboard`

**Commits conseilles**

```text
feat(dashboard): add revenue indicators
feat(dashboard): add orders by period chart
feat(dashboard): add top selling products widget
feat(dashboard): add customer count card
```

### B7 - Gestion admin des utilisateurs

**Priorite**

- moyenne

**Dependances**

- A3

**Objectif**

- consulter utilisateurs
- modifier utilisateur
- supprimer utilisateur

**Branche**

- `feature/admin-user-management`

**Commits conseilles**

```text
feat(admin-user): add customer listing page
feat(admin-user): add user edit action
feat(admin-user): add user deletion flow
```

### B8 - Validation et tests du bloc B

**Priorite**

- moyenne

**Dependances**

- B1 a B7

**Objectif**

- tester panier
- tester checkout
- tester paiement
- tester historique commande

**Branche**

- `test/block-b-validation`

**Commits conseilles**

```text
test(cart): add cart workflow tests
test(order): add checkout and order history tests
test(payment): add payment state tests
test(admin-order): add admin order management tests
```

## 9. Taches transversales a partager

Certaines taches doivent etre partagees ou revues par les deux membres.

### T1 - UI commune et layout global

**Responsable principal**

- Etudiant A

**Support**

- Etudiant B

**Branche**

- `feature/shared-layout`

**Commits possibles**

```text
feat(ui): add base layout and navigation
feat(ui): add shared flash messages and footer
style(ui): align front and admin layouts
```

### T2 - Emails systeme

**Responsable principal**

- Etudiant B

**Support**

- Etudiant A

**Branche**

- `feature/email-notifications`

**Commits possibles**

```text
feat(email): add verification email template
feat(email): add password reset email template
feat(email): add order confirmation email template
```

### T3 - README et documentation finale

**Responsables**

- Etudiant A
- Etudiant B

**Branche**

- `docs/final-project-docs`

**Commits possibles**

```text
docs(readme): add project setup and run instructions
docs(report): add feature summary and screenshots
docs(api): document routes and modules
```

### T4 - Tests finaux et stabilisation

**Responsables**

- Etudiant A
- Etudiant B

**Branche**

- `fix/final-stabilization`

**Commits possibles**

```text
fix(app): resolve final integration issues
test(app): add regression checks before delivery
refactor(app): clean unused code before release
```

## 10. Planning recommande par phases

## Phase 1 - Cadrage et base technique

**Duree**

- 2 a 3 jours

**Taches**

- C1
- C2
- C3
- A1
- A2

**Sortie attendue**

- projet initialise
- base de donnees prete
- entites principales creees
- architecture validee

## Phase 2 - Fonctionnalites coeur en parallele

**Duree**

- 4 a 6 jours

**Etudiant A**

- A3
- A4
- A5

**Etudiant B**

- B1
- debut B2

**Sortie attendue**

- utilisateur peut s'inscrire et se connecter
- catalogue consultable
- panier operationnel

## Phase 3 - Tunnel de commande et administration

**Duree**

- 4 a 6 jours

**Etudiant A**

- A6
- A7

**Etudiant B**

- B2
- B3
- B4
- B5

**Sortie attendue**

- admin gere produits et categories
- client passe commande
- paiement operationnel
- historique visible

## Phase 4 - Finalisation

**Duree**

- 2 a 4 jours

**Etudiant A**

- A8
- T1
- T3

**Etudiant B**

- B6
- B7
- B8
- T2

**Ensemble**

- T4

**Sortie attendue**

- dashboard admin
- gestion des utilisateurs
- tests
- documentation finale

## 11. Procedure de travail quotidienne

Chaque jour, appliquez cette methode :

1. faire un point rapide de 10 minutes ;
2. verifier les taches en cours ;
3. choisir une branche par tache ;
4. coder localement ;
5. faire des commits petits et propres ;
6. pousser la branche ;
7. faire relire par l'autre ;
8. merger dans `develop` ;
9. tester l'integration.

## 12. Regles de revue entre binomes

Quand l'un des deux termine une branche :

- il pousse la branche ;
- il envoie a l'autre un court resume :
  - fonctionnalite
  - fichiers touches
  - points a verifier
- l'autre teste et relit ;
- ensuite seulement, la branche est fusionnee.

## 13. Ce qu'il faut eviter absolument

- travailler tous les deux sur la meme grosse fonctionnalite en meme temps
- modifier directement `main`
- faire un seul gros commit en fin de semaine
- laisser du code non teste dans `develop`
- utiliser des noms de branches vagues
- utiliser des messages de commit flous

## 14. Version courte de la repartition

### Toi

- base Symfony et architecture MVC
- base de donnees et entites
- auth et comptes
- catalogue et recherche
- CRUD admin produits
- CRUD admin categories
- documentation technique

### Ton binome

- panier
- commande
- paiement
- historique commandes
- admin commandes
- dashboard
- admin utilisateurs
- emails et tests du tunnel e-commerce

## 15. Recommendation finale

Si vous voulez travailler comme une vraie equipe pro, adoptez ce schema simple :

- `main` = stable
- `develop` = integration
- `feature/...` = une fonctionnalite
- petits commits clairs
- relecture croisee avant merge

La meilleure combinaison pour votre projet est :

- toi : fondation + securite + catalogue + gestion produit
- binome : panier + commande + paiement + administration metier

Cette division est equilibree, limite les conflits et facilite la soutenance parce que chacun peut expliquer un bloc fonctionnel complet.
