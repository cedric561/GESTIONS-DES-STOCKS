<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Boutique;

class ClientController extends Controller
{
    /**
     * Afficher la liste des clients.
     */
    public function index(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $clients = Client::query()
            ->with([
                'boutique',
                'credits' => function ($query) {
                    $query->where('statut', '!=', 'solde');
                }
            ])

            // Filtrage par boutique
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })

            // Recherche
            ->when($request->filled('recherche'), function ($query) use ($request) {

                $recherche = $request->recherche;

                $query->where(function ($q) use ($recherche) {

                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('telephone', 'like', "%{$recherche}%")
                        ->orWhere('email', 'like', "%{$recherche}%");

                });
            })

            // Filtrage par statut
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('statut', $request->statut);
            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }


    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('clients.create');
    }


    /**
     * Enregistrer un nouveau client.
     */
    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();

        // Associer automatiquement le client à la boutique active
        $data['boutique_id'] = $this->getBoutiqueId();

        if (!$data['boutique_id']) {
            return back()
                ->withInput()
                ->withErrors(['boutique_id' => 'Aucune boutique disponible.']);
        }

        Client::create($data);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client créé avec succès.');
    }


    /**
     * Afficher les détails d'un client.
     */
    public function show(Client $client)
    {
        $client->load([
            'boutique',
            'ventes',
            'credits.paiements'
        ]);

        return view('clients.show', compact('client'));
    }


    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }


    /**
     * Modifier un client.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client mis à jour avec succès.');
    }


    /**
     * Supprimer un client.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }


    /**
     * Recherche AJAX des clients.
     */
    public function search(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $clients = Client::query()
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->where('actif', true)
            ->when($request->filled('q'), function ($query) use ($request) {

                $recherche = $request->q;

                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('telephone', 'like', "%{$recherche}%")
                        ->orWhere('email', 'like', "%{$recherche}%");
                });

            })
            ->limit(10)
            ->get([
                'id',
                'nom',
                'prenom',
                'telephone',
                'email',
                'adresse',
                'plafond_credit'
            ]);

        return response()->json($clients);
    }


    /**
     * Récupérer la boutique active.
     */
    private function getBoutiqueId(): ?int
    {
        $id = session('boutique_id')
            ?: auth()->user()?->boutique_id;

        if (!$id) {
            $id = Boutique::where('statut', 'actif')->value('id');
        }

        return $id ? (int) $id : null;
    }
}