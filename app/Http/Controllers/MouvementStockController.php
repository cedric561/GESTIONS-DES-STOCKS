<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MouvementStock;
use App\Models\Stock;
use App\Models\Boutique;

class MouvementStockController extends Controller
{
    /**
     * Display a listing of stock movements.
     */
    public function index(Request $request)
    {
        $mouvements = MouvementStock::query()
            ->with(['stock.boutique', 'stock.produit', 'utilisateur', 'reference'])
            ->when($request->search, fn($q) => $q->whereHas('stock.produit', fn($q2) => $q2->where('nom', 'like', "%{$request->search}%")))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->boutique_id, fn($q) => $q->whereHas('stock', fn($q2) => $q2->where('boutique_id', $request->boutique_id)))
            ->when($request->date_debut, fn($q) => $q->whereDate('created_at', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('created_at', '<=', $request->date_fin))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock.mouvements', compact('mouvements'));
    }

    /**
     * Show the form for creating a new stock movement.
     */
    public function create()
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        $stocks = Stock::with('produit', 'boutique')
            ->whereHas('boutique', fn($q) => $q->where('statut', 'actif'))
            ->get();

        return view('stock.mouvements-create', compact('boutiques', 'stocks'));
    }

    /**
     * Display the specified stock movement.
     */
    public function show(MouvementStock $mouvementStock)
    {
        $mouvementStock->load(['stock.boutique', 'stock.produit', 'utilisateur', 'reference']);
        return view('stock.mouvements', compact('mouvementStock'));
    }
}