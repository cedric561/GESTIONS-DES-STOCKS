<?php

use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\BoutiqueSwitchController;
use App\Http\Controllers\MouvementCaisseController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CreditClientController;
use App\Http\Controllers\CreditFournisseurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepenseCategorieController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\MarqueController;
use App\Http\Controllers\ModePaiementController;
use App\Http\Controllers\MouvementStockController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\ReapprovisionnementController;
use App\Http\Controllers\SessionCaisseController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UniteController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers le tableau de bord
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentification (Laravel Breeze)
require __DIR__ . '/auth.php';

// Routes protégées
Route::middleware(['auth', 'verified'])->group(function () {

    // ============================================
    // TABLEAU DE BORD
    // ============================================
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
        Route::get('/activity', [DashboardController::class, 'activity'])->name('dashboard.activity');
    });

    // ============================================
    // ENTREPRISES
    // ============================================
    Route::prefix('entreprises')->name('entreprises.')->group(function () {
        Route::get('/', [EntrepriseController::class, 'index'])->name('index');
        Route::get('/create', [EntrepriseController::class, 'create'])->name('create');
        Route::post('/', [EntrepriseController::class, 'store'])->name('store');
        Route::get('/{entreprise}', [EntrepriseController::class, 'show'])->name('show');
        Route::get('/{entreprise}/edit', [EntrepriseController::class, 'edit'])->name('edit');
        Route::put('/{entreprise}', [EntrepriseController::class, 'update'])->name('update');
        Route::delete('/{entreprise}', [EntrepriseController::class, 'destroy'])->name('destroy');
        Route::post('/{entreprise}/activate', [EntrepriseController::class, 'activate'])->name('activate');
        Route::post('/{entreprise}/deactivate', [EntrepriseController::class, 'deactivate'])->name('deactivate');
    });

    // ============================================
    // BOUTIQUES
    // ============================================
    Route::prefix('boutiques')->name('boutiques.')->group(function () {
        Route::get('/', [BoutiqueController::class, 'index'])->name('index');
        Route::get('/create', [BoutiqueController::class, 'create'])->name('create');
        Route::post('/', [BoutiqueController::class, 'store'])->name('store');
        Route::get('/switch/{boutique}', BoutiqueSwitchController::class)->name('switch');
        Route::get('/{boutique}', [BoutiqueController::class, 'show'])->name('show');
        Route::get('/{boutique}/edit', [BoutiqueController::class, 'edit'])->name('edit');
        Route::put('/{boutique}', [BoutiqueController::class, 'update'])->name('update');
        Route::delete('/{boutique}', [BoutiqueController::class, 'destroy'])->name('destroy');
        Route::post('/{boutique}/activate', [BoutiqueController::class, 'activate'])->name('activate');
        Route::post('/{boutique}/deactivate', [BoutiqueController::class, 'deactivate'])->name('deactivate');
        Route::post('/{boutique}/select', [BoutiqueController::class, 'select'])->name('select');
    });

    // ============================================
    // VENTES / FACTURES
    // ============================================
    Route::prefix('ventes')->name('ventes.')->group(function () {
        Route::get('/', [VenteController::class, 'index'])->name('index');
        Route::get('/create', [VenteController::class, 'create'])->name('create');
        Route::post('/', [VenteController::class, 'store'])->name('store');
        Route::get('/{vente}', [VenteController::class, 'show'])->name('show');
        Route::get('/{vente}/edit', [VenteController::class, 'edit'])->name('edit');
        Route::put('/{vente}', [VenteController::class, 'update'])->name('update');
        Route::delete('/{vente}', [VenteController::class, 'destroy'])->name('destroy');
        Route::post('/{vente}/valider', [VenteController::class, 'valider'])->name('valider');
        Route::post('/{vente}/annuler', [VenteController::class, 'annuler'])->name('annuler');
        Route::get('/{vente}/imprimer', [VenteController::class, 'imprimer'])->name('imprimer');
        Route::get('/{vente}/dupliquer', [VenteController::class, 'dupliquer'])->name('dupliquer');
        Route::post('/{vente}/paiement', [VenteController::class, 'addPaiement'])->name('paiement.store');
        Route::delete('/{vente}/paiement/{paiement}', [VenteController::class, 'removePaiement'])->name('paiement.destroy');
    });

    // ============================================
    // STOCK
    // ============================================
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/alertes', [StockController::class, 'alertes'])->name('alertes');

        // Mouvements
        Route::get('/mouvements', [MouvementStockController::class, 'index'])->name('mouvements.index');
        Route::get('/mouvements/create', [MouvementStockController::class, 'create'])->name('mouvements.create');
        Route::post('/mouvements', [MouvementStockController::class, 'store'])->name('mouvements.store');
        Route::get('/mouvements/{mouvement}', [MouvementStockController::class, 'show'])->name('mouvements.show');

        // Inventaire
        Route::get('/inventaire', [StockController::class, 'inventaire'])->name('inventaire');
        Route::post('/inventaire', [StockController::class, 'validerInventaire'])->name('inventaire.valider');

        // Transferts
        Route::get('/transferts', [StockController::class, 'transferts'])->name('transferts');
        Route::get('/transferts/create', [StockController::class, 'createTransfert'])->name('transferts.create');
        Route::post('/transferts', [StockController::class, 'storeTransfert'])->name('transferts.store');
        Route::get('/transferts/{transfert}', [StockController::class, 'showTransfert'])->name('transferts.show');
        Route::get('/transferts/{transfert}/edit', [StockController::class, 'editTransfert'])->name('transferts.edit');
        Route::put('/transferts/{transfert}', [StockController::class, 'updateTransfert'])->name('transferts.update');
        Route::delete('/transferts/{transfert}', [StockController::class, 'destroyTransfert'])->name('transferts.destroy');
        Route::post('/transferts/{transfert}/expedier', [StockController::class, 'expedierTransfert'])->name('transferts.expedier');
        Route::post('/transferts/{transfert}/recevoir', [StockController::class, 'recevoirTransfert'])->name('transferts.recevoir');
        Route::post('/transferts/{transfert}/annuler', [StockController::class, 'annulerTransfert'])->name('transferts.annuler');
    });

    // ============================================
    // RÉAPPROVISIONNEMENT
    // ============================================
    Route::prefix('reapprovisionnement')->name('reapprovisionnement.')->group(function () {
        Route::get('/', [ReapprovisionnementController::class, 'index'])->name('index');
        Route::get('/create', [ReapprovisionnementController::class, 'create'])->name('create');

        // Bons de commande
        Route::get('/bons-commande', [ReapprovisionnementController::class, 'bonsCommande'])->name('bons-commande.index');
        Route::get('/bons-commande/create', [ReapprovisionnementController::class, 'createBonCommande'])->name('bons-commande.create');
        Route::post('/bons-commande', [ReapprovisionnementController::class, 'storeBonCommande'])->name('bons-commande.store');
        Route::get('/bons-commande/{bonCommande}', [ReapprovisionnementController::class, 'showBonCommande'])->name('bons-commande.show');
        Route::get('/bons-commande/{bonCommande}/edit', [ReapprovisionnementController::class, 'editBonCommande'])->name('bons-commande.edit');
        Route::put('/bons-commande/{bonCommande}', [ReapprovisionnementController::class, 'updateBonCommande'])->name('bons-commande.update');
        Route::delete('/bons-commande/{bonCommande}', [ReapprovisionnementController::class, 'destroyBonCommande'])->name('bons-commande.destroy');
        Route::post('/bons-commande/{bonCommande}/envoyer', [ReapprovisionnementController::class, 'envoyerBonCommande'])->name('bons-commande.envoyer');
        Route::post('/bons-commande/{bonCommande}/annuler', [ReapprovisionnementController::class, 'annulerBonCommande'])->name('bons-commande.annuler');
        Route::get('/bons-commande/{bonCommande}/imprimer', [ReapprovisionnementController::class, 'imprimerBonCommande'])->name('bons-commande.imprimer');
        Route::get('/bons-commande/{bonCommande}/dupliquer', [ReapprovisionnementController::class, 'dupliquerBonCommande'])->name('bons-commande.dupliquer');

        // Réceptions
        Route::get('/receptions', [ReapprovisionnementController::class, 'receptions'])->name('receptions.index');
        Route::get('/receptions/create', [ReapprovisionnementController::class, 'createReception'])->name('receptions.create');
        Route::post('/receptions', [ReapprovisionnementController::class, 'storeReception'])->name('receptions.store');
        Route::get('/receptions/{reception}', [ReapprovisionnementController::class, 'showReception'])->name('receptions.show');
        Route::get('/receptions/{reception}/edit', [ReapprovisionnementController::class, 'editReception'])->name('receptions.edit');
        Route::put('/receptions/{reception}', [ReapprovisionnementController::class, 'updateReception'])->name('receptions.update');
        Route::delete('/receptions/{reception}', [ReapprovisionnementController::class, 'destroyReception'])->name('receptions.destroy');
        Route::post('/receptions/{reception}/valider', [ReapprovisionnementController::class, 'validerReception'])->name('receptions.valider');
    });

    // ============================================
    // CAISSE
    // ============================================
    Route::prefix('caisse')->name('caisse.')->group(function () {
        Route::get('/', [CaisseController::class, 'index'])->name('index');
        Route::get('/rapport-journalier', [CaisseController::class, 'rapportJournalier'])->name('rapport-journalier');

        // Mouvements
        Route::get('/sessions', [SessionCaisseController::class, 'index'])->name('sessions.index');
        Route::get('/sessions/create', [SessionCaisseController::class, 'create'])->name('sessions.create');
        Route::post('/sessions', [SessionCaisseController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{session}', [SessionCaisseController::class, 'show'])->name('sessions.show');
        Route::get('/sessions/{session}/fermer', [SessionCaisseController::class, 'fermer'])->name('sessions.fermer');
        Route::post('/sessions/{session}/fermer', [SessionCaisseController::class, 'forceFermer'])->name('sessions.force-fermer');
        Route::get('/sessions/{session}/cloturer', [SessionCaisseController::class, 'cloturer'])->name('sessions.cloturer');
        Route::post('/sessions/{session}/cloturer', [SessionCaisseController::class, 'storeCloture'])->name('sessions.store-cloture');

        // Mouvements
        Route::get('/mouvements', [MouvementCaisseController::class, 'index'])->name('mouvements.index');
        Route::get('/mouvements/create', [MouvementCaisseController::class, 'create'])->name('mouvements.create');
        Route::post('/mouvements', [MouvementCaisseController::class, 'store'])->name('mouvements.store');
        Route::get('/mouvements/{mouvement}', [MouvementCaisseController::class, 'show'])->name('mouvements.show');
        Route::get('/mouvements/{mouvement}/edit', [MouvementCaisseController::class, 'edit'])->name('mouvements.edit');
        Route::put('/mouvements/{mouvement}', [MouvementCaisseController::class, 'update'])->name('mouvements.update');
        Route::delete('/mouvements/{mouvement}', [MouvementCaisseController::class, 'destroy'])->name('mouvements.destroy');
        Route::get('/{caisse}', [CaisseController::class, 'show'])->name('show');
    });

    // ============================================
    // DÉPENSES
    // ============================================
    Route::prefix('depenses')->name('depenses.')->group(function () {
        // Catégories (avant /{depense})
        Route::get('/categories', [DepenseCategorieController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [DepenseCategorieController::class, 'create'])->name('categories.create');
        Route::post('/categories', [DepenseCategorieController::class, 'store'])->name('categories.store');
        Route::get('/categories/{categorie}', [DepenseCategorieController::class, 'show'])->name('categories.show');
        Route::get('/categories/{categorie}/edit', [DepenseCategorieController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{categorie}', [DepenseCategorieController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{categorie}', [DepenseCategorieController::class, 'destroy'])->name('categories.destroy');

        // Dépenses
        Route::get('/', [DepenseController::class, 'index'])->name('index');
        Route::get('/create', [DepenseController::class, 'create'])->name('create');
        Route::post('/', [DepenseController::class, 'store'])->name('store');
        Route::get('/{depense}', [DepenseController::class, 'show'])->name('show');
        Route::get('/{depense}/edit', [DepenseController::class, 'edit'])->name('edit');
        Route::put('/{depense}', [DepenseController::class, 'update'])->name('update');
        Route::delete('/{depense}', [DepenseController::class, 'destroy'])->name('destroy');
        Route::post('/{depense}/valider', [DepenseController::class, 'valider'])->name('valider');
        Route::post('/{depense}/rejeter', [DepenseController::class, 'rejeter'])->name('rejeter');
    });

    // ============================================
    // CRÉDIT CLIENT
    // ============================================
    Route::prefix('credits-client')->name('credits-client.')->group(function () {
        Route::get('/', [CreditClientController::class, 'index'])->name('index');
        Route::get('/create', [CreditClientController::class, 'create'])->name('create');
        Route::post('/', [CreditClientController::class, 'store'])->name('store');
        Route::get('/echances', [CreditClientController::class, 'echances'])->name('echances');
        Route::get('/relances', [CreditClientController::class, 'relances'])->name('relances');
        Route::get('/{credit}', [CreditClientController::class, 'show'])->name('show');
        Route::get('/{credit}/edit', [CreditClientController::class, 'edit'])->name('edit');
        Route::put('/{credit}', [CreditClientController::class, 'update'])->name('update');
        Route::delete('/{credit}', [CreditClientController::class, 'destroy'])->name('destroy');
        Route::post('/{credit}/paiement', [CreditClientController::class, 'addPaiement'])->name('paiement.store');
        Route::delete('/{credit}/paiement/{paiement}', [CreditClientController::class, 'removePaiement'])->name('paiement.destroy');
        Route::post('/{credit}/lettrer', [CreditClientController::class, 'lettrer'])->name('lettrer');
    });

    // ============================================
    // CRÉDIT FOURNISSEUR
    // ============================================
    Route::prefix('credits-fournisseur')->name('credits-fournisseur.')->group(function () {
        Route::get('/', [CreditFournisseurController::class, 'index'])->name('index');
        Route::get('/create', [CreditFournisseurController::class, 'create'])->name('create');
        Route::post('/', [CreditFournisseurController::class, 'store'])->name('store');
        Route::get('/echances', [CreditFournisseurController::class, 'echances'])->name('echances');
        Route::get('/{credit}', [CreditFournisseurController::class, 'show'])->name('show');
        Route::get('/{credit}/edit', [CreditFournisseurController::class, 'edit'])->name('edit');
        Route::put('/{credit}', [CreditFournisseurController::class, 'update'])->name('update');
        Route::delete('/{credit}', [CreditFournisseurController::class, 'destroy'])->name('destroy');
        Route::post('/{credit}/paiement', [CreditFournisseurController::class, 'addPaiement'])->name('paiement.store');
        Route::delete('/{credit}/paiement/{paiement}', [CreditFournisseurController::class, 'removePaiement'])->name('paiement.destroy');
        Route::post('/{credit}/lettrer', [CreditFournisseurController::class, 'lettrer'])->name('lettrer');
    });

    // ============================================
    // CLIENTS
    // ============================================
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/create', [ClientController::class, 'create'])->name('create');
        Route::post('/', [ClientController::class, 'store'])->name('store');
        Route::get('/{client}', [ClientController::class, 'show'])->name('show');
        Route::get('/{client}/edit', [ClientController::class, 'edit'])->name('edit');
        Route::put('/{client}', [ClientController::class, 'update'])->name('update');
        Route::delete('/{client}', [ClientController::class, 'destroy'])->name('destroy');
        Route::get('/{client}/historique', [ClientController::class, 'historique'])->name('historique');
        Route::get('/{client}/credit', [ClientController::class, 'credit'])->name('credit');
        Route::post('/{client}/toggle-actif', [ClientController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // FOURNISSEURS
    // ============================================
    Route::prefix('fournisseurs')->name('fournisseurs.')->group(function () {
        Route::get('/', [FournisseurController::class, 'index'])->name('index');
        Route::get('/create', [FournisseurController::class, 'create'])->name('create');
        Route::post('/', [FournisseurController::class, 'store'])->name('store');
        Route::get('/{fournisseur}', [FournisseurController::class, 'show'])->name('show');
        Route::get('/{fournisseur}/edit', [FournisseurController::class, 'edit'])->name('edit');
        Route::put('/{fournisseur}', [FournisseurController::class, 'update'])->name('update');
        Route::delete('/{fournisseur}', [FournisseurController::class, 'destroy'])->name('destroy');
        Route::get('/{fournisseur}/historique', [FournisseurController::class, 'historique'])->name('historique');
        Route::get('/{fournisseur}/credit', [FournisseurController::class, 'credit'])->name('credit');
        Route::post('/{fournisseur}/toggle-actif', [FournisseurController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // PRODUITS
    // ============================================
    Route::prefix('produits')->name('produits.')->group(function () {
        Route::get('/', [ProduitController::class, 'index'])->name('index');
        Route::get('/create', [ProduitController::class, 'create'])->name('create');
        Route::post('/', [ProduitController::class, 'store'])->name('store');
        Route::get('/import', [ProduitController::class, 'import'])->name('import');
        Route::post('/import', [ProduitController::class, 'processImport'])->name('import.process');
        Route::get('/export', [ProduitController::class, 'export'])->name('export');
        Route::get('/{produit}', [ProduitController::class, 'show'])->name('show');
        Route::get('/{produit}/edit', [ProduitController::class, 'edit'])->name('edit');
        Route::put('/{produit}', [ProduitController::class, 'update'])->name('update');
        Route::delete('/{produit}', [ProduitController::class, 'destroy'])->name('destroy');
        Route::post('/{produit}/toggle-actif', [ProduitController::class, 'toggleActif'])->name('toggle-actif');
        Route::get('/{produit}/stock', [ProduitController::class, 'stock'])->name('stock');
        Route::get('/{produit}/mouvements', [ProduitController::class, 'mouvements'])->name('mouvements');
    });

    // ============================================
    // CATÉGORIES
    // ============================================
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategorieController::class, 'index'])->name('index');
        Route::get('/create', [CategorieController::class, 'create'])->name('create');
        Route::post('/', [CategorieController::class, 'store'])->name('store');
        Route::get('/{categorie}', [CategorieController::class, 'show'])->name('show');
        Route::get('/{categorie}/edit', [CategorieController::class, 'edit'])->name('edit');
        Route::put('/{categorie}', [CategorieController::class, 'update'])->name('update');
        Route::delete('/{categorie}', [CategorieController::class, 'destroy'])->name('destroy');
        Route::post('/{categorie}/toggle-actif', [CategorieController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // MARQUES
    // ============================================
    Route::prefix('marques')->name('marques.')->group(function () {
        Route::get('/', [MarqueController::class, 'index'])->name('index');
        Route::get('/create', [MarqueController::class, 'create'])->name('create');
        Route::post('/', [MarqueController::class, 'store'])->name('store');
        Route::get('/{marque}', [MarqueController::class, 'show'])->name('show');
        Route::get('/{marque}/edit', [MarqueController::class, 'edit'])->name('edit');
        Route::put('/{marque}', [MarqueController::class, 'update'])->name('update');
        Route::delete('/{marque}', [MarqueController::class, 'destroy'])->name('destroy');
        Route::post('/{marque}/toggle-actif', [MarqueController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // UNITÉS
    // ============================================
    Route::prefix('unites')->name('unites.')->group(function () {
        Route::get('/', [UniteController::class, 'index'])->name('index');
        Route::get('/create', [UniteController::class, 'create'])->name('create');
        Route::post('/', [UniteController::class, 'store'])->name('store');
        Route::get('/{unite}', [UniteController::class, 'show'])->name('show');
        Route::get('/{unite}/edit', [UniteController::class, 'edit'])->name('edit');
        Route::put('/{unite}', [UniteController::class, 'update'])->name('update');
        Route::delete('/{unite}', [UniteController::class, 'destroy'])->name('destroy');
        Route::post('/{unite}/toggle-actif', [UniteController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // MODES DE PAIEMENT
    // ============================================
    Route::prefix('modes-paiement')->name('modes-paiement.')->group(function () {
        Route::get('/', [ModePaiementController::class, 'index'])->name('index');
        Route::get('/create', [ModePaiementController::class, 'create'])->name('create');
        Route::post('/', [ModePaiementController::class, 'store'])->name('store');
        Route::get('/{modePaiement}', [ModePaiementController::class, 'show'])->name('show');
        Route::get('/{modePaiement}/edit', [ModePaiementController::class, 'edit'])->name('edit');
        Route::put('/{modePaiement}', [ModePaiementController::class, 'update'])->name('update');
        Route::delete('/{modePaiement}', [ModePaiementController::class, 'destroy'])->name('destroy');
        Route::post('/{modePaiement}/toggle-actif', [ModePaiementController::class, 'toggleActif'])->name('toggle-actif');
    });

    // ============================================
    // RAPPORTS
    // ============================================
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('/ventes', [RapportController::class, 'ventes'])->name('ventes');
        Route::get('/stock', [RapportController::class, 'stock'])->name('stock');
        Route::get('/caisse', [RapportController::class, 'caisse'])->name('caisse');
        Route::get('/depenses', [RapportController::class, 'depenses'])->name('depenses');
        Route::get('/credits-client', [RapportController::class, 'creditsClient'])->name('credits-client');
        Route::get('/credits-fournisseur', [RapportController::class, 'creditsFournisseur'])->name('credits-fournisseur');
        Route::get('/clients', [RapportController::class, 'clients'])->name('clients');
        Route::get('/fournisseurs', [RapportController::class, 'fournisseurs'])->name('fournisseurs');
        Route::get('/produits', [RapportController::class, 'produits'])->name('produits');
        Route::get('/marges', [RapportController::class, 'marges'])->name('marges');
        Route::get('/top-produits', [RapportController::class, 'topProduits'])->name('top-produits');
        Route::get('/top-clients', [RapportController::class, 'topClients'])->name('top-clients');
        Route::post('/export', [RapportController::class, 'export'])->name('export');
        Route::post('/generate', [RapportController::class, 'generate'])->name('generate');
    });

    // ============================================
    // PARAMÈTRES
    // ============================================
    Route::prefix('parametres')->name('parametres.')->group(function () {
        Route::get('/', [ParametreController::class, 'index'])->name('index');

        // Configuration
        Route::get('/general', [ParametreController::class, 'general'])->name('general');
        Route::put('/general', [ParametreController::class, 'updateGeneral'])->name('general.update');
        Route::get('/entreprise', [ParametreController::class, 'entreprise'])->name('entreprise');
        Route::put('/entreprise', [ParametreController::class, 'updateEntreprise'])->name('entreprise.update');
        Route::get('/boutique', [ParametreController::class, 'boutique'])->name('boutique');
        Route::put('/boutique', [ParametreController::class, 'updateBoutique'])->name('boutique.update');
        Route::get('/tva', [ParametreController::class, 'tva'])->name('tva');
        Route::put('/tva', [ParametreController::class, 'updateTva'])->name('tva.update');

        // TVA CRUD
        Route::get('/tva/create', [ParametreController::class, 'createTva'])->name('tva.create');
        Route::post('/tva', [ParametreController::class, 'storeTva'])->name('tva.store');
        Route::get('/tva/{tva}/edit', [ParametreController::class, 'editTva'])->name('tva.edit');
        Route::put('/tva/{tva}', [ParametreController::class, 'updateTvaRecord'])->name('tva.update-record');
        Route::delete('/tva/{tva}', [ParametreController::class, 'destroyTva'])->name('tva.destroy');

        Route::get('/numérotation', [ParametreController::class, 'numerotation'])->name('numerotation');
        Route::put('/numérotation', [ParametreController::class, 'updateNumerotation'])->name('numerotation.update');

        // Maintenance
        Route::get('/sauvegarde', [ParametreController::class, 'sauvegarde'])->name('sauvegarde');
        Route::post('/sauvegarde', [ParametreController::class, 'createSauvegarde'])->name('sauvegarde.create');
        Route::post('/sauvegarde/restaurer', [ParametreController::class, 'restaurerSauvegarde'])->name('sauvegarde.restaurer');
        Route::get('/sauvegarde/{nom}/download', [ParametreController::class, 'downloadSauvegarde'])->name('sauvegarde.download');
        Route::delete('/sauvegarde/{nom}', [ParametreController::class, 'deleteSauvegarde'])->name('sauvegarde.delete');
        Route::put('/sauvegarde/auto', [ParametreController::class, 'updateSauvegardeAuto'])->name('sauvegarde.updateAuto');
        Route::get('/logs', [ParametreController::class, 'logs'])->name('logs');
        Route::post('/logs/export', [ParametreController::class, 'exportLogs'])->name('logs.export');
        Route::post('/logs/clean', [ParametreController::class, 'cleanLogs'])->name('logs.clean');
        Route::get('/logs/{log}/details', [ParametreController::class, 'logDetails'])->name('logs.details');
    });

    // ============================================
    // PROFIL (Breeze)
    // ============================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ============================================
    // ROUTES AJAX (interactions du frontend)
    // ============================================
    Route::prefix('api')->name('api.')->group(function () {
        // Sélection de boutique
        Route::post('/boutique/select', [BoutiqueController::class, 'apiSelect'])->name('boutique.select');
        Route::get('/boutique/current', [BoutiqueController::class, 'apiCurrent'])->name('boutique.current');

        // Recherche (autocomplétion)
        Route::get('/produits/search', [ProduitController::class, 'search'])->name('produits.search');
        Route::get('/clients/search', [ClientController::class, 'search'])->name('clients.search');
        Route::get('/fournisseurs/search', [FournisseurController::class, 'search'])->name('fournisseurs.search');
        Route::get('/categories/search', [CategorieController::class, 'search'])->name('categories.search');

        // Vérification du stock
        Route::get('/stock/check/{produit}/{boutique}', [StockController::class, 'checkDisponibilite'])->name('stock.check');

        // Widgets du tableau de bord
        Route::get('/dashboard/widgets', [DashboardController::class, 'widgets'])->name('dashboard.widgets');

        // Notifications
        Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{id}/read', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');

        // Statistiques rapides
        Route::get('/stats/ventes', [VenteController::class, 'quickStats'])->name('stats.ventes');
        Route::get('/stats/stock', [StockController::class, 'quickStats'])->name('stats.stock');
        Route::get('/stats/caisse', [CaisseController::class, 'quickStats'])->name('stats.caisse');
    });
});
