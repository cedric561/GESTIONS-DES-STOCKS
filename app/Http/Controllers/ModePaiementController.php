<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModePaiement;

class ModePaiementController extends Controller
{
    /**
     * Display a listing of payment modes.
     */
    public function index(Request $request)
    {
        $modes = ModePaiement::query()
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modes-paiement.index', compact('modes'));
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
    public function store(Request $request)
    {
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
    public function update(Request $request, ModePaiement $modePaiement)
    {
        return redirect()->route('modes-paiement.show', $modePaiement)->with('success', 'Mode de paiement mis à jour avec succès.');
    }

    /**
     * Remove the specified payment mode.
     */
    public function destroy(ModePaiement $modePaiement)
    {
        $modePaiement->delete();
        return redirect()->route('modes-paiement.index')->with('success', 'Mode de paiement supprimé avec succès.');
    }
}