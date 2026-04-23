# Configuration de la structure du projet - Architecture MVC

## 1. Objectif

Ce document definit la structure recommandee du projet `SymPet` selon une architecture MVC adaptee a Symfony.

L'objectif est de :

- separer clairement la logique metier, l'affichage et le controle des requetes ;
- rendre le projet facile a maintenir ;
- faciliter le travail en binome ;
- preparer une base propre pour les modules e-commerce : catalogue, panier, commande, paiement, administration.

## 2. Principe MVC dans Symfony

Dans Symfony, l'architecture MVC se traduit de la maniere suivante :

- **Model** : `Entity`, `Repository`, `Service`, `Form`, `DTO`, `Enum`
- **View** : fichiers Twig dans `templates/`, ressources frontend dans `assets/` et fichiers publics dans `public/`
- **Controller** : classes PHP dans `src/Controller/`

Symfony ne limite pas le "Model" aux seules entites Doctrine. Dans un projet propre, la couche metier inclut aussi :

- les services applicatifs ;
- les objets de validation ou de transfert ;
- la logique de securite ;
- les traitements de paiement, notification et calcul.

## 3. Arborescence cible du projet

La structure suivante est recommandee pour SymPet :

```text
symPet/
+-- assets/
|   +-- app.js
|   +-- styles/
|   `-- images/
+-- bin/
|   `-- console
+-- config/
|   +-- packages/
|   +-- routes/
|   +-- routes.yaml
|   `-- services.yaml
+-- docs/
+-- migrations/
+-- public/
|   +-- index.php
|   +-- uploads/
|   `-- build/
+-- src/
|   +-- Controller/
|   |   +-- Front/
|   |   +-- Admin/
|   |   `-- Security/
|   +-- DTO/
|   +-- Entity/
|   +-- Enum/
|   +-- EventSubscriber/
|   +-- Form/
|   +-- Repository/
|   +-- Security/
|   +-- Service/
|   |   +-- Auth/
|   |   +-- Cart/
|   |   +-- Catalog/
|   |   +-- Dashboard/
|   |   +-- Notification/
|   |   +-- Order/
|   |   `-- Payment/
|   `-- Twig/
+-- templates/
|   +-- admin/
|   +-- components/
|   +-- email/
|   +-- front/
|   +-- security/
|   `-- base.html.twig
+-- tests/
|   +-- Controller/
|   +-- Service/
|   `-- Repository/
+-- translations/
+-- var/
`-- vendor/
```

## 4. Role de chaque dossier

### `src/Controller/`

Contient les controleurs qui recoivent les requetes HTTP, appellent les services metier, puis retournent une reponse HTML ou JSON.

Sous-organisation recommandee :

- `src/Controller/Front/` : espace client et visiteur
- `src/Controller/Admin/` : back-office administrateur
- `src/Controller/Security/` : login, inscription, verification email, reset password

Exemples de controleurs :

- `HomeController`
- `ProductController`
- `CartController`
- `CheckoutController`
- `OrderController`
- `Admin/ProductAdminController`
- `Admin/CategoryAdminController`
- `Security/AuthController`

### `src/Entity/`

Contient les entites Doctrine qui representent les donnees persistantes.

Entites principales de SymPet :

- `User`
- `Produit`
- `Categorie`
- `Panier`
- `LignePanier`
- `Commande`
- `LigneCommande`
- `Paiement`
- `JetonVerificationEmail`
- `JetonReinitialisationMotDePasse`

### `src/Repository/`

Contient les classes d'acces aux donnees associees aux entites.

Exemples :

- `UserRepository`
- `ProduitRepository`
- `CategorieRepository`
- `CommandeRepository`
- `PaiementRepository`

Cette couche doit contenir les requetes de lecture et de filtrage, par exemple :

- recherche produit par nom ;
- filtre par categorie ;
- commandes par utilisateur ;
- statistiques pour le dashboard.

### `src/Service/`

Contient la logique metier qui ne doit pas se trouver dans les controleurs.

Organisation recommandee :

- `Service/Auth/` : inscription, verification email, reset password
- `Service/Catalog/` : consultation et recherche des produits
- `Service/Cart/` : ajout, suppression, mise a jour des quantites
- `Service/Order/` : creation et validation des commandes
- `Service/Payment/` : integration Stripe ou paiement a la livraison
- `Service/Notification/` : emails systeme
- `Service/Dashboard/` : indicateurs admin

Exemples :

- `AuthService`
- `PanierService`
- `CommandeService`
- `PaiementService`
- `NotificationService`
- `DashboardService`

### `src/Form/`

