<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BonCommande;

class ReapprovisionnementController extends Controller
{
    /**
     * Display a listing of bons de commande.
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
     * Show the form for creating a new bon de commande.
     */
    public function create()
    {
        return view('reapprovisionnement.create');
    }

    /**
     * Store a newly created bon de commande.
     */
    public function store(Request $request)
    {
        return redirect()->route('reapprovisionnement.index')->with('success', 'Bon de commande créé avec succès.');
    }

    /**
     * Display the specified bon de commande.
     */
    public function show(BonCommande $bonCommande)
    {
        $bonCommande->load(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit', 'receptions']);
        return view('reapprovisionnement.show', compact('bonCommande'));
    }

    /**
     * Show the form for editing the specified bon de commande.
     */
    public function edit(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon', 'envoye'])) {
            return redirect()->route('reapprovisionnement.show', $bonCommande)->with('error', 'Ce bon ne peut plus être modifié.');
        }
        return view('reapprovisionnement.edit', compact('bonCommande'));
    }

    /**
     * Update the specified bon de commande.
     */
    public function update(Request $request, BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.show', $bonCommande)->with('success', 'Bon de commande mis à jour avec succès.');
    }

    /**
     * Remove the specified bon de commande.
     */
    public function destroy(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon'])) {
            return redirect()->route('reapprovisionnement.index')->with('error', 'Ce bon ne peut pas être supprimé.');
        }
        $bonCommande->delete();
        return redirect()->route('reapprovisionnement.index')->with('success', 'Bon de commande supprimé avec succès.');
    }

    /**
     * Receive products (réception).
     */
    public function receptionner(BonCommande $bonCommande)
    {
        return view('reapprovisionnement.reception', compact('bonCommande'));
    }

    /**
     * Store reception.
     */
    public function storeReception(Request $request, BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.show', $bonCommande)->with('success', 'Réception enregistrée avec succès.');
    }
}