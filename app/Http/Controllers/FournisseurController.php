<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFournisseurRequest;
use App\Http\Requests\UpdateFournisseurRequest;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    /**
     * Afficher tous les fournisseurs.
     */
    public function index(Request $request)
    {
        $fournisseurs = Fournisseur::query()
            ->withCount('bonsCommande')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('nom', 'like', "%{$search}%")
                        ->orWhere('contact_nom', 'like', "%{$search}%")
                        ->orWhere('telephone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('statut'), function ($q) use ($request) {
                $q->where('statut', $request->statut);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('fournisseurs.create');
    }

    /**
     * Enregistrer un fournisseur.
     */
    public function store(StoreFournisseurRequest $request)
    {
        Fournisseur::create($request->validated());

        return redirect()
            ->route('fournisseurs.index')
            ->with('success', 'Fournisseur enregistré avec succès.');
    }

    /**
     * Afficher un fournisseur.
     */
    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load([
            'bonsCommande',
            'credits' => fn ($q) => $q->with('paiements')->latest(),
        ]);

        return view('fournisseurs.show', compact('fournisseur'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    /**
     * Modifier un fournisseur.
     */
    public function update(
        UpdateFournisseurRequest $request,
        Fournisseur $fournisseur
    ) {
        $fournisseur->update($request->validated());

        return redirect()
            ->route('fournisseurs.show', $fournisseur)
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    /**
     * Supprimer un fournisseur.
     */
    public function destroy(Fournisseur $fournisseur)
    {
        if ($fournisseur->bonsCommande()->exists()) {
            return redirect()
                ->route('fournisseurs.index')
                ->with('error', 'Impossible de supprimer ce fournisseur : il possède déjà des bons de commande.');
        }

        $fournisseur->delete();

        return redirect()
            ->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    /**
     * Recherche AJAX des fournisseurs.
     */
    public function search(Request $request)
    {
        $fournisseurs = Fournisseur::query()
            ->where('statut', 'actif')
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = $request->q;

                $q->where(function ($sub) use ($search) {
                    $sub->where('nom', 'like', "%{$search}%")
                        ->orWhere('telephone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nom')
            ->limit(10)
            ->get([
                'id',
                'nom',
                'telephone',
                'email',
                'adresse',
                'encours_max'
            ]);

        return response()->json($fournisseurs);
    }
}