Contient les formulaires Symfony.

Exemples :

- `RegistrationFormType`
- `LoginFormType`
- `ResetPasswordRequestType`
- `ResetPasswordType`
- `ProduitType`
- `CategorieType`
- `CheckoutType`

### `src/DTO/`

Contient des objets de transfert de donnees utiles lorsque les formulaires ou les traitements ne correspondent pas directement a une entite.

Exemples :

- `SearchProductInput`
- `CheckoutInput`
- `DashboardFilterInput`

### `src/Enum/`

Contient les enumerations PHP pour les valeurs controlees.

Exemples :

- `StatutCommande`
- `StatutPaiement`
- `ModePaiement`

### `src/Security/`

Contient les mecanismes lies a la securite.

Exemples :

- `LoginAuthenticator`
- `EmailVerifier`
- `UserChecker`

### `src/EventSubscriber/`

Permet d'intercepter des evenements Symfony pour centraliser certains comportements.

Exemples :

- gestion d'erreurs ;
- redirection selon le role ;
- journalisation ;
- verification d'acces admin.

### `templates/`

Contient les vues Twig.

Organisation recommandee :

- `templates/front/` : pages publiques et client
- `templates/admin/` : pages d'administration
- `templates/security/` : login, inscription, reset password
- `templates/email/` : templates d'emails
- `templates/components/` : blocs reutilisables

Exemples :

- `templates/front/home/index.html.twig`
- `templates/front/product/list.html.twig`
- `templates/front/product/show.html.twig`
- `templates/front/cart/index.html.twig`
- `templates/front/checkout/index.html.twig`
- `templates/admin/dashboard/index.html.twig`
- `templates/security/login.html.twig`

### `assets/`

Contient les fichiers frontend sources.

Exemples :

- `assets/app.js`
- `assets/styles/app.css`
- `assets/images/`

### `public/`

Contient les fichiers accessibles par le navigateur.

Exemples :

- `public/index.php`
- `public/uploads/`
- `public/build/`

### `config/`

Contient la configuration globale.

Fichiers importants :

- `config/routes.yaml`
- `config/services.yaml`
- `config/packages/framework.yaml`
- `config/packages/security.yaml`
- `config/packages/doctrine.yaml`
- `config/packages/twig.yaml`

### `migrations/`

Contient les migrations Doctrine generees apres modification des entites.

### `tests/`

Contient les tests automatises.

Organisation recommande :

- `tests/Controller/`
- `tests/Service/`
- `tests/Repository/`

## 5. Repartition MVC par module fonctionnel

### 5.1 Authentification et comptes

**Controllers**

- `Security/AuthController`

**Models**

- `User`
- `JetonVerificationEmail`
- `JetonReinitialisationMotDePasse`
- `UserRepository`
- `AuthService`
- `NotificationService`

**Views**

- `templates/security/login.html.twig`
- `templates/security/register.html.twig`
- `templates/security/reset_request.html.twig`
- `templates/security/reset_form.html.twig`

### 5.2 Catalogue produit

**Controllers**

- `Front/ProductController`
- `Front/CategoryController`

**Models**

- `Produit`
- `Categorie`
- `ProduitRepository`
- `CategorieRepository`
- `ProduitService`

**Views**

- `templates/front/product/list.html.twig`
- `templates/front/product/show.html.twig`
- `templates/front/category/show.html.twig`

### 5.3 Panier

**Controllers**

- `Front/CartController`

**Models**

- `Panier`
- `LignePanier`
- `PanierService`

**Views**

- `templates/front/cart/index.html.twig`

### 5.4 Commande et paiement

**Controllers**

- `Front/CheckoutController`
- `Front/OrderController`
- `Front/PaymentController`

**Models**

- `Commande`
- `LigneCommande`
- `Paiement`
- `CommandeService`
- `PaiementService`

**Views**

- `templates/front/checkout/index.html.twig`
- `templates/front/order/history.html.twig`
- `templates/front/order/show.html.twig`
- `templates/front/payment/index.html.twig`

### 5.5 Administration

**Controllers**

- `Admin/DashboardController`
- `Admin/ProductAdminController`
- `Admin/CategoryAdminController`
- `Admin/OrderAdminController`
- `Admin/UserAdminController`

**Models**

- `ProduitRepository`
- `CategorieRepository`
- `CommandeRepository`
- `UserRepository`
- `DashboardService`

**Views**

- `templates/admin/dashboard/index.html.twig`
- `templates/admin/product/index.html.twig`
- `templates/admin/category/index.html.twig`
- `templates/admin/order/index.html.twig`
- `templates/admin/user/index.html.twig`

