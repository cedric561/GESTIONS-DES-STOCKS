<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Boutique;

class BoutiqueController extends Controller
{
    /**
     * Afficher les boutiques.
     */
    public function index(Request $request)
    {
        $boutiques = Boutique::query()


            ->when($request->filled('search'), function ($query) use ($request) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('adresse', 'like', "%{$search}%")
                      ->orWhere('ville', 'like', "%{$search}%");

                });

            })

            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('statut', $request->statut);
            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('boutiques.index', compact('boutiques'));
    }


    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('boutiques.create');
    }


    /**
     * Enregistrer une boutique.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'nom' => [
                'required',
                'string',
                'max:255'
            ],

            'adresse' => [
                'nullable',
                'string'
            ],

            'ville' => [
                'nullable',
                'string',
                'max:100'
            ],

            'statut' => [
                'required',
                Rule::in(['actif', 'inactif'])
            ],

            'est_principale' => [
                'required',
                'boolean'
            ],

        ]);

  
        if ($validated['est_principale']) {

           Boutique::query()
                ->update(['est_principale' => false]);

        }

        Boutique::create([
            'nom' => $validated['nom'],
            'adresse' => $validated['adresse'] ?? null,
            'ville' => $validated['ville'] ?? null,
            'statut' => $validated['statut'],
            'est_principale' => $validated['est_principale'],
        ]);

        return redirect()
            ->route('boutiques.index')
            ->with('success', 'Boutique créée avec succès.');
    }


    /**
     * Afficher une boutique.
     */
    public function show(Boutique $boutique)
    {
        $boutique->load([
           
            'utilisateurs',
            'stocks.produit',
            'caisses'
        ]);

        return view('boutiques.show', compact('boutique'));
    }


    /**
     * Formulaire de modification.
     */
    public function edit(Boutique $boutique)
    {
        return view('boutiques.edit', compact('boutique'));
    }


    /**
     * Mettre à jour une boutique.
     */
    public function update(Request $request, Boutique $boutique)
    {
        // À compléter avec les règles de validation de la modification.

        return redirect()
            ->route('boutiques.show', $boutique)
            ->with('success', 'Boutique mise à jour avec succès.');
    }


    /**
     * Supprimer une boutique.
     */
    public function destroy(Boutique $boutique)
    {
        $boutique->delete();

        return redirect()
            ->route('boutiques.index')
            ->with('success', 'Boutique supprimée avec succès.');
    }


    /**
     * Activer une boutique.
     */
    public function activate(Boutique $boutique)
    {
        $boutique->update(['statut' => 'actif']);

        return redirect()
            ->route('boutiques.show', $boutique)
            ->with('success', 'Boutique activée avec succès.');
    }


    /**
     * Désactiver une boutique.
     */
    public function deactivate(Boutique $boutique)
    {
        $boutique->update(['statut' => 'inactif']);

        return redirect()
            ->route('boutiques.show', $boutique)
            ->with('success', 'Boutique désactivée avec succès.');
    }


    /**
     * Sélectionner une boutique.
     */
    public function select(Request $request, Boutique $boutique)
    {
        session(['boutique_id' => $boutique->id]);

        return back()->with(
            'success',
            "Boutique « {$boutique->nom} » sélectionnée."
        );
    }
}