# Descriptions textuelles des processus critiques - SymPet

Ce document decrit les cas d'utilisation les plus critiques du projet SymPet.

## UC-01 - Inscription avec confirmation email

**Objectif**  
Permettre a un visiteur de creer un compte client et de l'activer via un lien de verification.

**Acteur principal**  
Visiteur

**Acteurs secondaires**  
Service Email

**Preconditions**  
- Le visiteur n'a pas encore de compte avec l'email saisi.
- Le formulaire d'inscription est accessible.

**Postconditions**  
- Un compte utilisateur est cree.
- Le compte reste non verifie tant que le lien email n'est pas confirme.
- Une fois le lien valide, le compte passe a l'etat verifie.

**Declencheur**  
Le visiteur choisit l'option d'inscription.

**Scenario nominal**
1. Le visiteur ouvre le formulaire d'inscription.
2. Le systeme demande les informations obligatoires.
3. Le visiteur saisit son nom, prenom, email et mot de passe.
4. Le systeme valide le format des donnees.
5. Le systeme cree le compte avec `isVerified = false`.
6. Le systeme genere un jeton de verification.
7. Le systeme envoie un email de confirmation.
8. Le visiteur ouvre le lien de verification.
9. Le systeme valide le jeton.
10. Le systeme active le compte.

**Extensions**
1. L'email existe deja : le systeme refuse l'inscription et demande une autre adresse.
2. Les donnees sont invalides : le systeme affiche les erreurs de validation.
3. Le jeton est invalide ou expire : le systeme refuse la confirmation et propose un nouvel envoi.

**Regles metier**
- L'email doit etre unique.
- Le mot de passe doit respecter la politique de securite du projet.
- Un compte non verifie ne doit pas pouvoir finaliser une commande.

## UC-02 - Reinitialisation du mot de passe

**Objectif**  
Permettre a un utilisateur de definir un nouveau mot de passe en toute securite.

**Acteur principal**  
Visiteur

**Acteurs secondaires**  
Service Email

**Preconditions**  
- L'email fourni correspond a un compte existant.
- Le service de messagerie est operationnel.

**Postconditions**  
- Un jeton de reinitialisation est cree.
- Le mot de passe est remplace si le jeton est valide.
- Le jeton devient inutilisable apres emploi ou expiration.

**Declencheur**  
L'utilisateur clique sur "Mot de passe oublie".

**Scenario nominal**
1. L'utilisateur saisit son adresse email.
2. Le systeme verifie que le compte existe.
3. Le systeme genere un jeton temporaire.
4. Le systeme envoie un email contenant un lien de reinitialisation.
5. L'utilisateur ouvre le lien recu.
6. Le systeme controle la validite du jeton.
7. L'utilisateur saisit un nouveau mot de passe.
8. Le systeme enregistre le nouveau mot de passe chiffre.
9. Le systeme invalide le jeton.

**Extensions**
1. L'email n'existe pas : le systeme reste discret et affiche un message neutre de securite.
2. Le jeton est expire : le systeme demande une nouvelle procedure.
3. Le nouveau mot de passe ne respecte pas la politique : le systeme refuse l'enregistrement.

**Regles metier**
- Le jeton doit etre a usage unique.
- Le mot de passe ne doit jamais etre stocke en clair.

## UC-03 - Gestion du panier

**Objectif**  
Permettre au client d'ajouter, modifier et supprimer des produits de son panier.

**Acteur principal**  
Client

**Preconditions**  
- Le client est authentifie.
- Le produit vise est actif.

**Postconditions**  
- Le panier actif est mis a jour.
- Le total du panier est recalcule.

**Declencheur**  
Le client clique sur "Ajouter au panier" ou ouvre son panier.

**Scenario nominal**
1. Le client consulte le catalogue ou la fiche produit.
2. Le client ajoute un produit avec une quantite donnee.
3. Le systeme verifie la disponibilite en stock.
4. Le systeme recupere le panier actif du client ou en cree un.
5. Le systeme ajoute une ligne panier ou incremente la quantite existante.
6. Le systeme recalcule le sous-total et le total.
7. Le client consulte son panier.
8. Le client modifie une quantite ou supprime une ligne.
9. Le systeme met a jour le panier et affiche le nouveau total.

