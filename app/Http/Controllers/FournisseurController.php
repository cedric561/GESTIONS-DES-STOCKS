<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFournisseurRequest;
use App\Http\Requests\UpdateFournisseurRequest;
use Illuminate\Http\Request;
use App\Models\Fournisseur;

class FournisseurController extends Controller
{
    /**
     * Display a listing of suppliers.
     */
    public function index(Request $request)
    {
        $fournisseurs = Fournisseur::query()
            ->with(['boutique', 'credits' => fn($q) => $q->where('statut', '!=', 'solde')])
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('telephone', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    /**
     * Store a newly created supplier.
     */
    public function store(StoreFournisseurRequest $request)
    {
        $data = $request->validated();
        Fournisseur::create($data);

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur créé avec succès.');
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create()
    {
        return view('fournisseurs.create');
    }

    /**
     * Display the specified supplier.
     */
    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load(['boutique', 'bonsCommande', 'credits' => fn($q) => $q->with('paiements')->latest()]);
        return view('fournisseurs.show', compact('fournisseur'));
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    /**
     * Update the specified supplier.
     */
    public function update(UpdateFournisseurRequest $request, Fournisseur $fournisseur)
    {
        $fournisseur->update($request->validated());

        return redirect()->route('fournisseurs.show', $fournisseur)->with('success', 'Fournisseur mis à jour avec succès.');
    }

    /**
     * Remove the specified supplier.
     */
    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé avec succès.');
    }
}