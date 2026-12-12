<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;

class StockController extends Controller
{
    /**
     * Display a listing of stocks.
     */
    public function index(Request $request)
    {
        $stocks = Stock::query()
            ->with(['boutique', 'produit.unite', 'produit.categorie', 'produit.marque'])
            ->when($request->search, fn($q) => $q->whereHas('produit', fn($q2) => $q2->where('nom', 'like', "%{$request->search}%")->orWhere('reference', 'like', "%{$request->search}%")))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->alerte, fn($q) => $q->where('quantite', '<=', \DB::raw('seuil_alerte')))
            ->when($request->rupture, fn($q) => $q->where('quantite', '<=', 0))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stocks.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new stock entry.
     */
    public function create()
    {
        return view('stocks.create');
    }

    /**
     * Store a newly created stock entry.
     */
    public function store(Request $request)
    {
        return redirect()->route('stocks.index')->with('success', 'Stock créé avec succès.');
    }

    /**
     * Display the specified stock.
     */
    public function show(Stock $stock)
    {
        $stock->load(['boutique', 'produit.unite', 'produit.categorie', 'produit.marque', 'mouvements']);
        return view('stocks.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified stock.
     */
    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    /**
     * Update the specified stock.
     */
    public function update(Request $request, Stock $stock)
    {
        return redirect()->route('stocks.show', $stock)->with('success', 'Stock mis à jour avec succès.');
    }

    /**
     * Remove the specified stock.
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stocks.index')->with('success', 'Stock supprimé avec succès.');
    }

    /**
     * Display low stock alerts.
     */
    public function alertes(Request $request)
    {
        $stocks = Stock::query()
            ->with(['boutique', 'produit.unite', 'produit.categorie'])
            ->whereRaw('quantite <= seuil_alerte')
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stocks.alertes', compact('stocks'));
    }

    /**
     * Display stock movements.
     */
    public function mouvements(Request $request)
    {
        // TODO: Implement stock movements view
        return view('stocks.mouvements');
    }

    /**
     * Inventory count (inventaire).
     */
    public function inventaire(Request $request)
    {
        // TODO: Implement inventory count
        return view('stocks.inventaire');
    }
}