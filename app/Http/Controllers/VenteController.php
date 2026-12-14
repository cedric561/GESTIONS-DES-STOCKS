<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use App\Http\Requests\StoreVenteRequest;
use App\Http\Requests\UpdateVenteRequest;

class VenteController extends Controller
{
    /**
     * Display a listing of ventes.
     */
    public function index(Request $request)
    {
        $boutiqueId = $this->getBoutiqueId();

        $ventes = Vente::query()
            ->with(['boutique', 'client', 'utilisateur', 'lignes.produit'])
            ->when($boutiqueId, fn($q) => $q->where('boutique_id', $boutiqueId))
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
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
        $boutiques = \App\Models\Boutique::where('statut', 'actif')->get();
        return view('ventes.create', compact('boutiques'));
    }

    /**
     * Store a newly created vente.
     */
    public function store(StoreVenteRequest $request)
    {
        // Traitement complet : validation + création + stock + paiement
        $data = $request->validated();

        // Récupérer boutique_id et user_id depuis les données validées (formulaire doit les fournir explicitement)
        // Plus de fallback auth()->user()->boutique_id : le formulaire doit choisir explicitement une boutique
        $boutiqueId = $data['boutique_id'] ?? $request->input('boutique_id');
        $userId = $data['user_id'] ?? $request->input('user_id');

        // Récupérer le client
        $client = \App\Models\Client::where('boutique_id', $boutiqueId)
            ->find($data['client_id']);

        // Calculer le stock minimum disponible
        $stockMin = 0;
        foreach ($data['lignes'] as $ligne) {
            $produit = \App\Models\Produit::where('boutique_id', $boutiqueId)
                ->find($ligne['produit_id']);
            $stockMin += $produit->stock_disponible ?? 0;
        }

        // Créer la vente avec statut par défaut 'brouillon'
        $vente = \App\Models\Vente::create([
            'boutique_id' => $boutiqueId,
            'client_id' => $data['client_id'],
            'user_id' => $userId,
            'date_vente' => $data['date_vente'],
            'statut' => 'brouillon',
            'numero' => 'VENTE-' . now()->format('Ymd-His') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT),
            'subtotal' => $data['subtotal'],
            'total_discount' => $data['total_discount'],
            'tax_amount' => $data['tax_amount'],
            'grand_total' => $data['grand_total'],
        ]);

        // Ajouter les lignes
        foreach ($data['lignes'] as $ligneData) {
            $produit = \App\Models\Produit::where('boutique_id', $boutiqueId)
                ->find($ligneData['produit_id']);

            $qty = (float) $ligneData['quantite'];
            $prixUnitaire = (float) $ligneData['prix_unitaire_ht'];
            $remise = isset($ligneData['remise']) ? (float) $ligneData['remise'] : 0;
            $tvaTaux = isset($ligneData['tva_taux']) ? (float) $ligneData['tva_taux'] : ($produit->tva_taux ?? 18.00);

            // Décrémenter le stock
            $produit->decrement('stock_disponible', $qty);

            // Calculs TVA
            $prixApresRemise = $prixUnitaire * (1 - $remise / 100);
            $totalHt = $qty * $prixApresRemise;
            $totalTva = $totalHt * ($tvaTaux / 100);
            $totalLigne = $totalHt + $totalTva;

            // Créer la ligne
            $vente->lignes()->create([
                'produit_id' => $produit->id,
                'quantite' => $qty,
                'prix_unitaire_ht' => $prixUnitaire,
                'tva_taux' => $tvaTaux,
                'remise' => $remise,
                'total_ht' => $totalHt,
                'total_tva' => $totalTva,
                'total_ligne' => $totalLigne,
            ]);
        }

        // Enregistrer les paiements
        if (!empty($data['paiements'])) {
            foreach ($data['paiements'] as $paiementData) {
                $vente->paiements()->create([
                    'mode_paiement_id' => $paiementData['mode_paiement_id'],
                    'montant' => (float) $paiementData['montant'],
                ]);
            }
        }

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
            return redirect()->route('ventes.show', $vente)->with('error', 'Seules les ventes en attente peuvent être validées.');
        }
        // TODO: Update stock, create accounting entries, etc.
        $vente->update(['statut' => 'validee', 'date_validation' => now()]);
        return redirect()->route('ventes.show', $vente)->with('success', 'Vente validée avec succès.');
    }

    /**
     * Cancel a vente.
     */
    public function annuler(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return redirect()->route('ventes.show', $vente)->with('error', 'Cette vente ne peut pas être annulée.');
        }

        // Restore stock for each line
        foreach ($vente->lignes as $ligne) {
            $produit = $ligne->produit;
            $produit->increment('stock_disponible', $ligne->quantite);
        }

        $vente->update(['statut' => 'annulee']);
        return redirect()->route('ventes.index')->with('success', 'Vente annulée avec succès.');
    }

    /**
     * Print invoice for vente.
     */
    public function imprimer(Vente $vente)
    {
        return view('ventes.print', compact('vente'));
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