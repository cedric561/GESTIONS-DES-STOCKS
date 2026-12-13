<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUniteRequest;
use App\Http\Requests\UpdateUniteRequest;
use App\Models\Unite;

class UniteController extends Controller
{
    /**
     * Display a listing of units.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $unites = Unite::query()
            ->where('boutique_id', auth()->user()->boutique_id)
            ->withCount('produits')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('symbole', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('actif', $request->statut === 'actif'))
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
    public function store(StoreUniteRequest $request)
    {
        Unite::create($request->validated());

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
    public function update(UpdateUniteRequest $request, Unite $unite)
    {
        $unite->update($request->validated());

        return redirect()->route('unites.show', $unite)->with('success', 'Unité mise à jour avec succès.');
    }

    /**
     * Remove the specified unit.
     */
    public function destroy(Unite $unite)
    {
        if ($unite->produits()->exists()) {
            return redirect()->route('unites.index')
                ->with('error', 'Impossible de supprimer : cette unité est utilisée par des produits.');
        }

        $unite->delete();
        return redirect()->route('unites.index')->with('success', 'Unité supprimée avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActif(Unite $unite)
    {
        $unite->update(['actif' => !$unite->actif]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
}