<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\Models\Entreprise;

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

        $ventes = Vente::query()
            ->with(['boutique', 'client', 'utilisateur'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_vente', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_vente', '<=', $request->date_fin))
            ->latest('date_vente')
            ->paginate(15)
            ->withQueryString();

        // Calculer les totaux
        $ca_ht = $ventes->sum('total_ht');
        $ca_ttc = $ventes->sum('total_ttc');
        $nb_ventes = $ventes->count();
        $panier_moyen = $nb_ventes > 0 ? $ca_ttc / $nb_ventes : 0;

        return view('rapports.ventes', compact('ventes', 'boutiques', 'ca_ht', 'ca_ttc', 'nb_ventes', 'panier_moyen'));
    }

    /**
     * Stock report.
     */
    public function stock(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $categories = Categorie::where('actif', true)->get();

        $produits = Produit::query()
            ->with(['categorie', 'marque', 'unite', 'stocks' => fn($q) => $q->where('boutique_id', $boutiqueId)])
            ->when($boutiqueId, fn($q) => $q->whereHas('stocks', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->paginate(15)
            ->withQueryString();

        return view('rapports.stock', compact('produits', 'boutiques', 'categories'));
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

        $mouvements = MouvementCaisse::query()
            ->with(['session.caisse', 'user'])
            ->when($boutiqueId, fn($q) => $q->whereHas('session.caisse', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_mouvement', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_mouvement', '<=', $request->date_fin))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->latest('date_mouvement')
            ->paginate(15)
            ->withQueryString();

        // Totaux
        $totalDepots = $mouvements->where('type', 'depot')->sum('montant');
        $totalRetraits = $mouvements->where('type', 'retrait')->sum('montant');
        $solde = $totalDepots - $totalRetraits;

        return view('rapports.caisse', compact('mouvements', 'boutiques', 'caisses', 'totalDepots', 'totalRetraits', 'solde'));
    }

    /**
     * Expenses report.
     */
    public function depenses(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $categories = \App\Models\DepenseCategorie::where('actif', true)->get();

        $depenses = Depense::query()
            ->with(['categorie', 'boutique', 'utilisateur', 'modePaiement'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_depense', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_depense', '<=', $request->date_fin))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->latest('date_depense')
            ->paginate(15)
            ->withQueryString();

        $totalDepenses = $depenses->sum('montant_ttc');

        return view('rapports.depenses', compact('depenses', 'boutiques', 'categories', 'totalDepenses'));
    }

    /**
     * Client credits report.
     */
    public function creditsClient(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $clients = Client::where('actif', true)->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->get();

        $credits = CreditClient::query()
            ->with(['client', 'boutique', 'vente', 'paiements'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_emission', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_emission', '<=', $request->date_fin))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        // Totaux
        $totalCredits = $credits->sum('montant');
        $totalPaye = $credits->sum('montant_paye');
        $totalRestant = $credits->sum('montant_restant');

        return view('rapports.credits-clients', compact('credits', 'boutiques', 'clients', 'totalCredits', 'totalPaye', 'totalRestant'));
    }

    /**
     * Supplier credits report.
     */
    public function creditsFournisseur(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $fournisseurs = Fournisseur::where('actif', true)->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->get();

        $credits = CreditFournisseur::query()
            ->with(['fournisseur', 'boutique', 'bonCommande', 'paiements'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_emission', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_emission', '<=', $request->date_fin))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        // Totaux
        $totalCredits = $credits->sum('montant');
        $totalPaye = $credits->sum('montant_paye');
        $totalRestant = $credits->sum('montant_restant');

        return view('rapports.credits-fournisseurs', compact('credits', 'boutiques', 'fournisseurs', 'totalCredits', 'totalPaye', 'totalRestant'));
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

        $clients = Client::query()
            ->with(['boutique', 'ventes', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->withCount(['ventes as nb_ventes' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))])
            ->withSum(['ventes as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'total_ht')
            ->withSum(['credits as credit_encours' => fn($q) => $q->where('statut', '!=', 'solde')], 'montant_restant')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.clients', compact('clients', 'boutiques'));
    }

    /**
     * Fournisseurs report.
     */
    public function fournisseurs(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $fournisseurs = Fournisseur::query()
            ->with(['boutique', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->withCount(['credits as commandes_count' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))])
            ->withSum(['credits as achats_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))], 'montant_initial')
            ->withSum(['credits as achats_ttc' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_echeance', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_echeance', '<=', $request->date_fin))], 'montant_initial')
            ->paginate(15)
            ->withQueryString();

        return view('rapports.fournisseurs', compact('fournisseurs', 'boutiques'));
    }

    /**
     * Produits report.
     */
    public function produits(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();
        $categories = Categorie::where('actif', true)->get();

        $produits = Produit::query()
            ->with(['categorie', 'marque', 'unite', 'stocks' => fn($q) => $q->where('boutique_id', $boutiqueId)])
            ->when($boutiqueId, fn($q) => $q->whereHas('stocks', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->withCount(['lignesVente as quantite_vendue' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))])
            ->withSum(['lignesVente as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'total_ht')
            ->withSum(['lignesVente as cout_total' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'prix_achat')
            ->paginate(15)
            ->withQueryString();

        // Calculer les totaux pour les stats
        $totalProduits = $produits->count();
        $produitsVendus = $produits->filter(fn($p) => ($p->quantite_vendue ?? 0) > 0)->count();
        $produitsNonVendus = $totalProduits - $produitsVendus;
        $margeMoyenne = $produitsVendus > 0 ? $produits->filter(fn($p) => ($p->quantite_vendue ?? 0) > 0)->avg('marge_pourcent') : 0;

        return view('rapports.produits', compact('produits', 'boutiques', 'categories', 'totalProduits', 'produitsVendus', 'produitsNonVendus', 'margeMoyenne'));
    }

    /**
     * Marges report.
     */
    public function marges(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();
        $boutiques = Boutique::where('statut', 'actif')->get();

        $groupBy = $request->get('group_by', 'categorie');

        $query = VenteLigne::query()
            ->join('ventes', 'vente_lignes.vente_id', '=', 'ventes.id')
            ->join('produits', 'vente_lignes.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->when($request->date_debut, fn($q) => $q->whereDate('ventes.date_vente', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('ventes.date_vente', '<=', $request->date_fin))
            ->where('ventes.statut', 'validee');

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

        $marges = $query->paginate(15)->withQueryString();

        // Ajouter marge calculée
        $marges->getCollection()->transform(function ($item) {
            $item->marge_euro = ($item->ca_ht ?? 0) - ($item->cout_total ?? 0);
            $item->marge_pourcent = ($item->ca_ht ?? 0) > 0 ? (($item->marge_euro ?? 0) / ($item->ca_ht ?? 0)) * 100 : 0;
            return $item;
        });

        // Totaux globaux
        $caTotal = $marges->sum('ca_ht');
        $margeTotale = $marges->sum('marge_euro');
        $margeGlobale = $caTotal > 0 ? ($margeTotale / $caTotal) * 100 : 0;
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

        $topProduits = Produit::query()
            ->with(['categorie', 'stocks' => fn($q) => $q->where('boutique_id', $boutiqueId)])
            ->when($boutiqueId, fn($q) => $q->whereHas('stocks', fn($sq) => $sq->where('boutique_id', $boutiqueId)))
            ->withCount(['lignesVente as quantite_vendue' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))])
            ->withSum(['lignesVente as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'total_ht')
            ->withSum(['lignesVente as marge_euro' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '>=', $request->date_debut)))
                ->when($request->date_fin, fn($sq) => $sq->whereHas('vente', fn($v) => $v->whereDate('date_vente', '<=', $request->date_fin)))], 'prix_achat')
            ->orderBy($tri === 'quantite' ? 'quantite_vendue' : ($tri === 'ca' ? 'ca_ht' : ($tri === 'marge' ? 'marge_euro' : ($tri === 'marge_pct' ? 'marge_pourcent' : 'stock_actuel'))), 'desc')
            ->paginate(15)
            ->withQueryString();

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

        $totalProduits = $topProduits->total();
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

        $topClients = Client::query()
            ->with(['boutique', 'credits'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->withCount(['ventes as nb_ventes' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))])
            ->withSum(['ventes as ca_ht' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'total_ht')
            ->withSum(['ventes as marge_euro' => fn($q) => $q->when($request->date_debut, fn($sq) => $sq->whereDate('date_vente', '>=', $request->date_debut))
                ->when($request->date_fin, fn($sq) => $sq->whereDate('date_vente', '<=', $request->date_fin))], 'prix_achat')
            ->withSum(['credits as credit_encours' => fn($q) => $q->where('statut', '!=', 'solde')], 'montant_restant')
            ->when($tri === 'ca', fn($q) => $q->orderBy('ca_ht', 'desc'))
            ->when($tri === 'marge', fn($q) => $q->orderBy('marge_euro', 'desc'))
            ->when($tri === 'nb_ventes', fn($q) => $q->orderBy('nb_ventes', 'desc'))
            ->when($tri === 'credit', fn($q) => $q->orderBy('credit_encours', 'desc'))
            ->when($tri === 'anciennete', fn($q) => $q->orderBy('created_at', 'asc'))
            ->paginate(15)
            ->withQueryString();

        // Calculer marge_pourcent pour chaque client
        $topClients->getCollection()->transform(function ($client) {
            $ca = $client->ca_ht ?? 0;
            $cout = $client->marge_euro ?? 0; // Note: here marge_euro is actually cout_total from the sum
            $client->marge_euro = $ca - $cout;
            $client->marge_pourcent = $ca > 0 ? (($ca - $cout) / $ca) * 100 : 0;
            $client->credit_encours = $client->credit_encours ?? 0;
            $client->derniere_vente = $client->ventes()->latest('date_vente')->first()?->date_vente;
            return $client;
        });

        $clientsActifs = $topClients->total();
        $topCaClient = $topClients->first();
        $creditTotal = $topClients->sum('credit_encours');
        $panierMoyen = $clientsActifs > 0 ? $topClients->sum('ca_ht') / $clientsActifs : 0;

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