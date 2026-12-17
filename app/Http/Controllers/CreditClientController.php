<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditClient;
use App\Models\PaiementCreditClient;
use Illuminate\Support\Facades\DB;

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
        $clients = \App\Models\Client::all();        
        $boutiques = \App\Models\Boutique::where('statut', 'actif')->get();
        return view('credits-clients.edit', compact('creditClient', 'clients', 'boutiques'));
    }

    /**
 * Affiche le détail d’un crédit client.
 */
public function show(CreditClient $creditClient)
{
    // Charge les relations nécessaires
    $creditClient->load(['client', 'boutique', 'vente', 'paiements']);

    return view('credits-clients.show', compact('creditClient'));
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


    /**
     * Lettrer (mark as settled) a client credit.
     */
    public function lettrer(CreditClient $creditClient)
    {
        $creditClient->update(['statut' => 'solde', 'reste_a_payer' => 0]);
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Crédit lettré avec succès.');
    }

    /**
 * Enregistre un paiement sur un crédit client.
 */
public function addPaiement(Request $request, CreditClient $creditClient)
{
    $validated = $request->validate([
        'montant'        => ['required', 'numeric', 'min:1'],
        'date_paiement'  => ['required', 'date'],
        'mode_paiement'  => ['nullable', 'string', 'max:100'],
        'notes'          => ['nullable', 'string', 'max:500'],
    ]);

    // Sécurité : interdire de payer plus que le reste
    if ($validated['montant'] > $creditClient->montant_restant) {
        return back()->withErrors([
            'montant' => 'Le montant saisi dépasse le reste à payer (' . number_format($creditClient->montant_restant, 0, ',', ' ') . ' FCFA).'
        ])->withInput();
    }

    DB::transaction(function () use ($creditClient, $validated) {
        // 1. Créer le paiement
        PaiementCreditClient::create([
            'credit_client_id' => $creditClient->id,
            'montant'          => $validated['montant'],
            'date_paiement'    => $validated['date_paiement'],
            'mode_paiement'    => $validated['mode_paiement'] ?? null,
            'notes'            => $validated['notes'] ?? null,
        ]);

        // 2. Mettre à jour le crédit
        $nouveauReste = $creditClient->montant_restant - $validated['montant'];

        $creditClient->update([
            'montant_restant' => max(0, $nouveauReste),
            'statut'          => $nouveauReste <= 0 ? 'solde' : 'partiel',
        ]);
    });

    return back()->with('success', 'Paiement enregistré avec succès.');
}

    /**
     * Remove payment from client credit.
     */
    public function removePaiement(CreditClient $creditClient, $paiementId)
    {
        return redirect()->route('credits-client.show', $creditClient)->with('success', 'Paiement supprimé avec succès.');
    }





public function storePaiement(Request $request, CreditClient $creditClient)
{
    $validated = $request->validate([
        'montant'        => ['required', 'numeric', 'min:1'],
        'date_paiement'  => ['required', 'date'],
        'mode_paiement'  => ['nullable', 'string', 'max:100'],
        'notes'          => ['nullable', 'string', 'max:500'],
    ]);

    // Sécurité : on ne peut pas payer plus que le reste
    if ($validated['montant'] > $creditClient->montant_restant) {
        return back()->withErrors([
            'montant' => 'Le montant saisi dépasse le reste à payer ('.number_format($creditClient->montant_restant, 0, ',', ' ').' FCFA).'
        ])->withInput();
    }

    DB::transaction(function () use ($creditClient, $validated) {
        // 1. Créer le paiement
        PaiementCreditClient::create([
            'credit_client_id' => $creditClient->id,
            'montant'          => $validated['montant'],
            'date_paiement'    => $validated['date_paiement'],
            'mode_paiement'    => $validated['mode_paiement'] ?? null,
            'notes'            => $validated['notes'] ?? null,
        ]);

        // 2. Mettre à jour le crédit
        $nouveauReste = $creditClient->montant_restant - $validated['montant'];

        $creditClient->update([
            'montant_restant' => max(0, $nouveauReste),
            'statut'          => $nouveauReste <= 0 ? 'solde' : 'partiel',
        ]);
    });

    return back()->with('success', 'Paiement enregistré avec succès.');
}
}
