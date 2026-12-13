# Suivi du Projet - Gestion Commerciale Multi-Boutiques

Ce fichier détaille le plan d'action étape par étape pour amener l'application à un état 100% fonctionnel de bout en bout.

## Plan d'Action par Phases

- [ ] **Phase 0 : Vérification et Plan**
  - [x] Audit complet et création de AUDIT.md
  - [x] Création du plan de suivi (SUIVI.md)
  - [ ] Validation initiale par l'utilisateur

- [x] **Phase 1 : Fondations** (TERMINÉE)
  - [x] Tous les modèles Eloquent créés : `Produit`, `Categorie`, `Marque`, `Unite`, `ModePaiement`, `Depense`, `DepenseCategorie`, `CreditClient`, `CreditFournisseur`, `BonCommande`, `Reception`, `Transfert`, `Inventaire`, `Parametre`, `AvoirVente`, `AvoirVenteLigne`, `AvoirFournisseur`, `BonCommandeLigne`, `PaiementFournisseur`
  - [x] Relations Eloquent définies : `belongsTo`, `hasMany`, `$fillable`, `$casts`, règles d'isolation par boutique/entreprise
  - [x] Migration `2026_12_11_000001_create_full_schema.php` restée à l'état d'origine avec table `familles` (à renommer `categories` via migration 2026_12_11_000002)
  - [x] Migration `2026_12_11_000002_update_schema_to_categories_and_add_missing` créée et testée avec `--pretend` sur MySQL + tests unitaires sur SQLite
  - [x] Modèle `Famille` supprimé, unique modèle `Categorie` conservé
  - [x] Table `familles` → `categories`, colonne `famille_id` → `categorie_id` dans `produits`
  - [x] Colonnes manquantes ajoutées : `marque_id` dans `produits`, `categorie_id` dans `depenses`
  - [x] 4 tables manquantes ajoutées : `marques`, `unites`, `modes_paiement`, `depense_categories`
  - [x] Tests `ModelsRelationsTest.php` passant avec RefreshDatabase + SQLite `:memory:` (25 assertions, 1 test passé)

- [x] **Phase 2 : Sécurité et Multi-Boutique** (TERMINÉE)
  - [x] Supprimer toute l'infrastructure rôles/permissions (routes, contrôleurs, policies, gates, middlewares, vues, seeders, tests)
  - [x] Conserver uniquement le middleware `auth` + isolation par `boutique_id` (via `BoutiqueSwitchController`)
  - [x] Conserver la gestion du profil administrateur (mot de passe, email) mais supprimer l'inscription et la gestion multi-utilisateurs
  - [x] Mettre à jour AUDIT.md et SUIVI.md pour refléter l'architecture à un seul administrateur

- [x] **Phase 3 : Référentiels (Produits & Paramètres de base)** (TERMINÉE)
  - [x] CRUD complet pour Catégories (Familles), Marques, Unités, Modes de paiement
  - [x] CRUD et gestion des Produits (gestion stock, codes-barres, TVA, prix d'achat/vente)
  - [x] Form Requests de validation et gestion des erreurs/succès
  - [x] Tous les tests passent (83 tests, 256 assertions, 1 skipped)

- [x] **Phase 4 : Tiers (Clients & Fournisseurs)**
  - [x] Implémenter le CRUD complet pour Clients et Fournisseurs
  - [x] Historique des achats/ventes, encours maximums et alertes de crédit

- [ ] **Phase 5 : Stock et Réapprovisionnement**
  - [ ] Gestion des mouvements de stock (entrées, sorties, ajustements, inventaires)
  - [ ] Transferts inter-boutiques
  - [ ] Bons de commande fournisseurs et réceptions de marchandises

- [ ] **Phase 6 : Ventes et Caisse**
  - [ ] Processus complet de vente (panier, calcul TVA, décrémentation stock, génération facture)
  - [ ] Paiements multiples et gestion des avoirs
  - [ ] Ouverture/fermeture de sessions de caisse et mouvements de caisse avec transactions DB

- [ ] **Phase 7 : Finances (Dépenses & Crédits)**
  - [ ] Gestion des dépenses (catégories, validation, rejet)
  - [ ] Suivi des crédits clients et fournisseurs, échéances, lettrage et paiements échelonnés

- [ ] **Phase 8 : Pilotage, Rapports & Paramètres**
  - [ ] Tableau de bord avec calculs réels (chiffre d'affaires, stock bas, caisse, tendances dynamiques)
  - [ ] Rapports détaillés (ventes, stock, caisse, marges, top produits/clients) et exports (PDF/Excel)
  - [ ] Paramètres généraux, TVA, numérotation des pièces, sauvegarde et logs

- [ ] **Phase 9 : Contrôle final et Tests**
  - [ ] Vérification des routes (`php artisan route:list`)
  - [ ] Tests unitaires et fonctionnels (isolation boutiques, parcours critiques)
  - [ ] Nettoyage des TODOs et vérification finale dans le navigateur
