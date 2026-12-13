# Consignes du projet - Gestion Commerciale Multi-Boutiques

## Consignes permanentes

- Tout est en français : réponses, rapports, interfaces, messages de validation.
- Jamais de migrate:fresh, migrate:refresh, migrate:reset ni db:wipe.
- Ne modifie aucune migration existante. Pour tout changement de schéma, crée une nouvelle migration et arrête-toi : je l'exécuterai après sauvegarde.
- Ne supprime ni ne modifie mon compte ni aucune donnée de ma base.
- Tests uniquement sur SQLite en mémoire, après php artisan config:clear.
- Demande avant d'installer un paquet ou de supprimer un fichier, sauf autorisation donnée à l'étape 1.
- Ne réécris pas ce qui fonctionne. Réutilise le layout, les composants et le style.
- Pas de boucle /loop ni de réveil planifié.

## ÉTAPE 1 : CORRIGER (un seul utilisateur)

### Objectif : Retirer la gestion des rôles, garder uniquement l'administrateur

1. **Routes** : Supprimer toutes les routes liées à l'inscription (`register`), la gestion des rôles et des utilisateurs. Garder : login, logout, profil, mot de passe.

2. **Contrôleurs** : Retirer toute la logique de création de comptes, de modification de rôles, de suspension/activation d'utilisateurs. Garder la gestion de profil de l'administrateur seul.

3. **Policies / Gates** : Supprimer toutes les policies basées sur les rôles. Remplacer par des politiques simples basées sur la connexion uniquement (tout connecté peut X, ou seul l'admin peut Y).

4. **Middlewares** : Retirer le middleware de vérification de rôle (`role` middleware). Garder uniquement `auth` middleware. La boutique est filtrée par `boutique_id` via un middleware de switch, pas par rôle.

5. **Vues** : Supprimer les pages d'inscription, de gestion des utilisateurs, les liens "register". Garder : connexion, déconnexion, édition de profil, mot de passe.

6. **Seeders** : Garder uniquement le seeder de l'administrateur initial. Supprimer les seeders de rôles, de permissions, de multiples utilisateurs.

7. **AUDIT.md** : Mettre à jour le tableau récapitulatif pour ne montrer qu'un seul utilisateur (admin).

8. **SUIVI.md** : Mettre à jour l'étape 1 comme TERMINÉE avec les corrections effectuées.

9. **Tests** : Après config:clear, exécuter tous les tests. Tous doivent passer avec SQLite en mémoire.

### Règles de gestion (un seul utilisateur - admin)

- L'administrateur gère seul son entreprise, ses boutiques, son stock, ses ventes, ses factures et ses finances.
- Il n'y a ni gestionnaire, ni vendeur, ni visiteur, ni aucun autre compte.
- L'isolation se fait par **boutique** et non par rôle.
- Tout utilisateur connecté = administrateur de son contexte boutique.
- Les données ne doivent pas se mélanger entre boutiques par erreur.

### Isolation multi-boutiques (conservée)

- Le sélecteur de boutique filtre les données par `boutique_id`.
- Vue "Toutes les boutiques" disponible pour l'admin.
- Aucune donnée ne doit se mélanger entre boutiques par erreur.
- Chaque modèle a `boutique_id` pour l'appartenance.

## ÉTAPE 2 : TERMINER (dans l'ordre)

1. Catégories, marques, unités, modes de paiement, produits.
2. Clients et fournisseurs.
3. Stock, mouvements, inventaire, transferts, réapprovisionnement.
4. Ventes, factures imprimables, paiements, caisse et sessions de caisse.
5. Dépenses, crédits clients et fournisseurs.
6. Tableau de bord avec données réelles, rapports, exports, entreprise, boutiques, paramètres, profil.
7. Contrôle final : chaque lien du menu et chaque bouton mène à une page qui marche.

### Pour chaque module : Routes, contrôleur, Form Requests, vues complètes
(liste, recherche, filtres, pagination, création, modification, détail,
messages, états vides, affichage mobile) et tests des parcours principaux.
Aucun TODO, aucune méthode vide, aucune donnée codée en dur.

### Transactions de base de données
- Ventes validées ne se suppriment pas : elles s'annulent, avec remise en stock et trace.
- Encaissement impossible sans session de caisse ouverte.
- Stock négatif interdit.
- Le plafond de crédit d'un client est respecté.

### Suivi et qualité
- Après chaque module : `php artisan route:list`, `php artisan view:cache` puis `view:clear`.
- `php artisan test` complet.
- Ne coche dans SUIVI.md que ce qui est codé ET testé.
- Git : commit local après chaque module (sans push).