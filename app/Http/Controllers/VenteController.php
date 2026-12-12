<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;

class VenteController extends Controller
{
    /**
     * Display a listing of ventes.
     */
    public function index(Request $request)
    {
        $ventes = Vente::query()
            ->with(['boutique', 'client', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_vente', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_vente', '<=', $request->date_fin))
            ->latest('date_vente')
            ->paginate(15)
            ->withQueryString();

        return view('ventes.index', compact('ventes'));
    }

    /**
     * Show the form for creating a new vente.
     */
    public function create()
    {
        return view('ventes.create');
    }

    /**
     * Store a newly created vente.
     */
    public function store(Request $request)
    {
        return redirect()->route('ventes.index')->with('success', 'Vente créée avec succès.');
    }

    /**
     * Display the specified vente.
     */
    public function show(Vente $vente)
    {
        $vente->load(['boutique', 'client', 'utilisateur', 'lignes.produit', 'paiements']);
        return view('ventes.show', compact('vente'));
    }

    /**
     * Show the form for editing the specified vente.
     */
    public function edit(Vente $vente)
    {
        // Only editable if statut is 'brouillon' or 'en_attente'
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return redirect()->route('ventes.show', $vente)->with('error', 'Cette vente ne peut plus être modifiée.');
        }
        return view('ventes.edit', compact('vente'));
    }

    /**
     * Update the specified vente.
     */
    public function update(Request $request, Vente $vente)
    {
        return redirect()->route('ventes.show', $vente)->with('success', 'Vente mise à jour avec succès.');
    }

    /**
     * Remove the specified vente.
     */
    public function destroy(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return redirect()->route('ventes.index')->with('error', 'Cette vente ne peut pas être supprimée.');
        }
        $vente->delete();
        return redirect()->route('ventes.index')->with('success', 'Vente supprimée avec succès.');
    }

    /**
     * Validate a vente (change statut to validee).
     */
    public function valider(Vente $vente)
    {
        if ($vente->statut !== 'en_attente') {
            return back()->with('error', 'Seules les ventes en attente peuvent être validées.');
        }
        // TODO: Update stock, create accounting entries, etc.
        $vente->update(['statut' => 'validee', 'date_validation' => now()]);
        return back()->with('success', 'Vente validée avec succès.');
    }

    /**
     * Cancel a vente.
     */
    public function annuler(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return back()->with('error', 'Cette vente ne peut pas être annulée.');
        }
        $vente->update(['statut' => 'annulee']);
        return back()->with('success', 'Vente annulée avec succès.');
    }

    /**
     * Print invoice for vente.
     */
    public function imprimer(Vente $vente)
    {
        return view('ventes.print', compact('vente'));
    }
}