## 6. Flux de traitement MVC

Le flux standard d'une requete dans SymPet doit suivre cette sequence :

1. Le navigateur envoie une requete HTTP.
2. Symfony associe l'URL a une route.
3. Le controleur correspondant est execute.
4. Le controleur appelle un service metier si necessaire.
5. Le service interagit avec les repositories et les entites.
6. Les donnees sont preparees pour l'affichage.
7. Le controleur retourne une vue Twig.
8. Twig genere le HTML envoye au navigateur.

Representation simplifiee :

```text
Client HTTP
   -> Route Symfony
   -> Controller
   -> Service
   -> Repository / Entity
   -> Controller
   -> Twig View
   -> HTML Response
```

## 7. Regles de structuration a respecter

Pour garder une architecture propre, les regles suivantes doivent etre respectees :

- un controleur ne doit pas contenir de logique metier complexe ;
- les requetes Doctrine personnalisees doivent rester dans les repositories ;
- les calculs de panier, total et statut doivent etre dans les services ;
- les templates Twig ne doivent pas contenir de logique applicative lourde ;
- les formulaires Symfony doivent etre centralises dans `src/Form/` ;
- les enums doivent etre utilisees pour les statuts repetitifs ;
- chaque module fonctionnel doit rester coherent entre controller, service, repository et vues.

## 8. Convention de nommage

### Controllers

- suffixe obligatoire : `Controller`
- exemples :
  - `ProductController`
  - `CartController`
  - `OrderAdminController`

### Services

- suffixe recommande : `Service`
- exemples :
  - `ProduitService`
  - `PanierService`
  - `CommandeService`

### Repositories

- suffixe obligatoire : `Repository`

### Form Types

- suffixe obligatoire : `Type`

### Templates

- noms simples et alignes sur les actions
- exemples :
  - `index.html.twig`
  - `show.html.twig`
  - `edit.html.twig`
  - `history.html.twig`

## 9. Proposition de structure initiale pour SymPet

Une premiere iteration concrete peut commencer avec cette base :

```text
src/
+-- Controller/
|   +-- Front/
|   |   +-- HomeController.php
|   |   +-- ProductController.php
|   |   +-- CartController.php
|   |   +-- CheckoutController.php
|   |   `-- OrderController.php
|   +-- Admin/
|   |   +-- DashboardController.php
|   |   +-- ProductAdminController.php
|   |   +-- CategoryAdminController.php
|   |   +-- OrderAdminController.php
|   |   `-- UserAdminController.php
|   `-- Security/
|       `-- AuthController.php
+-- Entity/
|   +-- User.php
|   +-- Produit.php
|   +-- Categorie.php
|   +-- Panier.php
|   +-- LignePanier.php
|   +-- Commande.php
|   +-- LigneCommande.php
|   `-- Paiement.php
+-- Repository/
+-- Service/
+-- Form/
+-- Enum/
`-- Security/
```

Et pour les vues :

```text
templates/
+-- base.html.twig
+-- front/
|   +-- home/
|   +-- product/
|   +-- cart/
|   +-- checkout/
|   `-- order/
+-- admin/
|   +-- dashboard/
|   +-- product/
|   +-- category/
|   +-- order/
|   `-- user/
`-- security/
```

## 10. Configuration Symfony a prevoir

Pour que cette architecture fonctionne correctement, le projet devra inclure au minimum :

- `twig` pour les vues ;
- `doctrine/orm` pour les entites et repositories ;
- `maker-bundle` pour accelerer la creation des fichiers ;
- `security-bundle` pour l'authentification ;
- `mailer` pour les emails ;
- `validator` pour la validation des formulaires ;
- `form` pour les interfaces de saisie ;
- `doctrine/migrations` pour les changements de schema.

## 11. Bonnes pratiques de mise en oeuvre

- garder les actions des controleurs courtes ;
- utiliser l'injection de dependances dans les constructeurs ;
- centraliser les constantes metier dans des enums ;
- ajouter des tests sur les services critiques ;
- separer l'espace public et l'espace admin ;
- prevoir les templates email des le debut ;
- stocker les images produit dans `public/uploads/produits/`.

## 12. Conclusion

L'architecture MVC recommandee pour SymPet repose sur une organisation simple :

- les **Controllers** pilotent les requetes ;
- les **Models** regroupent les entites, repositories, services, forms et enums ;
- les **Views** affichent les donnees via Twig.

Cette structure permet de developper le projet de maniere propre, modulaire et evolutive. Elle est adaptee au cahier des charges du mini-projet et facilite l'ajout progressif des fonctionnalites client et administrateur.
