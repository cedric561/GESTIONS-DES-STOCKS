# PLAN D'AUDIT ET DE CORRECTION - GESTION DES STOCKS

## Module : Stock et mouvements

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /stock | Liste : pas de vérification boutique_id (utilise auth()->user()->boutique_id au lieu de session) | Filtrer par session('boutique_id') dans le contrôleur |
| GET /stock/create | Formulaire : select produits sans filtre boutique_id | Filtrer produits par boutique_id de session |
| POST /stock | Création : pas de validation boutique_id, pas de création MouvementStock + mise à jour Stock | Ajouter validation boutique_id (session), créer MouvementStock + incrémenter/décrémenter Stock |
| GET /stock/{id}/edit | Édition : select produits sans filtre boutique_id | Filtrer produits par boutique_id de session |
| PUT /stock/{id} | Mise à jour : pas de recalcul stock, pas de mise à jour MouvementStock | Recalculer stock (annuler ancien + appliquer nouveau) |
| DELETE /stock/{id} | Suppression : pas de restauration stock | Restaurer stock avant suppression |
| GET /stock/mouvements | Liste mouvements : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /stock/alertes | Alertes stock bas : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| StockController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| StockController::create() | Produits non filtrés par boutique | Filtrer produits par boutique session |
| StockController::store() | Ne crée pas MouvementStock, ne met pas à jour Stock | Créer MouvementStock + maj Stock.quantite |
| StockController::update() | Ne recalcule pas stock, ne maj pas MouvementStock | Recalcul : annuler ancien mouvement + appliquer nouveau |
| StockController::destroy() | Ne restaure pas stock | Restaurer stock (inverse du mouvement) |
| MouvementStockController | Contrôleur absent ? | Vérifier existence, créer si manquant |
| resources/views/stock/create.blade.php | Select produits : pas de filtre boutique | Filtrer $produits dans le contrôleur |
| resources/views/stock/edit.blade.php | Select produits : pas de filtre boutique | Filtrer $produits dans le contrôleur |
| resources/views/stock/alertes.blade.php | Pas de filtre boutique_id | Vérifier contrôleur |

## Module : Réapprovisionnement (Bons de commande & Réceptions)

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /reapprovisionnement | Liste : pas de filtre boutique_id (utilise auth()->user()->boutique_id) | Filtrer par session('boutique_id') |
| GET /reapprovisionnement/create | Formulaire : fournisseurs/produits/boutiques sans filtre boutique_id | Filtrer tout par session('boutique_id') |
| POST /reapprovisionnement | Création bon commande : pas de validation boutique_id cohérente | Valider boutique_id = session, créer BonCommande + lignes |
| GET /reapprovisionnement/{id}/edit | Édition : mêmes filtres manquantes, statut brouillon requis | Filtrer + vérifier statut = brouillon |
| PUT /reapprovisionnement/{id} | Mise à jour : recalcul totaux, pas de maj lignes existantes | Recalculer totaux HT/TTC, maj lignes |
| POST /reapprovisionnement/{id}/envoyer | Envoi fournisseur : changement statut brouillon → envoyé | Vérifier statut, maj statut = envoyé |
| GET /reapprovisionnement/{id} | Détail : pas de vérification boutique_id | Vérifier boutique_id = session |
| GET /receptions | Liste réceptions : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /receptions/create | Création réception : bon_commande_id optionnel, produits non filtrés | Filtrer bon_commande + produits par boutique |
| POST /receptions | Création réception : maj stock + bon_commande.quantite_recue | Créer réception + lignes, incrémenter Stock, maj BonCommandeLigne.quantite_recue |
| GET /receptions/{id}/edit | Édition réception : recalcul stock (annuler ancien + nouveau) | Recalcul stock + maj BonCommandeLigne |
| ReapprovisionnementController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| ReapprovisionnementController::create() | Données non filtrées par boutique | Filtrer fournisseurs, produits, boutiques |
| ReapprovisionnementController::store() | Pas de transaction, pas de maj quantite_recue | DB::transaction, créer BC + lignes, calculer totaux |
| ReapprovisionnementController::update() | Pas de vérification statut, pas de recalcul | Vérifier statut brouillon, recalculer totaux |
| ReapprovisionnementController::envoyer() | Manque vérification statut | Vérifier statut = brouillon avant envoi |
| ReceptionController | Existe-t-il ? | Vérifier contrôleur séparé pour réceptions |
| resources/views/reapprovisionnement/create.blade.php | JS charge données via API, pas de filtre boutique côté serveur | Sécuriser API endpoints avec boutique_id session |
| resources/views/reapprovisionnement/edit.blade.php | Même problème + boutons selon statut | Vérifier API + boutons conditionnels |
| resources/views/reapprovisionnement/show.blade.php | Pas de vérification boutique | Vérifier contrôleur |

