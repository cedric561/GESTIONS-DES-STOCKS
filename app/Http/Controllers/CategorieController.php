<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Models\Categorie;

class CategorieController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $categories = Categorie::query()
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->withCount('produits')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('actif', $request->statut === 'actif'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategorieRequest $request)
    {
        Categorie::create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified category.
     */
    public function show(Categorie $categorie)
    {
        $categorie->load('produits');
        return view('categories.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Categorie $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategorieRequest $request, Categorie $categorie)
    {
        $categorie->update($request->validated());

        return redirect()->route('categories.show', $categorie)->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Categorie $categorie)
    {
        if ($categorie->produits()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Impossible de supprimer : cette catégorie contient des produits.');
        }

        $categorie->delete();
        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActif(Categorie $categorie)
    {
        $categorie->update(['actif' => !$categorie->actif]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Search categories for AJAX autocomplete.
     */
    public function search(\Illuminate\Http\Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $categories = Categorie::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->where('actif', true)
            ->when($request->q, fn($q) => $q->where('nom', 'like', "%{$request->q}%"))
            ->limit(10)
            ->get(['id', 'nom', 'code']);

        return response()->json($categories);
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