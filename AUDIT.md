# Audit de l'Application - Gestion Commerciale Multi-Boutiques

**Date de l'audit :** 2026-12-12
**Contexte :** Application Laravel 13 / PHP 8.5 / Blade / Tailwind / Breeze.

---

## 1. Tableau Récapitulatif par Module

| Module | Modèles associés | Migration (Schema) | Contrôleur(s) | Vues (resources/views) | Routes (routes/web.php) | État actuel |
|---|---|---|---|---|---|---|
| **Authentification & Profil** | `User` | `users` (colonnes) | `Auth\*`, `ProfileController` | `auth/*`, `profile/*` | Laravel Breeze + `/profile` | ✅ Fonctionnel (Breeze de base, un seul administrateur — pas d'inscription, pas de rôles) |
| **Tableau de Bord** | `Boutique`, `User` + requêtes DB | - | `DashboardController` | `dashboard/index.blade.php`, `components/stat-card.blade.php` | `/dashboard`, `/dashboard/stats`, etc. | ⚠️ Partiel (KPIs calculés mais tendances codées en dur) |
| **Entreprises** | `Entreprise` | `entreprises` | `EntrepriseController` | `entreprises/*` (index, create, edit, show) | `/entreprises/*` | ⚠️ Contrôleur rudimentaire, vues présentes |
| **Boutiques & Switch** | `Boutique`, `Entreprise` | `boutiques` | `BoutiqueController`, `BoutiqueSwitchController` | `boutiques/*` (index, create, edit, show) | `/boutiques/*`, `/boutiques/switch/{boutique}` | ⚠️ Gestion de session boutique présente, CRUD basique |
| **Produits & Référentiels** | `Produit`, `Categorie`, `Marque`, `Unite`, `ModePaiement` | `categories`, `produits`, `marques`, `unites`, `modes_paiement` | `ProduitController`, `CategorieController`, `MarqueController`, `UniteController`, `ModePaiementController` | `produits/*`, `categories/*`, `marques/*`, `unites/*`, `modes-paiement/*` | `/produits/*`, `/categories/*`, etc. | ✅ Modèles créés, migration renommée, CRUD stubs |
| **Clients** | `Client` (attendu) | `clients` | `ClientController` | `clients/*` (index, create, edit, show, relances) | `/clients/*` | ⚠️ Vues complètes, contrôleur partiel |
| **Fournisseurs** | `Fournisseur` (attendu) | `fournisseurs` | `FournisseurController` | `fournisseurs/*` (index, create, edit, show) | `/fournisseurs/*` | ⚠️ Vues complètes, contrôleur partiel |
| **Stock & Mouvements** | `Stock`, `MouvementStock`, `Inventaire`, `Transfert` | `stocks`, `mouvements_stock`, `inventaires`, `transferts` | `StockController`, `MouvementStockController` | `stock/*` (index, create, edit, show, mouvements, alertes) | `/stock/*` | ⚠️ Vues et routes présentes, logique métier absente (stubs) |
| **Réapprovisionnement** | `BonCommande`, `Reception` | `bons_commande`, `receptions`, etc. | `ReapprovisionnementController` | `reapprovisionnement/*` (index, create, edit, show) | `/reapprovisionnement/*` | ⚠️ Vues et routes présentes, logique métier absente |
| **Ventes & Caisse** | `Vente`, `Caisse`, `SessionCaisse`, `PaiementVente` | `ventes`, `caisses`, `caisse_sessions`, etc. | `VenteController`, `CaisseController`, `SessionCaisseController` | `ventes/*`, `caisse/index.blade.php`, `sessions-caisse/*` (manquant) | `/ventes/*`, `/caisse/*` | ❌ Vues caisses manquantes, stubs dans les contrôleurs |
| **Finances (Dépenses & Crédits)** | `Depense`, `CreditClient`, `CreditFournisseur` | `depenses`, `credits_clients`, `credits_fournisseurs` | `DepenseController`, `DepenseCategorieController`, `CreditClientController`, `CreditFournisseurController` | `depenses/*`, `credits-client/*`, `credits-fournisseur/*` (manquant) | `/depenses/*`, `/credits-client/*`, `/credits-fournisseur/*` | ⚠️ Dépenses partiellement implémentées, vues crédits fournisseurs absentes |
| **Rapports & Paramètres** | `Parametre`, `ActivityLog` | `parametres`, `activity_logs` | `RapportController`, `ParametreController` | `rapports/*`, `parametres/*` | `/rapports/*`, `/parametres/*` | ⚠️ Vues et routes de structure présentes, méthodes vides ou TODO |

---

## 2. Constats Principaux
1. **Modèles manquants :** Seuls `Entreprise`, `Boutique` et `User` existent dans `app/Models/`. Tous les autres modèles (`Produit`, `Client`, `Fournisseur`, `Vente`, `Stock`, `Caisse`, `Depense`, etc.) doivent être créés avec leurs relations Eloquent exactes basées sur la migration `2026_12_11_000001_create_full_schema.php`.
2. **Vues manquantes / Incohérentes :** 
   - `resources/views/caisses/` (référencé par `CaisseController` mais absent, seul `caisse/index.blade.php` existe).
   - `resources/views/sessions-caisse/` (absent).
   - `resources/views/depenses-categories/` (absent).
   - `resources/views/credits-fournisseur/` (dossier vide).
3. **Logique métier (TODO / Stubs) :** De nombreux contrôleurs retournent des redirections avec messages flash sans persister en base ni gérer les transactions.
4. **Isolation multi-boutiques :** Nécessite une vérification stricte via middleware / traits pour que chaque requête filtre par `boutique_id` ou `entreprise_id`.
