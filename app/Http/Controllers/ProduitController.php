<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Marque;
use App\Models\Unite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProduitController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $produits = Produit::query()
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->with(['categorie', 'marque', 'unite', 'stocks.boutique'])
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%")->orWhere('code', 'like', "%{$request->search}%")->orWhere('code_barre', 'like', "%{$request->search}%"))
            ->when($request->categorie_id, fn($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->marque_id, fn($q) => $q->where('marque_id', $request->marque_id))
            ->when($request->statut, fn($q) => $q->where('actif', $request->statut === 'actif'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Categorie::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);
        $marques = Marque::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);

        return view('produits.index', compact('produits', 'categories', 'marques'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $boutiqueId = $this->getBoutiqueId();

        $categories = Categorie::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);
        $marques = Marque::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);
        $unites = Unite::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom', 'symbole']);

        return view('produits.create', compact('categories', 'marques', 'unites'));
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProduitRequest $request)
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        Produit::create($data);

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
        $boutiqueId = $this->getBoutiqueId();

        $categories = Categorie::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);
        $marques = Marque::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom']);
        $unites = Unite::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))->where('actif', true)->get(['id', 'nom', 'symbole']);

        return view('produits.edit', compact('produit', 'categories', 'marques', 'unites'));
    }

    /**
     * Update the specified product.
     */
    public function update(UpdateProduitRequest $request, Produit $produit)
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($produit->image && \Storage::disk('public')->exists($produit->image)) {
                \Storage::disk('public')->delete($produit->image);
            }
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.show', $produit)->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Produit $produit)
    {
        if ($produit->lignesVente()->exists() || $produit->lignesCommande()->exists() || $produit->mouvements()->exists()) {
            return redirect()->route('produits.index')
                ->with('error', 'Impossible de supprimer : ce produit a des transactions associées.');
        }

        // Delete image if exists
        if ($produit->image && \Storage::disk('public')->exists($produit->image)) {
            \Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActif(Produit $produit)
    {
        $produit->update(['actif' => !$produit->actif]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Show stock details for a product.
     */
    public function stock(Produit $produit)
    {
        $produit->load('stocks.boutique');
        return view('produits.stock', compact('produit'));
    }

    /**
     * Show movement history for a product.
     */
    public function mouvements(Produit $produit)
    {
        $mouvements = $produit->mouvements()
            ->with(['boutique', 'user'])
            ->latest()
            ->paginate(20);

        return view('produits.mouvements', compact('produit', 'mouvements'));
    }

    /**
     * Search products for AJAX autocomplete.
     */
    public function search(\Illuminate\Http\Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $produits = Produit::when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->where('actif', true)
            ->when($request->q, fn($q) => $q->where('nom', 'like', "%{$request->q}%")->orWhere('code', 'like', "%{$request->q}%")->orWhere('code_barre', 'like', "%{$request->q}%"))
            ->with(['categorie', 'marque', 'unite'])
            ->limit(10)
            ->get(['id', 'nom', 'code', 'code_barre', 'prix_vente', 'prix_vente_ttc', 'unite', 'tva_taux', 'categorie_id', 'marque_id']);

        return response()->json($produits);
    }

    /**
     * Show import form.
     */
    public function import()
    {
        return view('produits.import');
    }

    /**
     * Process import file.
     */
    public function processImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $boutiqueId = $this->getBoutiqueId();

        // For now, return a basic response - full implementation would use Excel::import
        // with a proper Import class
        return redirect()->route('produits.index')
            ->with('success', 'Import traité. (Fonctionnalité à compléter avec Maatwebsite/Excel)');
    }

    /**
     * Export products.
     */
    public function export(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        // For now, return a basic response - full implementation would use Excel::download
        // with a proper Export class
        return response()->json([
            'message' => 'Export disponible. (Fonctionnalité à compléter avec Maatwebsite/Excel)'
        ]);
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