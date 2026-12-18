<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Boutique;
use App\Models\Produit;
use App\Http\Requests\StoreStockRequest;
use App\Http\Requests\UpdateStockRequest;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        // Boutique sélectionnée dans le sélecteur global.
        // null signifie "Toutes les boutiques".
        $boutiqueId = session('boutique_id');

        $stocks = Stock::query()
            ->with(['boutique', 'produit'])
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('produit', function ($sub) use ($request) {
                    $sub->where('nom', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Boutiques qui n'ont encore aucun stock enregistré.
        $boutiquesSansStock = Boutique::query()
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('id', $boutiqueId);
            })
            ->whereNotIn('id', Stock::query()->select('boutique_id'))
            ->when($request->filled('search'), function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->orderBy('nom')
            ->get();

        return view('stocks.index', compact(
            'stocks',
            'boutiquesSansStock'
        ));
    }

    public function create()
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        $produits = Produit::where('actif', true)->get();

        return view('stocks.create', compact('boutiques', 'produits'));
    }

    public function store(StoreStockRequest $request)
    {
        Stock::create($request->validated());

        return redirect()
            ->route('stocks.index')
            ->with('success', 'Stock ajouté avec succès.');
    }

    public function show(Stock $stock)
    {
        $stock->load(['boutique', 'produit']);

        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        $produits = Produit::where('actif', true)->get();

        return view('stocks.edit', compact(
            'stock',
            'boutiques',
            'produits'
        ));
    }

    public function update(UpdateStockRequest $request, Stock $stock)
    {
        $stock->update($request->validated());

        return redirect()
            ->route('stocks.index')
            ->with('success', 'Stock mis à jour avec succès.');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()
            ->route('stocks.index')
            ->with('success', 'Stock supprimé avec succès.');
    }

    private function getBoutiqueId(): ?int
    {
        $id = session('boutique_id') ?: auth()->user()?->boutique_id;

        if (!$id) {
            $fallback = Boutique::where('statut', 'actif')->first();
            $id = $fallback?->id;
        }

        return $id ? (int) $id : null;
    }
}