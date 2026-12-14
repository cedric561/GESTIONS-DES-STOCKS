<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Stock;
use App\Models\Transfert;
use App\Models\Boutique;
use App\Models\Produit;

class StockController extends Controller
{
    /**
     * Display a listing of stocks.
     */
    public function index(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $stocks = Stock::query()
            ->with(['boutique', 'produit.unite', 'produit.categorie', 'produit.marque'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->whereHas('produit', fn($q2) => $q2->where('nom', 'like', "%{$request->search}%")->orWhere('reference', 'like', "%{$request->search}%")))
            ->when($request->alerte, fn($q) => $q->where('quantite', '<=', \DB::raw('seuil_alerte')))
            ->when($request->rupture, fn($q) => $q->where('quantite', '<=', 0))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new stock entry.
     */
    public function create()
    {
        return view('stock.create');
    }

    /**
     * Store a newly created stock entry.
     */
    public function store(Request $request)
    {
        return redirect()->route('stocks.index')->with('success', 'Stock créé avec succès.');
    }

    /**
     * Display the specified stock.
     */
    public function show(Stock $stock)
    {
        $stock->load(['boutique', 'produit.unite', 'produit.categorie', 'produit.marque', 'mouvements']);
        return view('stock.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified stock.
     */
    public function edit(Stock $stock)
    {
        return view('stock.edit', compact('stock'));
    }

    /**
     * Update the specified stock.
     */
    public function update(Request $request, Stock $stock)
    {
        return redirect()->route('stock.show', $stock)->with('success', 'Stock mis à jour avec succès.');
    }

    /**
     * Remove the specified stock.
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stock.index')->with('success', 'Stock supprimé avec succès.');
    }

    /**
     * Display low stock alerts.
     */
    public function alertes(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $stocks = Stock::query()
            ->with(['boutique', 'produit.unite', 'produit.categorie'])
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->select('stocks.*')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock.alertes', compact('stocks'));
    }

    /**
     * Display stock movements.
     */
    public function mouvements(Request $request)
    {
        // TODO: Implement stock movements view
        return view('stock.mouvements');
    }

    /**
     * Inventory count (inventaire).
     */
    public function inventaire(Request $request)
    {
        // TODO: Implement inventory count
        return view('stock.inventaire');
    }

    /**
     * Display stock transferts.
     */
    public function transferts(Request $request)
    {
        $transferts = Transfert::query()
            ->with(['boutiqueSource', 'boutiqueDestination', 'user', 'lignes.produit'])
            ->when($request->boutique_id, function ($q) use ($request) {
                $q->where('boutique_source_id', $request->boutique_id)
                  ->orWhere('boutique_destination_id', $request->boutique_id);
            })
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_transfert', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_transfert', '<=', $request->date_fin))
            ->latest('date_transfert')
            ->paginate(15)
            ->withQueryString();

        $boutiques = Boutique::where('statut', 'actif')->get();

        return view('stock.transferts', compact('transferts', 'boutiques'));
    }

    /**
     * Receive a stock transfert.
     */
    public function recevoirTransfert(Request $request, Transfert $transfert)
    {
        if ($transfert->statut !== 'en_attente' && $transfert->statut !== 'expedie') {
            return redirect()->route('stock.transferts')
                ->with('error', 'Ce transfert ne peut pas être reçu dans son état actuel.');
        }

        $validated = $request->validate([
            'lignes' => 'required|array',
            'lignes.*.id' => 'required|exists:transfert_lignes,id',
            'lignes.*.quantite_recue' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($transfert, $validated) {
            $allReceived = true;
            foreach ($validated['lignes'] as $ligneData) {
                $ligne = $transfert->lignes()->findOrFail($ligneData['id']);
                $ligne->quantite_recue = $ligneData['quantite_recue'];
                $ligne->save();

                if ($ligne->quantite_recue < $ligne->quantite) {
                    $allReceived = false;
                }

                // Update stock in destination boutique
                $stock = Stock::firstOrCreate(
                    [
                        'boutique_id' => $transfert->boutique_destination_id,
                        'produit_id' => $ligne->produit_id,
                    ],
                    ['quantite' => 0]
                );
                $stock->quantite += $ligne->quantite_recue;
                $stock->save();

                // Create mouvement stock
                $stock->mouvements()->create([
                    'type' => 'transfert',
                    'reference_type' => 'transfert',
                    'reference_id' => $transfert->id,
                    'quantite' => $ligne->quantite_recue,
                    'prix_unitaire' => null,
                    'motif' => "Réception transfert {$transfert->numero}",
                    'user_id' => auth()->id(),
                ]);
            }

            $transfert->statut = $allReceived ? 'recu' : 'partiellement_recu';
            $transfert->save();
        });

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert reçu avec succès.');
    }

    /**
     * Show the form for creating a new transfert.
     */
    public function createTransfert()
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        $produits = Produit::where('statut', 'actif')->with('unite')->get();

        return view('stock.transferts-create', compact('boutiques', 'produits'));
    }

    /**
     * Store a newly created transfert.
     */
    public function storeTransfert(Request $request)
    {
        $validated = $request->validate([
            'boutique_source_id' => 'required|exists:boutiques,id',
            'boutique_destination_id' => 'required|exists:boutiques,id|different:boutique_source_id',
            'date_transfert' => 'required|date',
            'notes' => 'nullable|string',
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|numeric|min:0.001',
            'lignes.*.notes' => 'nullable|string',
        ]);

        $transfert = Transfert::create([
            'boutique_source_id' => $validated['boutique_source_id'],
            'boutique_destination_id' => $validated['boutique_destination_id'],
            'user_id' => auth()->id(),
            'date_transfert' => $validated['date_transfert'],
            'notes' => $validated['notes'],
            'statut' => 'brouillon',
            'numero' => 'TRF-' . date('Ymd') . '-' . str_pad(Transfert::count() + 1, 4, '0', STR_PAD_LEFT),
        ]);

        foreach ($validated['lignes'] as $ligne) {
            $transfert->lignes()->create($ligne);
        }

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert créé avec succès.');
    }

    /**
     * Display the specified transfert.
     */
    public function showTransfert(Transfert $transfert)
    {
        $transfert->load(['boutiqueSource', 'boutiqueDestination', 'user', 'lignes.produit.unite']);

        return view('stock.transferts-show', compact('transfert'));
    }

    /**
     * Show the form for editing the specified transfert.
     */
    public function editTransfert(Transfert $transfert)
    {
        if ($transfert->statut !== 'brouillon') {
            return redirect()->route('stock.transferts')
                ->with('error', 'Seuls les transferts en brouillon peuvent être modifiés.');
        }

        $boutiques = Boutique::where('statut', 'actif')->get();
        $produits = Produit::where('statut', 'actif')->with('unite')->get();
        $transfert->load('lignes.produit');

        return view('stock.transferts-edit', compact('transfert', 'boutiques', 'produits'));
    }

    /**
     * Update the specified transfert.
     */
    public function updateTransfert(Request $request, Transfert $transfert)
    {
        if ($transfert->statut !== 'brouillon') {
            return redirect()->route('stock.transferts')
                ->with('error', 'Seuls les transferts en brouillon peuvent être modifiés.');
        }

        $validated = $request->validate([
            'boutique_source_id' => 'required|exists:boutiques,id',
            'boutique_destination_id' => 'required|exists:boutiques,id|different:boutique_source_id',
            'date_transfert' => 'required|date',
            'notes' => 'nullable|string',
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|numeric|min:0.001',
            'lignes.*.notes' => 'nullable|string',
        ]);

        $transfert->update([
            'boutique_source_id' => $validated['boutique_source_id'],
            'boutique_destination_id' => $validated['boutique_destination_id'],
            'date_transfert' => $validated['date_transfert'],
            'notes' => $validated['notes'],
        ]);

        $transfert->lignes()->delete();
        foreach ($validated['lignes'] as $ligne) {
            $transfert->lignes()->create($ligne);
        }

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert mis à jour avec succès.');
    }

    /**
     * Remove the specified transfert.
     */
    public function destroyTransfert(Transfert $transfert)
    {
        if ($transfert->statut !== 'brouillon') {
            return redirect()->route('stock.transferts')
                ->with('error', 'Seuls les transferts en brouillon peuvent être supprimés.');
        }

        $transfert->delete();

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert supprimé avec succès.');
    }

    /**
     * Expedite a transfert.
     */
    public function expedierTransfert(Transfert $transfert)
    {
        if ($transfert->statut !== 'brouillon') {
            return redirect()->route('stock.transferts')
                ->with('error', 'Seuls les transferts en brouillon peuvent être expédiés.');
        }

        // Check stock availability in source boutique
        foreach ($transfert->lignes as $ligne) {
            $stock = Stock::where('boutique_id', $transfert->boutique_source_id)
                ->where('produit_id', $ligne->produit_id)
                ->first();

            if (!$stock || $stock->quantite < $ligne->quantite) {
                return redirect()->route('stock.transferts')
                    ->with('error', "Stock insuffisant pour {$ligne->produit->nom} dans la boutique source.");
            }
        }

        DB::transaction(function () use ($transfert) {
            // Decrease stock in source boutique
            foreach ($transfert->lignes as $ligne) {
                $stock = Stock::where('boutique_id', $transfert->boutique_source_id)
                    ->where('produit_id', $ligne->produit_id)
                    ->first();

                $stock->quantite -= $ligne->quantite;
                $stock->save();

                // Create mouvement stock for source
                $stock->mouvements()->create([
                    'type' => 'transfert',
                    'reference_type' => 'transfert',
                    'reference_id' => $transfert->id,
                    'quantite' => -$ligne->quantite,
                    'prix_unitaire' => null,
                    'motif' => "Expédition transfert {$transfert->numero}",
                    'user_id' => auth()->id(),
                ]);
            }

            $transfert->statut = 'expedie';
            $transfert->save();
        });

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert expédié avec succès.');
    }

    /**
     * Cancel a transfert.
     */
    public function annulerTransfert(Transfert $transfert)
    {
        if (!in_array($transfert->statut, ['brouillon', 'en_attente'])) {
            return redirect()->route('stock.transferts')
                ->with('error', 'Ce transfert ne peut pas être annulé dans son état actuel.');
        }

        if ($transfert->statut === 'en_attente') {
            // If already expedited, restore stock in source boutique
            DB::transaction(function () use ($transfert) {
                foreach ($transfert->lignes as $ligne) {
                    $stock = Stock::where('boutique_id', $transfert->boutique_source_id)
                        ->where('produit_id', $ligne->produit_id)
                        ->first();

                    if ($stock) {
                        $stock->quantite += $ligne->quantite;
                        $stock->save();

                        $stock->mouvements()->create([
                            'type' => 'transfert',
                            'reference_type' => 'transfert',
                            'reference_id' => $transfert->id,
                            'quantite' => $ligne->quantite,
                            'prix_unitaire' => null,
                            'motif' => "Annulation transfert {$transfert->numero} (restauration stock)",
                            'user_id' => auth()->id(),
                        ]);
                    }
                }

                $transfert->statut = 'annule';
                $transfert->save();
            });
        } else {
            $transfert->statut = 'annule';
            $transfert->save();
        }

        return redirect()->route('stock.transferts')
            ->with('success', 'Transfert annulé avec succès.');
    }

    /**
     * Check product availability in a boutique (AJAX).
     */
    public function checkDisponibilite(Produit $produit, Boutique $boutique)
    {
        $stock = Stock::where('produit_id', $produit->id)
            ->where('boutique_id', $boutique->id)
            ->first();

        return response()->json([
            'disponible' => $stock && $stock->quantite > 0,
            'quantite' => $stock?->quantite ?? 0,
            'seuil_alerte' => $produit->seuil_alerte,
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