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

        // Récupérer les produits actifs
        $produits = \App\Models\Produit::where('actif', true)->get();

        return view('ventes.create', compact('boutiques', 'produits'));
    }

   
     /**
     * Store a newly created vente.
     */
    public function store(Request $request)
    {
        $boutiqueId = $request->input('boutique_id');
        $userId = auth()->id();

        // --- GESTION AUTOMATIQUE DU CLIENT PAR LE NOM ---
        $clientNom = trim($request->input('client_nom'));
        $clientTelephone = $request->input('client_telephone');

        $client = \App\Models\Client::where('boutique_id', $boutiqueId)
            ->where('nom', 'like', $clientNom)
            ->first();

        if (!$client) {
            $parts = explode(' ', $clientNom, 2);
            $nom = $parts[0];
            $prenom = $parts[1] ?? null;

            $client = \App\Models\Client::create([
                'boutique_id' => $boutiqueId,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $clientTelephone,
                'statut' => 'actif',
            ]);
        }

         // Calculer les totaux à partir des lignes postées
        $lignes = $request->input('lignes', []);
        $totalHt = 0;
        $totalTva = 0;

        foreach ($lignes as $ligneData) {
            if (empty($ligneData['produit_id'])) continue;

            $produit = \App\Models\Produit::find($ligneData['produit_id']);
            $qty = (float) ($ligneData['quantite'] ?? 0);

            // Récupérer le vrai prix unitaire depuis la base de données ou le formulaire
            $prixUnitaire = $produit ? (float) $produit->prix_vente : (float) ($ligneData['prix_unitaire_ht'] ?? 0);
            $tvaTaux = $produit ? (float) ($produit->tva_taux ?? 0) : 0;

            $ligneHt = $qty * $prixUnitaire;
            $ligneTva = $ligneHt * ($tvaTaux / 100);

            $totalHt += $ligneHt;
            $totalTva += $ligneTva;
        }

        $totalTtc = $totalHt + $totalTva;

        // Créer la vente avec les exacts noms de colonnes de votre migration
        $vente = \App\Models\Vente::create([
            'boutique_id' => $boutiqueId,
            'client_id' => $client->id,
            'caisse_session_id' => null,
            'user_id' => $userId,
            'numero' => 'VENTE-' . now()->format('Ymd-His') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT),
            'date_vente' => now(),
            'statut' => 'validee',
            'total_ht' => $totalHt,
            'total_tva' => $totalTva,
            'total_ttc' => $totalTtc,
            'remise' => 0,
            'montant_paye' => $totalTtc,
            'montant_du' => 0,
            'mode_paiement' => $request->input('mode_paiement', 'especes'),
        ]);

        // Ajouter les lignes de produits et décrémenter le stock
        foreach ($lignes as $ligneData) {
            if (empty($ligneData['produit_id'])) continue;

            $produit = \App\Models\Produit::find($ligneData['produit_id']);
            $qty = (float) $ligneData['quantite'];
            $prixUnitaire = $produit ? (float) $produit->prix_vente : (float) $ligneData['prix_unitaire_ht'];
            $tvaTaux = $produit ? (float) ($produit->tva_taux ?? 0) : 0;

            // Décrémenter le stock
            if ($produit && ($produit->gerez_stock ?? true)) {
                $produit->decrement('stock_disponible', $qty);
            }

            $totalHtLigne = $qty * $prixUnitaire;
            $totalTvaLigne = $totalHtLigne * ($tvaTaux / 100);
            $totalLigne = $totalHtLigne + $totalTvaLigne;

            $vente->lignes()->create([
                'produit_id' => $produit->id,
                'quantite' => $qty,
                'prix_unitaire_ht' => $prixUnitaire,
                'tva_taux' => $tvaTaux,
                'remise' => 0,
                'total_ht' => $totalHtLigne,
                'total_tva' => $totalTvaLigne,
                'total_ligne' => $totalLigne,
            ]);
        }

        // Enregistrer le paiement dans la table paiements_vente
        if ($request->filled('mode_paiement')) {
            $vente->paiements()->create([
                'mode' => $request->input('mode_paiement'),
                'montant' => $totalTtc,
                'date_paiement' => now(),
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('ventes.index')->with('success', 'Vente créée et client enregistré avec succès.');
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

        foreach ($vente->lignes as $ligne) {
            $produit = $ligne->produit;
            if ($produit) {
                $produit->increment('stock_disponible', $ligne->quantite);
            }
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