<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditFournisseur;

class CreditFournisseurController extends Controller
{
    /**
     * Display a listing of supplier credits.
     */
    public function index(Request $request)
    {
        $credits = CreditFournisseur::query()
            ->with(['fournisseur', 'boutique', 'bonCommande', 'paiements'])
            ->when($request->search, fn($q) => $q->whereHas('fournisseur', fn($q2) => $q2->where('nom', 'like', "%{$request->search}%")))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->en_retard, fn($q) => $q->where('date_echeance', '<', now())->where('statut', '!=', 'solde'))
            ->latest('date_echeance')
            ->paginate(15)
            ->withQueryString();

        return view('credits-fournisseurs.index', compact('credits'));
    }

    /**
     * Show the form for creating a new supplier credit.
     */
    public function create()
    {
        return view('credits-fournisseurs.create');
    }

    /**
     * Store a newly created supplier credit.
     */
    public function store(Request $request)
    {
        return redirect()->route('credits-fournisseurs.index')->with('success', 'Crédit fournisseur créé avec succès.');
    }

    /**
     * Display the specified supplier credit.
     */
    public function show(CreditFournisseur $creditFournisseur)
    {
        $creditFournisseur->load(['fournisseur', 'boutique', 'bonCommande', 'paiements']);
        return view('credits-fournisseurs.show', compact('creditFournisseur'));
    }

    /**
     * Show the form for editing the specified supplier credit.
     */
    public function edit(CreditFournisseur $creditFournisseur)
    {
        return view('credits-fournisseurs.edit', compact('creditFournisseur'));
    }

    /**
     * Update the specified supplier credit.
     */
    public function update(Request $request, CreditFournisseur $creditFournisseur)
    {
        return redirect()->route('credits-fournisseurs.show', $creditFournisseur)->with('success', 'Crédit fournisseur mis à jour avec succès.');
    }

    /**
     * Remove the specified supplier credit.
     */
    public function destroy(CreditFournisseur $creditFournisseur)
    {
        $creditFournisseur->delete();
        return redirect()->route('credits-fournisseurs.index')->with('success', 'Crédit fournisseur supprimé avec succès.');
    }

    /**
     * Record a payment for supplier credit.
     */
    public function payer(CreditFournisseur $creditFournisseur)
    {
        return view('credits-fournisseurs.payer', compact('creditFournisseur'));
    }

    /**
     * Store payment.
     */
    public function storePaiement(Request $request, CreditFournisseur $creditFournisseur)
    {
        return redirect()->route('credits-fournisseurs.show', $creditFournisseur)->with('success', 'Paiement enregistré avec succès.');
    }
}