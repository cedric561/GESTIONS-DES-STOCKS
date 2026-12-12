<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $produits = Produit::query()
            ->with(['categorie', 'marque', 'unite', 'stocks.boutique'])
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('reference', 'like', "%{$request->search}%")->orWhere('code_barre', 'like', "%{$request->search}%"))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->marque_id, fn($q) => $q->where('marque_id', $request->marque_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('produits.create');
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        return redirect()->route('produits.index')->with('success', 'Produit créé avec succès.');
    }

    /**
     * Display the specified product.
     */
    public function show(Produit $produit)
    {
        $produit->load(['categorie', 'marque', 'unite', 'stocks.boutique', 'lignesVente', 'lignesCommande']);
        return view('produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Produit $produit)
    {
        return redirect()->route('produits.show', $produit)->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }
}