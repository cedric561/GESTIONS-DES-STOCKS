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
    $clients = \App\Models\Client::where('statut', 'actif')->orderBy('nom')->get();
    $boutiques = \App\Models\Boutique::where('statut', 'actif')->get();

    return view('credits-clients.create', compact('clients', 'boutiques'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'boutique_id' => 'required|exists:boutiques,id',
            'montant' => 'required|numeric|min:0',
            'date_echeance' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        CreditClient::create([
            'client_id' => $validated['client_id'],
            'boutique_id' => $validated['boutique_id'],
            'montant_initial' => $validated['montant'],
            'montant_restant' => $validated['montant'],
            'date_echeance' => $validated['date_echeance'],
            'statut' => 'en_cours',
            'notes' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('credits-client.index')
            ->with('success', 'Crédit client créé avec succès.');
    }

    public function edit(CreditClient $creditClient)
    {
        $clients = \App\Models\Client::where('actif', true)->get();
        $boutiques = \App\Models\Boutique::where('statut', 'actif')->get();
        return view('credits-clients.edit', compact('creditClient', 'clients', 'boutiques'));
    }

    /**
     * Update the specified client credit.
     */
    public function update(Request $request, CreditClient $creditClient)
    {
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Crédit client mis à jour avec succès.');
    }

    /**
     * Remove the specified client credit.
     */
    public function destroy(CreditClient $creditClient)
    {
        $creditClient->delete();
        return redirect()->route('credits-client.index')->with('success', 'Crédit client supprimé avec succès.');
    }

    /**
     * Display credits due (echances).
     */
    public function echances(Request $request)
    {
        $credits = CreditClient::query()
            ->with(['client', 'boutique', 'vente', 'paiements'])
            ->where('statut', '!=', 'solde')
            ->where('date_echeance', '<=', now()->addDays(7))
            ->latest('date_echeance')
            ->paginate(15)
            ->withQueryString();

        return view('credits-clients.echances', compact('credits'));
    }

    /**
     * Display overdue credits for reminders (relances).
     */
    public function relances(Request $request)
    {
        $credits = CreditClient::query()
            ->with(['client', 'boutique', 'vente', 'paiements'])
            ->where('statut', '!=', 'solde')
            ->where('date_echeance', '<', now())
            ->latest('date_echeance')
            ->paginate(15)
            ->withQueryString();

        return view('credits-clients.relances', compact('credits'));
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
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Lettrer (mark as settled) a client credit.
     */
    public function lettrer(CreditClient $creditClient)
    {
        $creditClient->update(['statut' => 'solde', 'reste_a_payer' => 0]);
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Crédit lettré avec succès.');
    }

    /**
     * Add payment to client credit.
     */
    public function addPaiement(Request $request, CreditClient $creditClient)
    {
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Paiement ajouté avec succès.');
    }

    /**
     * Remove payment from client credit.
     */
    public function removePaiement(CreditClient $creditClient, $paiementId)
    {
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Paiement supprimé avec succès.');
    }
}