<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Depense;

class DepenseController extends Controller
{
    /**
     * Display a listing of expenses.
     */
    public function index(Request $request)
    {
        $depenses = Depense::query()
            ->with(['boutique', 'categorie', 'utilisateur', 'modePaiement'])
            ->when($request->search, fn($q) => $q->where('libelle', 'like', "%{$request->search}%"))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_depense', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_depense', '<=', $request->date_fin))
            ->latest('date_depense')
            ->paginate(15)
            ->withQueryString();

        return view('depenses.index', compact('depenses'));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create()
    {
        return view('depenses.create');
    }

    /**
     * Store a newly created expense.
     */
    public function store(Request $request)
    {
        return redirect()->route('depenses.index')->with('success', 'Dépense créée avec succès.');
    }

    /**
     * Display the specified expense.
     */
    public function show(Depense $depense)
    {
        $depense->load(['boutique', 'categorie', 'utilisateur', 'modePaiement']);
        return view('depenses.show', compact('depense'));
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Depense $depense)
    {
        return view('depenses.edit', compact('depense'));
    }

    /**
     * Update the specified expense.
     */
    public function update(Request $request, Depense $depense)
    {
        return redirect()->route('depenses.show', $depense)->with('success', 'Dépense mise à jour avec succès.');
    }

    /**
     * Remove the specified expense.
     */
    public function destroy(Depense $depense)
    {
        $depense->delete();
        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée avec succès.');
    }
}