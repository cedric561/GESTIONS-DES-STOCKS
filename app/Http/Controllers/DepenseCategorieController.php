<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DepenseCategorie;

class DepenseCategorieController extends Controller
{
    /**
     * Display a listing of expense categories.
     */
    public function index(Request $request)
    {
        $categories = DepenseCategorie::query()
            ->withCount('depenses')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('depenses-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new expense category.
     */
    public function create()
    {
        return view('depenses-categories.create');
    }

    /**
     * Store a newly created expense category.
     */
    public function store(Request $request)
    {
        return redirect()->route('depenses-categories.index')->with('success', 'Catégorie de dépense créée avec succès.');
    }

    /**
     * Display the specified expense category.
     */
    public function show(DepenseCategorie $depenseCategorie)
    {
        $depenseCategorie->load('depenses');
        return view('depenses-categories.show', compact('depenseCategorie'));
    }

    /**
     * Show the form for editing the specified expense category.
     */
    public function edit(DepenseCategorie $depenseCategorie)
    {
        return view('depenses-categories.edit', compact('depenseCategorie'));
    }

    /**
     * Update the specified expense category.
     */
    public function update(Request $request, DepenseCategorie $depenseCategorie)
    {
        return redirect()->route('depenses-categories.show', $depenseCategorie)->with('success', 'Catégorie de dépense mise à jour avec succès.');
    }

    /**
     * Remove the specified expense category.
     */
    public function destroy(DepenseCategorie $depenseCategorie)
    {
        $depenseCategorie->delete();
        return redirect()->route('depenses-categories.index')->with('success', 'Catégorie de dépense supprimée avec succès.');
    }
}