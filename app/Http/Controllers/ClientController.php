<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of clients.
     */
    public function index(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $clients = Client::query()
            ->with(['boutique', 'credits' => fn($q) => $q->where('statut', '!=', 'solde')])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('telephone', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    /**
     * Store a newly created client.
     */
    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();
        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client créé avec succès.');
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Display the specified client.
     */
    public function show(Client $client)
    {
        $client->load(['boutique', 'ventes', 'credits' => fn($q) => $q->with('paiements')->latest()]);
        return view('clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified client.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return redirect()->route('clients.show', $client)->with('success', 'Client mis à jour avec succès.');
    }

    /**
     * Remove the specified client.
     */
    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès.');
    }

    /**
     * Search clients for AJAX autocomplete.
     */
    public function search(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $clients = Client::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->where('actif', true)
            ->when($request->q, fn($q) => $q->where('nom', 'like', "%{$request->q}%")
                ->orWhere('telephone', 'like', "%{$request->q}%")
                ->orWhere('email', 'like', "%{$request->q}%"))
            ->limit(10)
            ->get(['id', 'nom', 'telephone', 'email', 'adresse', 'plafond_credit']);

        return response()->json($clients);
    }

    private function getBoutiqueId(): ?int
    {
        $id = session('boutique_id') ?: auth()->user()?->boutique_id;

        if (!$id) {
            $fallbackBoutique = \App\Models\Boutique::where('statut', 'actif')->first();
            $id = $fallbackBoutique?->id;
        }

        return $id ? (int) $id : null;
    }
}