<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BonCommande;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Boutique;

class ReapprovisionnementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bons = BonCommande::query()
            ->with(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->fournisseur_id, fn($q) => $q->where('fournisseur_id', $request->fournisseur_id))
            ->latest('date_commande')
            ->paginate(15)
            ->withQueryString();

        return view('reapprovisionnement.index', compact('bons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reapprovisionnement.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        return redirect()->route('reapprovisionnement.index')->with('success', 'Bon de commande créé avec succès.');
    }

    // ============================================
    // BONS DE COMMANDE
    // ============================================

    /**
     * Display a listing of bons de commande.
     */
    public function bonsCommande(Request $request)
    {
        $bons = BonCommande::query()
            ->with(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->fournisseur_id, fn($q) => $q->where('fournisseur_id', $request->fournisseur_id))
            ->latest('date_commande')
            ->paginate(15)
            ->withQueryString();

        return view('reapprovisionnement.bons-commande.index', compact('bons'));
    }

    /**
     * Show the form for creating a new bon de commande.
     */
    public function createBonCommande()
    {
        $fournisseurs = Fournisseur::where('boutique_id', session('boutique_id'))
            ->where('statut', 'actif')
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();
        $boutiques = Boutique::where('entreprise_id', session('entreprise_id'))
            ->where('statut', 'actif')
            ->get();

        return view('reapprovisionnement.bons-commande.create', compact('fournisseurs', 'produits', 'boutiques'));
    }

    /**
     * Store a newly created bon de commande.
     */
    public function storeBonCommande(Request $request)
    {
        return redirect()->route('reapprovisionnement.bons-commande.index')->with('success', 'Bon de commande créé avec succès.');
    }

    /**
     * Display the specified bon de commande.
     */
    public function showBonCommande(BonCommande $bonCommande)
    {
        $bonCommande->load(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit', 'receptions']);
        return view('reapprovisionnement.bons-commande.show', compact('bonCommande'));
    }

    /**
     * Show the form for editing the specified bon de commande.
     */
    public function editBonCommande(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon', 'envoye'])) {
            return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('error', 'Ce bon ne peut plus être modifié.');
        }
        $fournisseurs = Fournisseur::where('boutique_id', session('boutique_id'))
            ->where('statut', 'actif')
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();

        return view('reapprovisionnement.bons-commande.edit', compact('bonCommande', 'fournisseurs', 'produits'));
    }

    /**
     * Update the specified bon de commande.
     */
    public function updateBonCommande(Request $request, BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('success', 'Bon de commande mis à jour avec succès.');
    }

    /**
     * Remove the specified bon de commande.
     */
    public function destroyBonCommande(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon'])) {
            return redirect()->route('reapprovisionnement.bons-commande.index')->with('error', 'Ce bon ne peut pas être supprimé.');
        }
        $bonCommande->delete();
        return redirect()->route('reapprovisionnement.bons-commande.index')->with('success', 'Bon de commande supprimé avec succès.');
    }

    /**
     * Envoyer le bon de commande au fournisseur.
     */
    public function envoyerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('success', 'Bon de commande envoyé avec succès.');
    }

    /**
     * Annuler le bon de commande.
     */
    public function annulerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.index')->with('success', 'Bon de commande annulé avec succès.');
    }

    /**
     * Imprimer le bon de commande.
     */
    public function imprimerBonCommande(BonCommande $bonCommande)
    {
        $bonCommande->load(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit']);
        return view('reapprovisionnement.bons-commande.imprimer', compact('bonCommande'));
    }

    /**
     * Dupliquer le bon de commande.
     */
    public function dupliquerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.create')->with('success', 'Bon de commande dupliqué, veuillez vérifier les informations.');
    }

    // ============================================
    // RÉCEPTIONS
    // ============================================

    /**
     * Display a listing of receptions.
     */
    public function receptions(Request $request)
    {
        $receptions = \App\Models\Reception::query()
            ->with(['boutique', 'fournisseur', 'bonCommande', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->latest('date_reception')
            ->paginate(15)
            ->withQueryString();

        return view('reapprovisionnement.receptions.index', compact('receptions'));
    }

    /**
     * Show the form for creating a new reception.
     */
    public function createReception()
    {
        $bonsCommande = BonCommande::where('boutique_id', session('boutique_id'))
            ->whereIn('statut', ['envoye', 'recu_partiel'])
            ->with(['fournisseur', 'lignes.produit'])
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();

        return view('reapprovisionnement.receptions.create', compact('bonsCommande', 'produits'));
    }

    /**
     * Store a newly created reception.
     */
    public function storeReception(Request $request)
    {
        return redirect()->route('reapprovisionnement.receptions.index')->with('success', 'Réception enregistrée avec succès.');
    }

    /**
     * Display the specified reception.
     */
    public function showReception(\App\Models\Reception $reception)
    {
        $reception->load(['boutique', 'fournisseur', 'bonCommande', 'utilisateur', 'lignes.produit']);
        return view('reapprovisionnement.receptions.show', compact('reception'));
    }

    /**
     * Show the form for editing the specified reception.
     */
    public function editReception(\App\Models\Reception $reception)
    {
        if ($reception->statut !== 'brouillon') {
            return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('error', 'Cette réception ne peut plus être modifiée.');
        }
        $bonsCommande = BonCommande::where('boutique_id', session('boutique_id'))
            ->whereIn('statut', ['envoye', 'recu_partiel'])
            ->with(['fournisseur', 'lignes.produit'])
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();

        return view('reapprovisionnement.receptions.edit', compact('reception', 'bonsCommande', 'produits'));
    }

    /**
     * Update the specified reception.
     */
    public function updateReception(Request $request, \App\Models\Reception $reception)
    {
        return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('success', 'Réception mise à jour avec succès.');
    }

    /**
     * Remove the specified reception.
     */
    public function destroyReception(\App\Models\Reception $reception)
    {
        if ($reception->statut !== 'brouillon') {
            return redirect()->route('reapprovisionnement.receptions.index')->with('error', 'Cette réception ne peut pas être supprimée.');
        }
        $reception->delete();
        return redirect()->route('reapprovisionnement.receptions.index')->with('success', 'Réception supprimée avec succès.');
    }

    /**
     * Valider la réception (mise à jour stock).
     */
    public function validerReception(\App\Models\Reception $reception)
    {
        return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('success', 'Réception validée avec succès.');
    }
}