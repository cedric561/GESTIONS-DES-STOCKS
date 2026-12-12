<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unite;

class UniteController extends Controller
{
    /**
     * Display a listing of units.
     */
    public function index(Request $request)
    {
        $unites = Unite::query()
            ->withCount('produits')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('symbole', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('unites.index', compact('unites'));
    }

    /**
     * Show the form for creating a new unit.
     */
    public function create()
    {
        return view('unites.create');
    }

    /**
     * Store a newly created unit.
     */
    public function store(Request $request)
    {
        return redirect()->route('unites.index')->with('success', 'Unité créée avec succès.');
    }

    /**
     * Display the specified unit.
     */
    public function show(Unite $unite)
    {
        $unite->load('produits');
        return view('unites.show', compact('unite'));
    }

    /**
     * Show the form for editing the specified unit.
     */
    public function edit(Unite $unite)
    {
        return view('unites.edit', compact('unite'));
    }

    /**
     * Update the specified unit.
     */
    public function update(Request $request, Unite $unite)
    {
        return redirect()->route('unites.show', $unite)->with('success', 'Unité mise à jour avec succès.');
    }

    /**
     * Remove the specified unit.
     */
    public function destroy(Unite $unite)
    {
        $unite->delete();
        return redirect()->route('unites.index')->with('success', 'Unité supprimée avec succès.');
    }
}