## Module : Caisse (Caisses & Sessions)

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /caisse | Liste caisses : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /caisse/create | Création caisse : pas de validation boutique_id | Ajouter boutique_id = session |
| POST /caisse | Sauvegarde caisse : boutique_id non forcé | Forcer boutique_id = session |
| GET /caisse/{id}/edit | Édition caisse : pas de vérification boutique | Vérifier caisse.boutique_id = session |
| PUT /caisse/{id} | Mise à jour : pas de vérification boutique | Vérifier boutique_id |
| GET /caisse/sessions | Liste sessions : pas de filtre boutique_id + caisse_id | Filtrer par session('boutique_id') et caisse sélectionnée |
| GET /caisse/sessions/create | Ouverture session : sélection caisse non filtrée | Filtrer caisses par boutique session |
| POST /caisse/sessions | Ouverture : montant_ouverture requis, statut=ouverte | Valider montant, créer session statut=ouverte |
| GET /caisse/sessions/{id} | Détail session : mouvements, écarts, clôture | Afficher mouvements caisse, calculer écart |
| POST /caisse/sessions/{id}/fermer | Fermeture : montant_fermeture, calcul écart, statut=fermee | Valider montant, calculer écart, maj statut |
| CaisseController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| CaisseController::store() | Ne force pas boutique_id | Forcer boutique_id = session |
| CaisseController::update() | Pas de vérification boutique | Vérifier caisse.boutique_id = session |
| SessionCaisseController::ouvrir() | Pas de vérification caisse.boutique_id = session | Vérifier appartenance boutique |
| SessionCaisseController::fermer() | Pas de calcul écart, pas de maj mouvements liés | Calculer écart = fermeture - (ouverture + entrées - sorties) |
| resources/views/caisse/index.blade.js | JS charge caisses via API sans filtre boutique | Sécuriser API endpoint |
| resources/views/caisse/sessions/*.blade.php | Vues sessions à vérifier | Lister et auditer vues sessions |

## Module : Crédits (Clients & Fournisseurs)

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /credits-client | Liste crédits clients : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /credits-client/create | Création crédit : client non filtré, vente_id optionnel | Filtrer clients par boutique, valider vente_id |
| POST /credits-client | Sauvegarde : montant_initial = montant_restant, statut=en_cours | Calculer montant_restant, forcer statut |
| GET /credits-client/{id}/edit | Édition : paiement partiel, recalcul montant_restant | Maj montant_restant = initial - payé |
| POST /credits-client/{id}/paiement | Paiement : créer paiement + maj montant_restant + crédit client | Transaction : paiement + maj credit_client |
| GET /credits-client/relances | Relances : crédits en_retard ou échéance proche | Filtrer statut en_retard + date_echeance <= today+7 |
| GET /credits-fournisseur | Liste crédits fournisseurs : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| POST /credits-fournisseur | Création depuis facture fournisseur | Lier facture_fournisseur_id, calculer montant_restant |
| POST /credits-fournisseur/{id}/paiement | Paiement fournisseur : maj credit + paiement_fournisseur | Transaction cohérente |
| CreditClientController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| CreditClientController::store() | Ne lie pas forcément à une vente | Valider vente_id si fourni, boutique cohérente |
| CreditClientController::paiement() | Pas de transaction atomic | DB::transaction pour paiement + maj crédit |
| CreditFournisseurController | Même audit que CreditClient | Reproduire corrections symétriques |
| resources/views/credits-client/index.blade.php | Table JS sans filtre boutique | Sécuriser API |
| resources/views/credits-client/relances.blade.php | Filtres JS sans boutique | Sécuriser API |

## Module : Dépenses

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /depenses | Liste : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /depenses/create | Formulaire : catégories dépenses non filtrées, caisse_session_id optionnel | Filtrer depense_categories par boutique, caisses sessions actives |
| POST /depenses | Création : boutique_id non forcé, pas de maj caisse_session | Forcer boutique_id = session, décrémenter caisse_session si liée |
| GET /depenses/{id}/edit | Édition : recalcul si caisse_session change | Recalculer impact caisse session |
| PUT /depenses/{id} | Mise à jour : pas de vérification boutique | Vérifier depense.boutique_id = session |
| DELETE /depenses/{id} | Suppression : pas de restauration caisse_session | Restaurer caisse_session si liée |
| DepenseController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| DepenseController::store() | Ne force pas boutique_id, pas de maj caisse | Forcer boutique_id, maj caisse_session.montant_fermeture (écart) |
| DepenseController::update() | Pas de vérification boutique, pas de recalcul caisse | Vérifier boutique, recalculer impact caisse |
| DepenseController::destroy() | Pas de restauration caisse | Inverser impact sur caisse_session |
| resources/views/depenses/index.blade.php | Table JS sans filtre boutique | Sécuriser API |
| resources/views/depenses/create.blade.php | Select catégories/caisses non filtrés | Filtrer dans contrôleur |

## Module : Entreprises & Boutiques

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /entreprises | Liste : admin seul, pas de filtre boutique (global) | OK - admin voit tout |
| GET /entreprises/create | Création entreprise : admin seul | OK |
| POST /entreprises | Sauvegarde : admin seul | OK |
| GET /entreprises/{id}/edit | Édition entreprise : admin seul | OK |
| GET /boutiques | Liste boutiques : admin voit tout, user voit sa boutique | Filtrer : admin = tout, user = sa boutique |
| GET /boutiques/create | Création boutique : admin seul, entreprise_id requis | Vérifier admin, valider entreprise_id |
| POST /boutiques | Sauvegarde : admin seul | OK |
| GET /boutiques/{id}/edit | Édition : admin seul ou user = sa boutique | Vérifier droits |
| EntrepriseController | Admin only - pas de session boutique_id | OK |
| BoutiqueController::index() | Pas de filtre selon rôle | Si !admin : where boutique_id = session/user |
| resources/views/entreprises/*.blade.php | Admin only | OK |
| resources/views/boutiques/*.blade.php | Bouton créer/admin selon rôle | Masquer créer si !admin |

## Module : Dashboard

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /dashboard | Stats globales : pas de filtre boutique_id | Filtrer toutes requêtes par session('boutique_id') |
| DashboardController::index() | Utilise auth()->user()->boutique_id | Utiliser session('boutique_id') |
| Widgets : ventes jour, stock bas, caisse, crédits | Toutes requêtes sans filtre boutique | Ajouter where boutique_id = session |
| resources/views/dashboard/index.blade.php | Composants JS chargent données API | Sécuriser endpoints API dashboard |

## Module : Rapports

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /rapports/ventes | Rapport ventes : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /rapports/stock | Rapport stock : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /rapports/caisse | Rapport caisse : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /rapports/achats | Rapport achats : pas de filtre boutique_id | Filtrer par session('boutique_id') |
| GET /rapports/benefices | Bénéfices : calcul marge, pas de filtre boutique | Filtrer par session('boutique_id') |
| RapportController | Toutes méthodes sans filtre boutique | Ajouter where boutique_id = session partout |
| resources/views/rapports/*.blade.php | Filtres JS sans boutique | Sécuriser API |

## Module : Paramètres

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /parametres | Liste paramètres : certains globaux, certains par boutique | Filtrer où boutique_id = session ou null |
| GET /parametres/{key}/edit | Édition : vérification boutique_id | Vérifier param.boutique_id = session ou null |
| PUT /parametres/{key} | Mise à jour : pas de vérification | Vérifier boutique |
| ParametreController | Pas de filtre boutique | Ajouter filtre boutique_id |

## Module : Ventes (déjà corrigé - vérifications restantes)

| Page / Route | Problème identifié | Correction à faire |
|--------------|-------------------|-------------------|
| GET /ventes/create | $boutiques non passé à la vue (select boutique) | Passer $boutiques = Boutique::where('entreprise_id', session('entreprise_id'))->get() |
| POST /ventes | Validation : prix_unitaire_ht utilisé, session boutique_id | Déjà OK dans StoreVenteRequest |
| PUT /ventes/{id} | Mise à jour : statut brouillon/en_attente seulement | Déjà OK dans UpdateVenteRequest |
| DELETE /ventes/{id} | Suppression interdite si validee | Vérifier contrôleur destroy() |
| POST /ventes/{id}/valider | Validation : maj stock -qte, statut=validee | Vérifier contrôleur valider() |
| POST /ventes/{id}/annuler | Annulation : restauration stock +qte, statut=annulee | Déjà corrigé dans VenteController::annuler() |
| GET /ventes/{id}/print | Impression : print.blade.php créé | Vérifier route + contrôleur print() |
| VenteController::create() | Manque $boutiques pour select | Ajouter $boutiques dans compact() |
| VenteController::store() | Transaction, maj stock, créations lignes/paiements | Vérifier logique complète |
| VenteController::valider() | Décrémenter stock, créer mouvements | Vérifier existence + logique |
| VenteController::destroy() | Interdire si validee | Vérifier garde-fou |
| resources/views/ventes/create.blade.php | Select boutique : $boutiques undefined | Corriger contrôleur create() |
| resources/views/ventes/edit.blade.php | Même problème | Corriger contrôleur edit() |
| resources/views/ventes/index.blade.php | Filtres JS sans boutique | Sécuriser API |