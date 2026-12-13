<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreModePaiementRequest;
use App\Http\Requests\UpdateModePaiementRequest;
use App\Models\ModePaiement;

class ModePaiementController extends Controller
{
    /**
     * Display a listing of payment modes.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $modes = ModePaiement::query()
            ->where('boutique_id', auth()->user()->boutique_id)
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->statut, fn($q) => $q->where('actif', $request->statut === 'actif'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modes-paiement.index', compact('modes'))->with('modesPaiement', $modes);
    }

    /**
     * Show the form for creating a new payment mode.
     */
    public function create()
    {
        return view('modes-paiement.create');
    }

    /**
     * Store a newly created payment mode.
     */
    public function store(StoreModePaiementRequest $request)
    {
        ModePaiement::create($request->validated());

        return redirect()->route('modes-paiement.index')->with('success', 'Mode de paiement créé avec succès.');
    }

    /**
     * Display the specified payment mode.
     */
    public function show(ModePaiement $modePaiement)
    {
        return view('modes-paiement.show', compact('modePaiement'));
    }

    /**
     * Show the form for editing the specified payment mode.
     */
    public function edit(ModePaiement $modePaiement)
    {
        return view('modes-paiement.edit', compact('modePaiement'));
    }

    /**
     * Update the specified payment mode.
     */
    public function update(UpdateModePaiementRequest $request, ModePaiement $modePaiement)
    {
        $modePaiement->update($request->validated());

        return redirect()->route('modes-paiement.show', $modePaiement)->with('success', 'Mode de paiement mis à jour avec succès.');
    }

    /**
     * Remove the specified payment mode.
     */
    public function destroy(ModePaiement $modePaiement)
    {
        if ($modePaiement->ventes()->exists() || $modePaiement->paiementsFournisseur()->exists()) {
            return redirect()->route('modes-paiement.index')
                ->with('error', 'Impossible de supprimer : ce mode de paiement est utilisé dans des transactions.');
        }

        $modePaiement->delete();
        return redirect()->route('modes-paiement.index')->with('success', 'Mode de paiement supprimé avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActif(ModePaiement $modePaiement)
    {
        $modePaiement->update(['actif' => !$modePaiement->actif]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
}