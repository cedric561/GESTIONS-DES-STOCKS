<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entreprise;

class EntrepriseController extends Controller
{
    /**
     * Display a listing of entreprises.
     */
    public function index(Request $request)
    {
        // TODO: Fetch entreprises with pagination and filters
        $entreprises = Entreprise::query()
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('entreprises.index', compact('entreprises'));
    }

    /**
     * Show the form for creating a new entreprise.
     */
    public function create()
    {
        return view('entreprises.create');
    }

    /**
     * Store a newly created entreprise.
     */
    public function store(Request $request)
    {
        // TODO: Validate and store
        return redirect()->route('entreprises.index')->with('success', 'Entreprise créée avec succès.');
    }

    /**
     * Display the specified entreprise.
     */
    public function show(Entreprise $entreprise)
    {
        $entreprise->load(['boutiques', 'utilisateurs']);
        return view('entreprises.show', compact('entreprise'));
    }

    /**
     * Show the form for editing the specified entreprise.
     */
    public function edit(Entreprise $entreprise)
    {
        return view('entreprises.edit', compact('entreprise'));
    }

    /**
     * Update the specified entreprise.
     */
    public function update(Request $request, Entreprise $entreprise)
    {
        // TODO: Validate and update
        return redirect()->route('entreprises.show', $entreprise)->with('success', 'Entreprise mise à jour avec succès.');
    }

    /**
     * Remove the specified entreprise.
     */
    public function destroy(Entreprise $entreprise)
    {
        // TODO: Check dependencies before delete
        $entreprise->delete();
        return redirect()->route('entreprises.index')->with('success', 'Entreprise supprimée avec succès.');
    }
}