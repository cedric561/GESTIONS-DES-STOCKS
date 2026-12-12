# Suivi du Projet - Gestion Commerciale Multi-Boutiques

Ce fichier détaille le plan d'action étape par étape pour amener l'application à un état 100% fonctionnel de bout en bout.

## Plan d'Action par Phases

- [ ] **Phase 0 : Vérification et Plan**
  - [x] Audit complet et création de AUDIT.md
  - [x] Création du plan de suivi (SUIVI.md)
  - [ ] Validation initiale par l'utilisateur

- [ ] **Phase 1 : Fondations**
  - [ ] Créer tous les modèles Eloquent manquants (Produit, Famille, Stock, MouvementStock, Client, Fournisseur, Vente, VenteLigne, PaiementVente, Caisse, SessionCaisse, MouvementCaisse, Depense, DepenseCategorie, CreditClient, CreditFournisseur, BonCommande, Reception, Transfert, Inventaire, Parametre, etc.)
  - [ ] Définir précisément les relations (`belongsTo`, `hasMany`, `belongsToMany`), `$fillable`, `$casts`, et les règles d'isolation par boutique/entreprise.

- [ ] **Phase 2 : Sécurité et Multi-Boutique**
  - [ ] Mettre en place les Policies / Gates pour chaque modèle
  - [ ] Sécuriser le middleware de changement de boutique (`BoutiqueSwitchController`)
  - [ ] Vérifier les rôles et permissions utilisateur (`admin`, `gestionnaire`, `vendeur`, etc.)

- [ ] **Phase 3 : Référentiels (Produits & Paramètres de base)**
  - [ ] Implémenter le CRUD complet pour Catégories (Familles), Marques, Unités, Modes de paiement
  - [ ] Implémenter le CRUD et gestion des Produits (gestion stock, codes-barres, TVA, prix d'achat/vente)
  - [ ] Form Requests de validation et gestion des erreurs/succès

- [ ] **Phase 4 : Tiers (Clients & Fournisseurs)**
  - [ ] Implémenter le CRUD complet pour Clients et Fournisseurs
  - [ ] Historique des achats/ventes, encours maximums et alertes de crédit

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