**Extensions**
1. Le stock est insuffisant : le systeme limite la quantite et affiche une alerte.
2. Le produit n'est plus actif : le systeme bloque l'ajout.
3. La quantite devient nulle : le systeme supprime automatiquement la ligne.

**Regles metier**
- Une quantite doit etre strictement positive.
- Le total du panier est la somme des sous-totaux de chaque ligne.
- Un client ne doit avoir qu'un panier actif.

## UC-04 - Passage de commande

**Objectif**  
Transformer le panier valide en commande exploitable par le systeme.

**Acteur principal**  
Client

**Preconditions**  
- Le client est authentifie et verifie.
- Le panier contient au moins un produit.
- Les stocks sont suffisants au moment de la validation.

**Postconditions**  
- Une commande et ses lignes sont creees.
- Un numero de commande unique est attribue.
- Le total de la commande est calcule.
- Le stock est mis a jour.

**Declencheur**  
Le client clique sur "Valider panier" puis "Passer commande".

**Scenario nominal**
1. Le client consulte le panier.
2. Le client demande la validation du panier.
3. Le systeme reverifie les produits, les prix et les stocks.
4. Le systeme cree une commande avec le statut `EN_ATTENTE`.
5. Le systeme cree une ligne commande pour chaque ligne panier.
6. Le systeme copie le nom du produit et le prix unitaire dans chaque ligne commande.
7. Le systeme calcule le total global.
8. Le systeme decremente le stock des produits commandes.
9. Le systeme conserve la commande et prepare l'etape de paiement.

**Extensions**
1. Le panier est vide : le systeme refuse la creation de commande.
2. Le stock a change avant validation : le systeme bloque la commande et demande une correction du panier.
3. Le client n'est pas verifie : le systeme exige la confirmation du compte avant de poursuivre.

**Regles metier**
- Une commande doit contenir au moins une ligne.
- Le prix sauvegarde dans la ligne commande doit rester stable pour l'historique.
- Le numero de commande doit etre unique.

## UC-05 - Paiement et confirmation de commande

**Objectif**  
Permettre au client de regler sa commande et de recevoir une confirmation.

**Acteur principal**  
Client

**Acteurs secondaires**  
Systeme de paiement  
Service Email

**Preconditions**  
- Une commande existe avec un statut compatible avec le paiement.
- Le montant total de la commande est calcule.

**Postconditions**  
- Un enregistrement de paiement est cree.
- La commande passe a l'etat `PAYEE` ou reste en attente selon le resultat.
- Un email de confirmation est envoye si le paiement est accepte.

**Declencheur**  
Le client choisit un mode de paiement apres creation de la commande.

**Scenario nominal**
1. Le client accede a l'ecran de paiement.
2. Le systeme affiche les modes de paiement disponibles.
3. Le client choisit un mode de paiement.
4. Si le mode est en ligne, le systeme cree une transaction et redirige vers la passerelle.
5. Le systeme de paiement traite l'operation.
6. Le systeme recoit la reponse de paiement.
7. Le systeme enregistre le paiement avec le statut approprie.
8. Si le paiement est accepte, le systeme marque la commande comme `PAYEE`.
9. Le systeme envoie un email de confirmation contenant le numero de commande.

**Extensions**
1. Le paiement est refuse : le systeme garde la commande en attente et propose une nouvelle tentative.
2. Le client choisit un paiement a la livraison : le systeme enregistre le mode sans transaction distante.
3. La reponse de la passerelle est invalide : le systeme marque le paiement en echec et journalise l'incident.

**Regles metier**
- Chaque paiement doit conserver une reference de transaction si la passerelle en fournit une.
- La confirmation email ne doit etre envoyee qu'apres validation fonctionnelle de la commande.
- Le statut de la commande doit rester coherent avec le statut du paiement.
