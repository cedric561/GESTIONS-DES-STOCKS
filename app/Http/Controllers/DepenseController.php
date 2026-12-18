<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Depense;
use App\Models\Boutique;

class DepenseController extends Controller
{
    /**
     * Afficher la liste des dépenses.
     */
    public function index(Request $request)
    {
        $boutiqueId = session('boutique_id');

        $depenses = Depense::query()
            ->with(['boutique', 'utilisateur'])
            ->where('boutique_id', $boutiqueId)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('libelle', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('date_debut'), function ($query) use ($request) {
                $query->whereDate('date_depense', '>=', $request->date_debut);
            })
            ->when($request->filled('date_fin'), function ($query) use ($request) {
                $query->whereDate('date_depense', '<=', $request->date_fin);
            })
            ->latest('date_depense')
            ->paginate(15)
            ->withQueryString();

        // Statistiques de la boutique active
        $statTotal = Depense::where('boutique_id', $boutiqueId)
            ->sum('montant');

        $statMois = Depense::where('boutique_id', $boutiqueId)
            ->whereMonth('date_depense', now()->month)
            ->whereYear('date_depense', now()->year)
            ->sum('montant');

        $statCount = Depense::where('boutique_id', $boutiqueId)
            ->count();

        return view('depenses.index', compact(
            'depenses',
            'statTotal',
            'statMois',
            'statCount'
        ));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $boutiqueId = session('boutique_id');

        $boutique = Boutique::findOrFail($boutiqueId);

        return view('depenses.create', compact('boutique'));
    }

    /**
     * Enregistrer une nouvelle dépense.
     */
    public function store(Request $request)
    {
        $boutiqueId = session('boutique_id');

        $validated = $request->validate([
            'date_depense' => ['required', 'date'],
            'libelle' => ['required', 'string', 'max:255'],
            'montant' => ['required', 'numeric', 'min:0.01'],
            'mode_paiement' => [
                'required',
                'in:especes,mobile_money,carte_bancaire,virement,cheque'
            ],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['boutique_id'] = $boutiqueId;
        $validated['user_id'] = auth()->id();
        $validated['numero'] = 'DEP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));
        $validated['statut'] = 'validee';

        Depense::create($validated);

        return redirect()
            ->route('depenses.index')
            ->with('success', 'Dépense enregistrée avec succès.');
    }

    /**
     * Afficher les détails d'une dépense.
     */
    public function show(Depense $depense)
    {
        $boutiqueId = session('boutique_id');

        abort_unless($depense->boutique_id == $boutiqueId, 404);

        $depense->load([
            'boutique',
            'utilisateur',
            'caisseSession',
        ]);

        return view('depenses.show', compact('depense'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Depense $depense)
    {
        $boutiqueId = session('boutique_id');

        abort_unless($depense->boutique_id == $boutiqueId, 404);

        return view('depenses.edit', compact('depense'));
    }

    /**
     * Mettre à jour une dépense.
     */
    public function update(Request $request, Depense $depense)
    {
        $boutiqueId = session('boutique_id');

        abort_unless($depense->boutique_id == $boutiqueId, 404);

        $validated = $request->validate([
            'date_depense' => ['required', 'date'],
            'libelle' => ['required', 'string', 'max:255'],
            'montant' => ['required', 'numeric', 'min:0.01'],
            'mode_paiement' => [
                'required',
                'in:especes,mobile_money,carte_bancaire,virement,cheque'
            ],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $depense->update($validated);

        return redirect()
            ->route('depenses.show', $depense)
            ->with('success', 'Dépense mise à jour avec succès.');
    }

    /**
     * Supprimer une dépense.
     */
    public function destroy(Depense $depense)
    {
        $boutiqueId = session('boutique_id');

        abort_unless($depense->boutique_id == $boutiqueId, 404);

        $depense->delete();

        return redirect()
            ->route('depenses.index')
            ->with('success', 'Dépense supprimée avec succès.');
    }
}