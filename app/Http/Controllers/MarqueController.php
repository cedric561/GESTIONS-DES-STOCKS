<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMarqueRequest;
use App\Http\Requests\UpdateMarqueRequest;
use App\Models\Marque;

class MarqueController extends Controller
{
    /**
     * Display a listing of brands.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $marques = Marque::query()
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->withCount('produits')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('actif', $request->statut === 'actif'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('marques.index', compact('marques'));
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create()
    {
        return view('marques.create');
    }

    /**
     * Store a newly created brand.
     */
    public function store(StoreMarqueRequest $request)
    {
        Marque::create($request->validated());

        return redirect()->route('marques.index')->with('success', 'Marque créée avec succès.');
    }

    /**
     * Display the specified brand.
     */
    public function show(Marque $marque)
    {
        $marque->load('produits');
        return view('marques.show', compact('marque'));
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit(Marque $marque)
    {
        return view('marques.edit', compact('marque'));
    }

    /**
     * Update the specified brand.
     */
    public function update(UpdateMarqueRequest $request, Marque $marque)
    {
        $marque->update($request->validated());

        return redirect()->route('marques.show', $marque)->with('success', 'Marque mise à jour avec succès.');
    }

    /**
     * Remove the specified brand.
     */
    public function destroy(Marque $marque)
    {
        if ($marque->produits()->exists()) {
            return redirect()->route('marques.index')
                ->with('error', 'Impossible de supprimer : cette marque contient des produits.');
        }

        $marque->delete();
        return redirect()->route('marques.index')->with('success', 'Marque supprimée avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActif(Marque $marque)
    {
        $marque->update(['actif' => !$marque->actif]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    private function getBoutiqueId(): ?int
    {
        $id = session('boutique_id') ?: auth()->user()?->boutique_id;

        if (!$id) {
            $fallbackBoutique = \App\Models\Boutique::where('statut', 'actif')->first();
            $id = $fallbackBoutique?->id;
        }

        return $id ? (int) $id : null;
    }
}