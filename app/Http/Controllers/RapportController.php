<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;
use App\Models\Vente;
use App\Models\VenteLigne;
use App\Models\Produit;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\Categorie;
use App\Models\Marque;
use App\Models\Unite;
use App\Models\Boutique;
use App\Models\MouvementCaisse;
use App\Models\Depense;
use App\Models\CreditClient;
use App\Models\CreditFournisseur;

class RapportController extends Controller
{
    private function getBoutiqueId()
    {
        // Priorité: request input > session > user > first boutique
        if (request()->has('boutique_id') && request('boutique_id')) {
            return request('boutique_id');
        }
        if (session('boutique_id')) {
            return session('boutique_id');
        }
        if (auth()->check() && auth()->user()->boutique_id) {
            return auth()->user()->boutique_id;
        }
        return Boutique::where('statut', 'actif')->value('id');
    }

    /**
     * Display the reports dashboard.
     */
    public function index()
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        return view('rapports.index', compact('boutiques'));
    }

    /**
     * Sales report.
     */
    public function ventes(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $query = Vente::query()
            ->with(['boutique', 'client', 'utilisateur'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_vente', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_vente', '<=', $request->date_fin));

        // Totals on full query
        $ca_ht = (clone $query)->sum('total_ht');
        $ca_ttc = (clone $query)->sum('total_ttc');
        $nb_ventes = (clone $query)->count();
        $panier_moyen = $nb_ventes > 0 ? $ca_ttc / $nb_ventes : 0;

        $ventes = $query->latest('date_vente')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.ventes', compact('ventes', 'boutiques', 'ca_ht', 'ca_ttc', 'nb_ventes', 'panier_moyen'));
    }

    /**
     * Stock report.
     */
   public function stock(Request $request)
{
    $boutiqueId = $this->getBoutiqueId();

    $boutiques = Boutique::where('statut', 'actif')->get();

    $query = \App\Models\Stock::query()
        ->with(['produit', 'boutique'])        
        ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->whereHas('produit', function ($sq) use ($request) {
                $sq->where('nom', 'like', '%' . $request->search . '%');
            });
        })
        ->when($request->filtre === 'alerte', function ($q) {
            $q->whereRaw(
                'quantite <= (SELECT seuil_alerte FROM produits WHERE id = stocks.produit_id)
                AND quantite > 0'
            );
        })
        ->when($request->filtre === 'rupture', function ($q) {
            $q->where('quantite', '<=', 0);
        })
        ->latest('updated_at');

    // Nombre de produits en stock
    $nbProduitsStock = (clone $query)->count();

    // Valorisation du stock au prix d'achat
    $valorisationHt = \App\Models\Stock::query()
        ->from('stocks as s')
        ->join('produits as p', 's.produit_id', '=', 'p.id')
        ->when($boutiqueId, fn($q) => $q->where('s.boutique_id', $boutiqueId))
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('p.nom', 'like', '%' . $request->search . '%');
        })
        ->when($request->filtre === 'alerte', function ($q) {
            $q->whereRaw(
                's.quantite <= (SELECT seuil_alerte FROM produits WHERE id = s.produit_id)
                AND s.quantite > 0'
            );
        })
        ->when($request->filtre === 'rupture', function ($q) {
            $q->where('s.quantite', '<=', 0);
        })
        ->selectRaw('SUM(s.quantite * p.prix_achat) as total_ht')
        ->value('total_ht');

    // Produits en alerte
    $nbAlerte = (clone $query)
        ->whereRaw(
            'quantite <= (SELECT seuil_alerte FROM produits WHERE id = stocks.produit_id)
            AND quantite > 0'
        )
        ->count();

    // Produits en rupture
    $nbRupture = (clone $query)
        ->where('quantite', '<=', 0)
        ->count();

    $stocks = $query->paginate(15)->withQueryString();

    return view('rapports.stock', compact(
        'stocks',
        'boutiques',
        'nbProduitsStock',
        'valorisationHt',
        'nbAlerte',
        'nbRupture'
    ));
}
    /**
     * Export du rapport de stock en PDF.
     */
    public function exportStockPdf(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $query = \App\Models\Stock::query()
            ->with(['produit', 'boutique'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->whereHas('produit', function ($sq) use ($request) {
                    $sq->where('nom', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filtre === 'alerte', function ($q) {
                $q->whereRaw(
                    'quantite <= (SELECT seuil_alerte FROM produits WHERE id = stocks.produit_id)
                    AND quantite > 0'
                );
            })
            ->when($request->filtre === 'rupture', function ($q) {
                $q->where('quantite', '<=', 0);
            })
            ->latest('updated_at');

        $stocks = $query->get();

        $nbProduitsStock = $stocks->count();

        $valorisationHt = $stocks->sum(function ($stock) {
            return $stock->quantite * ($stock->produit->prix_achat ?? 0);
        });

        $nbAlerte = $stocks->filter(function ($stock) {
            return $stock->quantite > 0
                && $stock->quantite <= ($stock->produit->seuil_alerte ?? 0);
        })->count();

        $nbRupture = $stocks->filter(function ($stock) {
            return $stock->quantite <= 0;
        })->count();

        return Pdf::view('rapports.pdf.stock', compact(
            'stocks',
            'nbProduitsStock',
            'valorisationHt',
            'nbAlerte',
            'nbRupture'
        ))
            ->format('a4')
            ->name('rapport-stock-' . now()->format('Y-m-d-His') . '.pdf')
            ->download();
    }

    /**
     * Purchases report (Achats).
     */
    public function achats(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        // Pour les achats, on utilise les crédits fournisseurs ou on peut avoir un modèle Achat
        $credits = CreditFournisseur::query()
            ->with(['fournisseur', 'boutique', 'bonCommande'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_emission', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_emission', '<=', $request->date_fin))
            ->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.achats', compact('credits', 'boutiques'));
    }

    /**
     * Cash register report.
     */
    public function caisse(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $caisses = \App\Models\Caisse::where('actif', true)->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->get();

        $query = MouvementCaisse::query()
            ->with(['session.caisse', 'user'])
            ->when($boutiqueId, fn($q) => $q->whereHas('session.caisse', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_mouvement', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_mouvement', '<=', $request->date_fin))
            ->when($request->type, fn($q) => $q->where('type', $request->type));

        // Calculate totals on full query before pagination
        $totalDepots = (clone $query)->where('type', 'depot')->sum('montant');
        $totalRetraits = (clone $query)->where('type', 'retrait')->sum('montant');
        $solde = $totalDepots - $totalRetraits;
        $nbSessions = (clone $query)->distinct('session_id')->count();

        $mouvements = $query->latest('date_mouvement')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.caisse', compact('mouvements', 'boutiques', 'caisses', 'totalDepots', 'totalRetraits', 'solde', 'nbSessions'));
    }

    /**
     * Expenses report.
     */

/**
 * Expenses report.
 */
public function depenses(Request $request)
{
    $boutiqueId = $this->getBoutiqueId();

    $boutiques = Boutique::where('statut', 'actif')->get();

    $query = Depense::query()
        ->with(['boutique', 'utilisateur'])
        ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
        ->when($request->date_debut, fn($q) => $q->whereDate('date_depense', '>=', $request->date_debut))
        ->when($request->date_fin, fn($q) => $q->whereDate('date_depense', '<=', $request->date_fin));

    $totalDepenses = (clone $query)->sum('montant');

    $nbDepenses = (clone $query)->count();

    $moyenneDepense = $nbDepenses > 0
        ? $totalDepenses / $nbDepenses
        : 0;

    $depenses = $query->latest('date_depense')
        ->paginate(15)
        ->withQueryString();

    return view('rapports.depenses', compact(
        'depenses',
        'boutiques',
        'totalDepenses',
        'nbDepenses',
        'moyenneDepense'
    ));
}

    /**
     * Client credits report.
     */
    public function creditsClient(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $clients = Client::where('actif', true)->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->get();

        $query = CreditClient::query()
            ->with(['client', 'boutique', 'vente', 'paiements'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_emission', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_emission', '<=', $request->date_fin))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut));

        // Totaux on full query
        $totalCredits = (clone $query)->sum('montant');
        $totalPaye = (clone $query)->sum('montant_paye');
        $totalRestant = (clone $query)->sum('montant_restant');
        $encoursTotal = (clone $query)->where('statut', '!=', 'solde')->sum('montant_restant');
        $enRetard = (clone $query)->where('statut', 'en_retard')->sum('montant_restant');
        $aEcheance = (clone $query)->where('statut', 'en_cours')
            ->whereDate('date_echeance', '<=', now()->addDays(30))
            ->sum('montant_restant');
        $nbCredits = (clone $query)->where('statut', '!=', 'solde')->count();

        $credits = $query->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.credits-clients', compact('credits', 'boutiques', 'clients', 'totalCredits', 'totalPaye', 'totalRestant', 'encoursTotal', 'enRetard', 'aEcheance', 'nbCredits'));
    }

    /**
     * Supplier credits report.
     */
    public function creditsFournisseur(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $fournisseurs = Fournisseur::where('actif', true)->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->get();

        $query = CreditFournisseur::query()
            ->with(['fournisseur', 'boutique', 'bonCommande', 'paiements'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_emission', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_emission', '<=', $request->date_fin))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut));

        // Totaux on full query
        $totalCredits = (clone $query)->sum('montant');
        $totalPaye = (clone $query)->sum('montant_paye');
        $totalRestant = (clone $query)->sum('montant_restant');
        $dettesTotales = (clone $query)->where('statut', '!=', 'solde')->sum('montant_restant');
        $enRetard = (clone $query)->where('statut', 'en_retard')->sum('montant_restant');
        $aEcheance = (clone $query)->where('statut', 'en_cours')
            ->whereDate('date_echeance', '<=', now()->addDays(30))
            ->sum('montant_restant');
        $nbCredits = (clone $query)->where('statut', '!=', 'solde')->count();

        $credits = $query->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.credits-fournisseurs', compact('credits', 'boutiques', 'fournisseurs', 'totalCredits', 'totalPaye', 'totalRestant', 'dettesTotales', 'enRetard', 'aEcheance', 'nbCredits'));
    }

    /**
     * Profitability report.
     */
    public function rentabilite(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        return view('rapports.rentabilite', compact('boutiques'));
    }

    /**
     * Clients report.
     */
    public function clients(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $query = Client::query()
            ->with(['boutique', 'ventes', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->withCount(['ventes as nb_ventes' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))])
            ->withSum(['ventes as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'total_ht')
            ->withSum(['credits as credit_encours' => fn($q) => $q->where('statut', '!=', 'solde')], 'montant_restant');

        // Totaux on full query
        $totalClients = (clone $query)->count();
        $totalCa = (clone $query)->sum('ca_ht');

        $clients = $query->paginate(15)
            ->withQueryString();

        // Calculate panier_moyen and last purchase
        $clients->getCollection()->transform(function ($client) {
            $client->panier_moyen = $client->nb_ventes > 0 ? ($client->ca_ht ?? 0) / $client->nb_ventes : 0;
            $client->dernier_achat = $client->ventes()->latest('date_vente')->first()?->date_vente;
            return $client;
        });

        return view('rapports.clients', compact('clients', 'boutiques', 'totalClients', 'totalCa'));
    }

    /**
     * Fournisseurs report.
     */
    public function fournisseurs(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $query = Fournisseur::query()
            ->with(['boutique', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->withCount(['credits as commandes_count' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))])
            ->withSum(['credits as achats_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))], 'montant_initial')
            ->withSum(['credits as achats_ttc' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))], 'montant_initial');

        // Totaux on full query
        $totalFournisseurs = (clone $query)->count();
        $totalCommandes = (clone $query)->sum('commandes_count');
        $totalAchatsHt = (clone $query)->sum('achats_ht');
        $totalAchatsTtc = (clone $query)->sum('achats_ttc');

        $fournisseurs = $query->paginate(15)
            ->withQueryString();

        return view('rapports.fournisseurs', compact('fournisseurs', 'boutiques', 'totalFournisseurs', 'totalCommandes', 'totalAchatsHt', 'totalAchatsTtc'));
    }

    
    /**
 * Produits report.
 */
public function produits(Request $request)
{
    $boutiqueId = $this->getBoutiqueId();

    $boutiques = Boutique::where('statut', 'actif')->get();

    $query = Produit::query()
        ->with([
            'stocks' => fn($q) => $q->where('boutique_id', $boutiqueId)
        ])
        ->when($boutiqueId, fn($q) => $q->whereHas(
            'stocks',
            fn($sq) => $sq->where('boutique_id', $boutiqueId)
        ))
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('nom', 'like', '%' . $request->search . '%');
        })
        ->withSum([
            'lignesVente as quantite_vendue' => fn($q) => $q
                ->when($request->date_debut, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)
                ))
                ->when($request->date_fin, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)
                ))
        ], 'quantite')
        ->withSum([
            'lignesVente as ca_ht' => fn($q) => $q
                ->when($request->date_debut, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)
                ))
                ->when($request->date_fin, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)
                ))
        ], 'total_ht')
        ->withSum([
            'lignesVente as cout_total' => fn($q) => $q
                ->when($request->date_debut, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)
                ))
                ->when($request->date_fin, fn($sq) => $sq->whereHas(
                    'vente',
                    fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)
                ))
        ], 'prix_unitaire_ht');

    // Récupération des produits pour calculer les statistiques
    $produitsStats = (clone $query)->get();

    $totalProduits = $produitsStats->count();

    $produitsVendus = $produitsStats->filter(function ($produit) {
        return ($produit->quantite_vendue ?? 0) > 0;
    })->count();

    $produitsNonVendus = $totalProduits - $produitsVendus;

    $marges = $produitsStats
        ->filter(function ($produit) {
            return ($produit->ca_ht ?? 0) > 0;
        })
        ->map(function ($produit) {
            $ca = $produit->ca_ht ?? 0;
            $cout = ($produit->cout_total ?? 0) * ($produit->quantite_vendue ?? 0);

            return (($ca - $cout) / $ca) * 100;
        });

    $margeMoyenne = $marges->isNotEmpty()
        ? $marges->avg()
        : 0;

    // Pagination
    $produits = $query->paginate(15)->withQueryString();

    // Calcul des marges pour chaque produit affiché
    $produits->getCollection()->transform(function ($produit) {

        $ca = $produit->ca_ht ?? 0;
        $cout = ($produit->cout_total ?? 0) * ($produit->quantite_vendue ?? 0);

        $produit->marge_euro = $ca - $cout;

        $produit->marge_pourcent = $ca > 0
            ? (($ca - $cout) / $ca) * 100
            : 0;

        return $produit;
    });

    return view('rapports.produits', compact(
        'produits',
        'boutiques',
        'totalProduits',
        'produitsVendus',
        'produitsNonVendus',
        'margeMoyenne'
    ));
}

    /**
     * Marges report.
     */
    public function marges(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $groupBy = $request->get('group_by', 'categorie');

        $baseQuery = VenteLigne::query()
            ->join('ventes', 'vente_lignes.vente_id', '=', 'ventes.id')
            ->join('produits', 'vente_lignes.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('ventes.date_vente', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('ventes.date_vente', '<=', $request->date_fin))
            ->where('ventes.statut', 'validee');

        // Build select/groupBy based on groupBy parameter
        $query = clone $baseQuery;
        switch ($groupBy) {
            case 'produit':
                $query->selectRaw('produits.nom as groupe, COUNT(*) as nb_ventes, SUM(vente_lignes.quantite) as quantite_totale, SUM(vente_lignes.total_ht) as ca_ht, SUM(vente_lignes.prix_unitaire_ht * vente_lignes.quantite) as cout_total')
                    ->groupBy('produits.id', 'produits.nom');
                break;
            case 'client':
                $query->join('clients', 'ventes.client_id', '=', 'clients.id')
                    ->selectRaw('clients.nom as groupe, COUNT(*) as nb_ventes, SUM(vente_lignes.quantite) as quantite_totale, SUM(vente_lignes.total_ht) as ca_ht, SUM(vente_lignes.prix_unitaire_ht * vente_lignes.quantite) as cout_total')
                    ->groupBy('clients.id', 'clients.nom');
                break;
            case 'mois':
                $query->selectRaw('DATE_FORMAT(ventes.date_vente, "%Y-%m") as groupe, COUNT(*) as nb_ventes, SUM(vente_lignes.quantite) as quantite_totale, SUM(vente_lignes.total_ht) as ca_ht, SUM(vente_lignes.prix_unitaire_ht * vente_lignes.quantite) as cout_total')
                    ->groupBy('groupe');
                break;
            default: // categorie
                $query->join('categories', 'produits.categorie_id', '=', 'categories.id')
                    ->selectRaw('categories.nom as groupe, COUNT(*) as nb_ventes, SUM(vente_lignes.quantite) as quantite_totale, SUM(vente_lignes.total_ht) as ca_ht, SUM(vente_lignes.prix_unitaire_ht * vente_lignes.quantite) as cout_total')
                    ->groupBy('categories.id', 'categories.nom');
        }

        // Totals on full query (without pagination)
        $totalsQuery = clone $query;
        $caTotal = $totalsQuery->sum('ca_ht');

        $totalsQuery = clone $query;
        $totalsQuery->get()->transform(function ($item) {
            $item->marge_euro = ($item->ca_ht ?? 0) - ($item->cout_total ?? 0);
            return $item;
        });
        $margeTotale = $totalsQuery->sum('marge_euro');

        $margeGlobale = $caTotal > 0 ? ($margeTotale / $caTotal) * 100 : 0;

        $marges = $query->paginate(15)->withQueryString();

        // Ajouter marge calculée
        $marges->getCollection()->transform(function ($item) {
            $item->marge_euro = ($item->ca_ht ?? 0) - ($item->cout_total ?? 0);
            $item->marge_pourcent = ($item->ca_ht ?? 0) > 0 ? (($item->marge_euro ?? 0) / ($item->ca_ht ?? 0)) * 100 : 0;
            return $item;
        });

        $nbLignes = $marges->sum('nb_ventes');

        return view('rapports.marges', compact('marges', 'boutiques', 'caTotal', 'margeTotale', 'margeGlobale', 'nbLignes'));
    }

    /**
     * Top produits report.
     */
    public function topProduits(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $tri = $request->get('tri', 'quantite');

        $query = Produit::query()
            ->with(['categorie', 'stocks' => fn($q) => $q->where('boutique_id', $boutiqueId)])
            ->when($boutiqueId, fn($q) => $q->whereHas('stocks', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->withCount(['lignesVente as quantite_vendue' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))])
            ->withSum(['lignesVente as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'total_ht')
            ->withSum(['lignesVente as cout_total' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'prix_achat');

        // Order by
        $orderBy = $tri === 'quantite' ? 'quantite_vendue' : ($tri === 'ca' ? 'ca_ht' : ($tri === 'marge' ? 'cout_total' : ($tri === 'marge_pct' ? 'marge_pourcent' : 'stock_actuel')));
        $query->orderBy($orderBy, 'desc');

        // Totals on full query
        $totalProduits = (clone $query)->count();

        $topProduits = $query->paginate(15)->withQueryString();

        // Calculer marge_pourcent pour chaque produit
        $topProduits->getCollection()->transform(function ($produit) {
            $ca = $produit->ca_ht ?? 0;
            $cout = $produit->cout_total ?? 0;
            $produit->marge_euro = $ca - $cout;
            $produit->marge_pourcent = $ca > 0 ? (($ca - $cout) / $ca) * 100 : 0;
            $produit->stock_actuel = $produit->stocks->first()->quantite ?? 0;
            $produit->seuil_alerte = $produit->seuil_alerte ?? 0;
            return $produit;
        });

        $topCaProduit = $topProduits->first();
        $topMargeProduit = $topProduits->sortByDesc('marge_pourcent')->first();

        return view('rapports.top-produits', compact('topProduits', 'boutiques', 'totalProduits', 'topCaProduit', 'topMargeProduit'));
    }

    /**
     * Top clients report.
     */
    public function topClients(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $tri = $request->get('tri', 'ca');

        $query = Client::query()
            ->with(['boutique', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->withCount(['ventes as nb_ventes' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))])
            ->withSum(['ventes as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'total_ht')
            ->withSum(['ventes as cout_total' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'prix_achat')
            ->withSum(['credits as credit_encours' => fn($q) => $q->where('statut', '!=', 'solde')], 'montant_restant')
            ->when($tri === 'ca', fn($q) => $q->orderBy('ca_ht', 'desc'))
            ->when($tri === 'marge', fn($q) => $q->orderBy('cout_total', 'desc'))
            ->when($tri === 'nb_ventes', fn($q) => $q->orderBy('nb_ventes', 'desc'))
            ->when($tri === 'credit', fn($q) => $q->orderBy('credit_encours', 'desc'))
            ->when($tri === 'anciennete', fn($q) => $q->orderBy('created_at', 'asc'));

        // Totals on full query
        $clientsActifs = (clone $query)->count();
        $creditTotal = (clone $query)->sum('credit_encours');
        $caTotal = (clone $query)->sum('ca_ht');

        $topClients = $query->paginate(15)->withQueryString();

        // Calculer marge_pourcent pour chaque client
        $topClients->getCollection()->transform(function ($client) {
            $ca = $client->ca_ht ?? 0;
            $cout = $client->cout_total ?? 0;
            $client->marge_euro = $ca - $cout;
            $client->marge_pourcent = $ca > 0 ? (($ca - $cout) / $ca) * 100 : 0;
            $client->credit_encours = $client->credit_encours ?? 0;
            $client->derniere_vente = $client->ventes()->latest('date_vente')->first()?->date_vente;
            return $client;
        });

        $topCaClient = $topClients->first();
        $panierMoyen = $clientsActifs > 0 ? $caTotal / $clientsActifs : 0;

        return view('rapports.top-clients', compact('topClients', 'boutiques', 'clientsActifs', 'topCaClient', 'creditTotal', 'panierMoyen'));
    }

    /**
     * Export report.
     */
    public function export(Request $request)
    {
        // TODO: Implement export functionality
        return redirect()->back()->with('info', 'Export en cours de développement');
    }

    /**
     * Create backup.
     */
    public function createSauvegarde(Request $request)
    {
        // TODO: Implement backup creation
        return redirect()->back()->with('info', 'Sauvegarde en cours de développement');
    }
}