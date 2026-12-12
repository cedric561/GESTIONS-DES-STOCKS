<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditClient;

class CreditClientController extends Controller
{
    /**
     * Display a listing of client credits.
     */
    public function index(Request $request)
    {
        $credits = CreditClient::query()
            ->with(['client', 'boutique', 'vente', 'paiements'])
            ->when($request->search, fn($q) => $q->whereHas('client', fn($q2) => $q2->where('nom', 'like', "%{$request->search}%")->orWhere('telephone', 'like', "%{$request->search}%")))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->en_retard, fn($q) => $q->where('date_echeance', '<', now())->where('statut', '!=', 'solde'))
            ->latest('date_echeance')
            ->paginate(15)
            ->withQueryString();

        return view('credits-clients.index', compact('credits'));
    }

    /**
     * Show the form for creating a new client credit.
     */
    public function create()
    {
        return view('credits-clients.create');
    }

    /**
     * Store a newly created client credit.
     */
    public function store(Request $request)
    {
        return redirect()->route('credits-clients.index')->with('success', 'Crédit client créé avec succès.');
    }

    /**
     * Display the specified client credit.
     */
    public function show(CreditClient $creditClient)
    {
        $creditClient->load(['client', 'boutique', 'vente', 'paiements']);
        return view('credits-clients.show', compact('creditClient'));
    }

    /**
     * Show the form for editing the specified client credit.
     */
    public function edit(CreditClient $creditClient)
    {
        return view('credits-clients.edit', compact('creditClient'));
    }

    /**
     * Update the specified client credit.
     */
    public function update(Request $request, CreditClient $creditClient)
    {
        return redirect()->route('credits-clients.show', $creditClient)->with('success', 'Crédit client mis à jour avec succès.');
    }

    /**
     * Remove the specified client credit.
     */
    public function destroy(CreditClient $creditClient)
    {
        $creditClient->delete();
        return redirect()->route('credits-clients.index')->with('success', 'Crédit client supprimé avec succès.');
    }

    /**
     * Record a payment for client credit.
     */
    public function payer(CreditClient $creditClient)
    {
        return view('credits-clients.payer', compact('creditClient'));
    }

    /**
     * Store payment.
     */
    public function storePaiement(Request $request, CreditClient $creditClient)
    {
        return redirect()->route('credits-clients.show', $creditClient)->with('success', 'Paiement enregistré avec succès.');
    }
}