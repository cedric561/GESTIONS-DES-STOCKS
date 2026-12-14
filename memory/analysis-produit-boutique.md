---
name: analysis-produit-boutique
description: Analysis of products boutique association and filtering mechanism
---
# Analyse Produit - Association Boutique

## Contexte
L'utilisateur demande une analyse des produits et leur association avec les boutiques, sans modifier de fichiers. L'objectif est de déterminer si l'absence de produits s'explique par un filtrage normal ou un bug.

## Modèle Produit (`app/Models/Produit.php`)

### Colonne et relation
- **`boutique_id`** : Présente dans `$fillable` (ligne 15), permet d'associer un produit à une boutique
- **Relation `boutique()`** (lignes 32-35) : `belongsTo(Boutique::class)` — un produit appartient à une boutique

```php
public function boutique()
{
    return $this->belongsTo(Boutique::class);
}
```

### Autres relations utiles
- `stocks()` → `hasMany(Stock::class)` — un produit a plusieurs entrées de stock
- `stockPourBoutique($boutiqueId)` → filtre les stocks par boutique
- `lignesVente()` → `hasMany(VenteLigne::class)` — historique des ventes
- `lignesCommande()` → `hasMany(BonCommandeLigne::class)` — historique des commandes

## Contrôleur Produit (`app/Http/Controllers/ProduitController.php`).

### Méthode `index()` (lignes 17-34)
Filtre **toujours** les produits par `auth()->user()->boutique_id` :

```php
$produits = Produit::query()
    ->where('boutique_id', auth()->user()->boutique_id)
    ->with(['categorie', 'marque', 'unite', 'stocks.boutique'])
    ->when($request->search, ...)
    ->when($request->categorie_id, ...)
    ->when($request->marque_id, ...)
    ->when($request->statut, ...)
    ->latest()
    ->paginate(15)
    ->withQueryString();
```

- **Categories**, **marques**, **unites** sont également filtrées par le boutique_id de l'utilisateur (lignes 30-33)

### Méthode `create()` (lignes 39-45)
Mêmes filtres boutique pour les listes déroulantes.

### Méthode `search()` (lignes 161-171)
Filtre aussi par `auth()->user()->boutique_id`.

### Méthodes `show()`, `edit()`, `update()`, `destroy()`
Reçoivent un modèle `Produit $produit` via routage implicit. La méthode `destroy()` (ligne 112) vérifie les transactions :
```php
if ($produit->lignesVente()->exists() || $produit->lignesCommande()->exists() || $produit->mouvements()->exists())
```

## Modèle User (`app/Models/User.php`)

- Possède `boutique_id` dans les champs fillables (ligne 12)
- Relation `boutique()` (lignes 42-45) : `belongsTo(Boutique::class)`
- Chaque utilisateur appartient à **une seule boutique**

## Route Boutique (`routes/web.php`)

- **BoutiqueSwitchController** (ligne 72) : `Route::get('/switch/{boutique}', ...)` — permet de changer de boutique dans l'URL
- **BoutiqueController** (ligne 79) : `Route::post('/{boutique}/select', ...)` — sélection via POST
- La sélection de boutique est stockée en session : `session(['boutique_id' => $selection->id])` (contrôleur BoutiqueSwitchController ligne 16)

Le routage `boutiques/{boutique}` (ligne 73) vient **après** le groupe `/switch/{boutique}`, ce qui est important pour l'ordre des routes.

## Analyse du problème : Absence de produits

### Flux normal
1. Utilisateur se connecte → `boutique_id` défini (via session ou default)
2. `ProduitController::index()` filtre par `auth()->user()->boutique_id`
3. Uniquement les produits de cette boutique s'affichent

### Causes possibles de l'absence de produits

| Cause | Description |
|------|-------------|
| **Boutique non assignée** | L'utilisateur n'a pas de `boutique_id` défini → `auth()->user()->boutique_id` est `null` → `->where('boutique_id', null)` ne correspond à aucun produit (sauf si la colonne est aussi null) |
| **Produits dans une autre boutique** | Les produits existent mais appartiennent à une autre boutique → filtrés par le boutiques de l'utilisateur |
| **BoutiqueSwitch non utilisé** | L'utilisateur a changé de boutique via l'URL `/boutiques/switch/{id}` mais la session n'a pas été mise à jour |
| **Filtres supplémentaires** | Les filtres search, categorie_id, marque_id, statut peuvent restreindre davantage la query |
| **Aucun produit créé** | Aucun produit n'a été créé pour cette boutique |

### Points de vérification

1. **`auth()->user()->boutique_id`** — Est-ce bien défini ? Est-ce la bonne boutique ?
2. **Base de données** — Les produits ont-ils une valeur `boutique_id` qui correspond ?
3. **BoutiqueSwitch** — L'utilisateur a-t-il sélectionné une boutique via l'interface ?
4. **Filtres actifs** — Y a-t-il des filtres search/categorie/marque/statut qui réduisent le résultat ?

### Recommandations (sans modifier de fichiers)

- Vérifier que `auth()->user()->boutique_id` a une valeur valide
- Confirmer que les produits dans la base de données ont le bon `boutique_id`
- Tester le changement de boutique via les routes `/boutiques/switch/{id}`
- Vérifier si les filtres de recherche sont activement appliqués
- S'assurer que l'utilisateur appartient bien à une boutique via la relation `botteau()` définie dans le modèle User