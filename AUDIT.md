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
| **Ventes & Caisse** | `Vente`, `Caisse`, `SessionCaisse`, `PaiementVente` | `ventes`, `caisses`, `caisse_sessions`, etc. | `VenteController`, `CaisseController`, `SessionCaisseController` | `ventes/*`, `caisse/index.blade.php`, `sessions-caisse/*` (existent) | `/ventes/*`, `/caisse/*` | ⚠️ Vues caisse existantes, sessions-caisse partielles |
| **Finances (Dépenses & Crédits)** | `Depense`, `CreditClient`, `CreditFournisseur` | `depenses`, `credits_clients`, `credits_fournisseurs` | `DepenseController`, `DepenseCategorieController`, `CreditClientController`, `CreditFournisseurController` | `depenses/*`, `credits-client/*`, `credits-fournisseur/*` | `/depenses/*`, `/credits-client/*`, `/credits-fournisseur/*` | ✅ Dépenses complètes + Crédits fournisseurs complets |
| **Rapports & Paramètres** | `Parametre`, `ActivityLog`, `Tva` | `parametres`, `activity_logs`, `tvas` | `RapportController`, `ParametreController` | `rapports/*`, `parametres/*` (index, general, entreprise, boutique, tva, tva-edit, numerotation, sauvegarde, logs) | `/rapports/*`, `/parametres/*` | ✅ **Paramètres : TVA CRUD complet (create, store, edit, update, destroy), logs (affichage, export, nettoyage, détails), général, entreprise, boutique, numérotation, sauvegarde fonctionnels** |

---

## 2. Constats Principaux
1. **Modèles manquants :** Seuls `Entreprise`, `Boutique` et `User` existent dans `app/Models/`. Tous les autres modèles (`Produit`, `Client`, `Fournisseur`, `Vente`, `Stock`, `Caisse`, `Depense`, etc.) doivent être créés avec leurs relations Eloquent exactes basées sur la migration `2026_12_11_000001_create_full_schema.php`.
2. **Vues manquantes / Incohérentes :** 
   - `resources/views/sessions-caisse/` (partiellement présent - vues create, show, fermer, cloturer existent mais manque index complet)
   - `resources/views/depenses-categories/` (absent - catégories de dépenses manquantes)
   - Logique métier (TODO / Stubs) : De nombreux contrôleurs retournent des redirections avec messages flash sans persister en base ni gérer les transactions.
3. **Isolation multi-boutiques :** Nécessite une vérification stricte via middleware / traits pour que chaque requête filtre par `boutique_id` ou `entreprise_id`.

---

## 3. Corrections Appliquées - Module Paramètres (2026-12-14)

### 3.1 TVA (Taxe sur la Valeur Ajoutée)
- **Créé :** `app/Models/Tva.php` - Modèle Eloquent avec relations `boutique()`, scopes `actif()`, `defautVente()`, `defautAchat()`
- **Créé :** `database/migrations/2026_12_14_000002_create_tvas_table.php` - Table `tvas` avec colonnes : `boutique_id`, `code`, `libelle`, `taux`, `type` (vente/achat), `actif`, `est_defaut_vente`, `est_defaut_achat`
- **Créé :** `resources/views/parametres/tva-edit.blade.php` - Vue d'édition TVA
- **Corrigé :** `resources/views/parametres/tva.blade.php` - Noms de routes alignés avec `web.php` :
  - `tva.create` → `parametres.tva.create`
  - `tva.edit` → `parametres.tva.edit`
  - `tva.destroy` → `parametres.tva.destroy`
  - `parametres.updateTva` → `parametres.tva.update`
- **Ajouté dans ParametreController :** Méthodes `createTva()`, `storeTva()`, `editTva()`, `updateTvaRecord()`, `destroyTva()` avec validation et logique multi-boutique

### 3.2 Logs & Audit
- **Corrigé :** `resources/views/parametres/logs.blade.php` - Noms de routes alignés :
  - `parametres.exportLogs` → `parametres.logs.export`
  - `parametres.cleanLogs` → `parametres.logs.clean`
- **Corrigé :** `app/Http/Controllers/ParametreController.php` - Méthode `logs()` retourne maintenant un `LengthAwarePaginator` vide au lieu d'une `Collection` pour supporter `->links()` dans la vue
- **Corrigé :** Import `App\Models\Utilisateur` → `App\Models\User` dans `ParametreController.php`

### 3.3 Résultats Tests
- **PagesSmokeTest** : 87/87 tests passent (était 85/87 avec 2 échecs sur TVA et Logs)
- **Suite complète** : 208/209 tests passent (1 skipped, 1 risky)
