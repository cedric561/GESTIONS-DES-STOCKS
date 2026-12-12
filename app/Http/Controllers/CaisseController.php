<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caisse;

class CaisseController extends Controller
{
    /**
     * Display a listing of caisses.
     */
    public function index(Request $request)
    {
        $caisses = Caisse::query()
            ->with(['boutique', 'utilisateur', 'sessionActuelle'])
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('caisses.index', compact('caisses'));
    }

    /**
     * Show the form for creating a new caisse.
     */
    public function create()
    {
        return view('caisses.create');
    }

    /**
     * Store a newly created caisse.
     */
    public function store(Request $request)
    {
        return redirect()->route('caisses.index')->with('success', 'Caisse créée avec succès.');
    }

    /**
     * Display the specified caisse.
     */
    public function show(Caisse $caisse)
    {
        $caisse->load(['boutique', 'utilisateur', 'sessionActuelle.mouvements', 'sessions']);
        return view('caisses.show', compact('caisse'));
    }

    /**
     * Show the form for editing the specified caisse.
     */
    public function edit(Caisse $caisse)
    {
        return view('caisses.edit', compact('caisse'));
    }

    /**
     * Update the specified caisse.
     */
    public function update(Request $request, Caisse $caisse)
    {
        return redirect()->route('caisses.show', $caisse)->with('success', 'Caisse mise à jour avec succès.');
    }

    /**
     * Remove the specified caisse.
     */
    public function destroy(Caisse $caisse)
    {
        $caisse->delete();
        return redirect()->route('caisses.index')->with('success', 'Caisse supprimée avec succès.');
    }

    /**
     * Open cash register session.
     */
    public function ouvrir(Caisse $caisse)
    {
        return view('caisses.ouvrir', compact('caisse'));
    }

    /**
     * Store opening session.
     */
    public function storeOuverture(Request $request, Caisse $caisse)
    {
        return redirect()->route('caisses.show', $caisse)->with('success', 'Caisse ouverte avec succès.');
    }

    /**
     * Close cash register session.
     */
    public function fermer(Caisse $caisse)
    {
        return view('caisses.fermer', compact('caisse'));
    }

    /**
     * Store closing session.
     */
    public function storeFermeture(Request $request, Caisse $caisse)
    {
        return redirect()->route('caisses.show', $caisse)->with('success', 'Caisse fermée avec succès.');
    }

    /**
     * Cash register movements.
     */
    public function mouvements(Caisse $caisse)
    {
        // TODO: Implement movements view
        return view('caisses.mouvements', compact('caisse'));
    }
}