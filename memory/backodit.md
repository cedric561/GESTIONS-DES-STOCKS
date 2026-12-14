# Analyse des causes de non-affichage des données (Back-end)

## 1. Filtrage global par `boutique_id`
L'application repose sur un filtrage systématique basé sur la session `boutique_id`.
- **Mécanisme :** Presque tous les contrôleurs (`ProduitController`, `DashboardController`, `MouvementCaisseController`) appellent `session('boutique_id')`.
- **Risque :** Si la session `boutique_id` n'est pas définie lors de la connexion, toutes les requêtes Eloquent deviennent `->where('boutique_id', null)`. Si aucune donnée n'a un `boutique_id` à NULL, le résultat est vide.
- **Vérification :** Le middleware ou le processus de connexion définit-il la boutique par défaut en session ?

## 2. Incohérence dans `BoutiqueSwitchController` / Middleware
- **Logique actuelle :** La sélection de la boutique est gérée par `BoutiqueSwitchController` qui oublie ou définit `boutique_id` en session.
- **Faille possible :** Il n'existe pas de middleware global qui force la définition de `boutique_id` en session si elle est absente. L'utilisateur peut donc accéder aux pages sans aucune boutique sélectionnée, provoquant des listes vides partout.

## 3. Problèmes potentiels dans les Controllers
- **`MouvementCaisseController`** :
    - `verifierBoutique()` utilise `this->boutiqueId()`, qui fait appel à `session('boutique_id')`. Si la session est vide, il renvoie `null`.
    - La méthode `index()` filtre les mouvements avec `->whereHas('session.caisse', fn ($q) => $q->where('boutique_id', $this->boutiqueId()))`. Si `boutiqueId()` est null, le filtre échoue.
- **`ProduitController`** :
    - Toutes les méthodes (`index`, `create`, `search`) filtrent strictement par `auth()->user()->boutique_id`. Si le `boutique_id` de l'utilisateur est différent de celui en session, ou si l'utilisateur n'a pas de `boutique_id` assigné, les requêtes échouent.

## 4. Problèmes d'envoi de données vers les formulaires (POST)
- **Validation `store` :** Dans `MouvementCaisseController@store`, il y a une validation stricte :
    ```php
    'caisse_id' => ['required', Rule::exists('caisses', 'id')->where('boutique_id', $this->boutiqueId())...]
    ```
    Si le `boutiqueId()` retourné est `null`, la validation `exists` échouera toujours pour toute caisse, empêchant l'enregistrement sans message explicite si la gestion des erreurs du formulaire est mal configurée.

## 5. Hypothèses sur l'absence totale d'affichage
- **Base de données :** Si `boutique_id` est obligatoire sur tous les modèles (Produits, Ventes, Caisses), et que l'application ne parvient pas à résoudre ce `boutique_id` à partir de la session de l'utilisateur, elle ne récupérera **rien**.
- **User vs Boutique :** Si l'utilisateur est bien connecté (`auth()->check()` est vrai), mais que `auth()->user()->boutique_id` est `null` ou non renseigné, l'application est "aveugle" à toutes les données.

## Conclusion de l'analyse
L'application n'est pas "en panne", elle est "verrouillée" par une logique de filtrage par boutique. Si la session de la boutique est vide ou non initialisée à la connexion, l'application masque volontairement toutes les données pour éviter qu'un utilisateur ne voie les données d'une mauvaise boutique. Le problème vient de **l'initialisation de la session boutique** à la connexion ou de l'absence de redirection forcée vers la sélection de boutique.