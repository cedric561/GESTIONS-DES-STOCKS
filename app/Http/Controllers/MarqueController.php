<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marque;

class MarqueController extends Controller
{
    /**
     * Display a listing of brands.
     */
    public function index(Request $request)
    {
        $marques = Marque::query()
            ->withCount('produits')
            ->when($request->search, fn($q) => $q->where('nom', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('marques.index', compact('marques'));
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create()
    {
        return view('marques.create');
    }

    /**
     * Store a newly created brand.
     */
    public function store(Request $request)
    {
        return redirect()->route('marques.index')->with('success', 'Marque créée avec succès.');
    }

    /**
     * Display the specified brand.
     */
    public function show(Marque $marque)
    {
        $marque->load('produits');
        return view('marques.show', compact('marque'));
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit(Marque $marque)
    {
        return view('marques.edit', compact('marque'));
    }

    /**
     * Update the specified brand.
     */
    public function update(Request $request, Marque $marque)
    {
        return redirect()->route('marques.show', $marque)->with('success', 'Marque mise à jour avec succès.');
    }

    /**
     * Remove the specified brand.
     */
    public function destroy(Marque $marque)
    {
        $marque->delete();
        return redirect()->route('marques.index')->with('success', 'Marque supprimée avec succès.');
    }
}