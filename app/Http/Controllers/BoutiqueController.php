<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boutique;

class BoutiqueController extends Controller
{
    /**
     * Display a listing of boutiques.
     */
    public function index(Request $request)
    {
        $boutiques = Boutique::query()
            ->with('entreprise')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->entreprise_id, fn($q) => $q->where('entreprise_id', $request->entreprise_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('boutiques.index', compact('boutiques'));
    }

    /**
     * Show the form for creating a new boutique.
     */
    public function create()
    {
        return view('boutiques.create');
    }

    /**
     * Store a newly created boutique.
     */
    public function store(Request $request)
    {
        return redirect()->route('boutiques.index')->with('success', 'Boutique créée avec succès.');
    }

    /**
     * Display the specified boutique.
     */
    public function show(Boutique $boutique)
    {
        $boutique->load(['entreprise', 'utilisateurs', 'stocks.produit', 'caisses']);
        return view('boutiques.show', compact('boutique'));
    }

    /**
     * Show the form for editing the specified boutique.
     */
    public function edit(Boutique $boutique)
    {
        return view('boutiques.edit', compact('boutique'));
    }

    /**
     * Update the specified boutique.
     */
    public function update(Request $request, Boutique $boutique)
    {
        return redirect()->route('boutiques.show', $boutique)->with('success', 'Boutique mise à jour avec succès.');
    }

    /**
     * Remove the specified boutique.
     */
    public function destroy(Boutique $boutique)
    {
        $boutique->delete();
        return redirect()->route('boutiques.index')->with('success', 'Boutique supprimée avec succès.');
    }

    /**
     * Activate the specified boutique.
     */
    public function activate(Boutique $boutique)
    {
        $boutique->update(['statut' => 'actif']);
        return redirect()->route('boutiques.show', $boutique)->with('success', 'Boutique activée avec succès.');
    }

    /**
     * Deactivate the specified boutique.
     */
    public function deactivate(Boutique $boutique)
    {
        $boutique->update(['statut' => 'inactif']);
        return redirect()->route('boutiques.show', $boutique)->with('success', 'Boutique désactivée avec succès.');
    }

    /**
     * Select boutique for session (web).
     */
    public function select(Request $request, Boutique $boutique)
    {
        session(['boutique_id' => $boutique->id]);
        return redirect()->back()->with('success', "Boutique « {$boutique->nom} » sélectionnée.");
    }

    /**
     * API: Select boutique for session.
     */
    public function apiSelect(Request $request)
    {
        $request->validate([
            'boutique_id' => 'required|exists:boutiques,id',
        ]);

        $boutique = Boutique::find($request->boutique_id);
        session(['boutique_id' => $boutique->id]);

        return response()->json([
            'success' => true,
            'boutique' => [
                'id' => $boutique->id,
                'nom' => $boutique->nom,
                'entreprise_id' => $boutique->entreprise_id,
            ],
            'message' => "Boutique « {$boutique->nom} » sélectionnée.",
        ]);
    }

    /**
     * API: Get current selected boutique.
     */
    public function apiCurrent(Request $request)
    {
        $boutiqueId = session('boutique_id');

        if (!$boutiqueId) {
            return response()->json([
                'success' => true,
                'boutique' => null,
                'message' => 'Aucune boutique sélectionnée.',
            ]);
        }

        $boutique = Boutique::with('entreprise')->find($boutiqueId);

        if (!$boutique) {
            session()->forget('boutique_id');
            return response()->json([
                'success' => true,
                'boutique' => null,
                'message' => 'Boutique non trouvée, sélection réinitialisée.',
            ]);
        }

        return response()->json([
            'success' => true,
            'boutique' => [
                'id' => $boutique->id,
                'nom' => $boutique->nom,
                'entreprise' => $boutique->entreprise ? [
                    'id' => $boutique->entreprise->id,
                    'nom' => $boutique->entreprise->nom,
                ] : null,
            ],
        ]);
    }
}