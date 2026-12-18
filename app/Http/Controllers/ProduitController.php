<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use App\Models\Produit;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProduitController extends Controller
{
    public function index(Request $request)
{
    // null = Toutes les boutiques
    $boutiqueId = session('boutique_id');

    $produits = Produit::query()
        ->with(['boutique', 'stocks.boutique'])

        // Filtrer uniquement si une boutique est sélectionnée
        ->when($boutiqueId, function ($query) use ($boutiqueId) {
            $query->where('boutique_id', $boutiqueId);
        })

        // Recherche
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%");
            });
        })

        // Filtre du statut
        ->when($request->filled('statut'), function ($query) use ($request) {
            $query->where('actif', $request->statut === 'actif');
        })

        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('produits.index', compact('produits'));
}

    /**
     * Show the form for creating a new product.
     */
  public function create()
{
    $boutiques = \App\Models\Boutique::where('statut', 'actif')
        ->orderBy('nom')
        ->get();

    return view('produits.create', compact('boutiques'));
}

    // /**
    //  * Store a newly created product.
    //  */
    // public function store(StoreProduitRequest $request)
    // {
    //     $data = $request->validated();

    //     // Handle image upload
    //     if ($request->hasFile('image')) {
    //         $data['image'] = $request->file('image')->store('produits', 'public');
    //     }

    //     Produit::create($data);

    //     return redirect()->route('produits.index')->with('success', 'Produit créé avec succès.');
    // }

    public function store(StoreProduitRequest $request)
{
    try {
        DB::transaction(function () use ($request) {

            $data = $request->validated();

            // Récupérer la quantité initiale
            $quantiteInitiale = $data['stock_disponible'] ?? 0;

            // Retirer la quantité des données du produit
            unset($data['stock_disponible']);

            // Gestion de l'image
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')
                    ->store('produits', 'public');
            }

            // Création du produit
            $produit = Produit::create($data);

            // Création automatique du stock physique
            if ($produit->gerez_stock && !$produit->est_service) {
                Stock::create([
                    'boutique_id' => $produit->boutique_id,
                    'produit_id' => $produit->id,
                    'quantite' => $quantiteInitiale,
                    'quantite_reservee' => 0,
                    'prix_moyen_achat' => $produit->prix_achat,
                ]);
            }
        });

        return redirect()
            ->route('produits.index')
            ->with('success', 'Produit créé avec succès.');

    } catch (\Throwable $e) {

        return back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la création du produit : ' . $e->getMessage());
    }
}

    /**
     * Display the specified product.
     */
    public function show(Produit $produit)
    {
        $produit->load(['stocks.boutique', 'lignesVente', 'lignesCommande']);
        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        $boutiqueId = $this->getBoutiqueId();
        return view('produits.edit', compact('produit', 'boutiqueId'));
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
           if ($produit->image && Storage::disk('public')->exists($produit->image)) {
            Storage::disk('public')->delete($produit->image);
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
        if ($produit->image && Storage::disk('public')->exists($produit->image)) {
            Storage::disk('public')->delete($produit->image);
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



   public function search(Request $request)
{
    $boutiqueId = $this->getBoutiqueId();

    $produits = Produit::query()

        ->where('actif', true)

        ->when($boutiqueId, function ($query) use ($boutiqueId) {
            $query->where('boutique_id', $boutiqueId);
        })

        ->when($request->filled('q'), function ($query) use ($request) {

            $search = $request->q;

            $query->where(function ($q) use ($search) {

                $q->where('nom', 'like', "%{$search}%")
                    ;

            });

        })

        ->limit(10)                      // retirer ->with('unite')
        ->get();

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
