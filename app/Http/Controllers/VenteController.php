<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use App\Models\Client;
use App\Models\CreditClient;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $boutiqueId = session('boutique_id');

        $ventes = Vente::query()
            ->with([
                'boutique',
                'client',
                'utilisateur',
                'lignes.produit',
                'paiements'
            ])
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->when($request->search, function ($query) use ($request) {
                $query->where('numero', 'like', "%{$request->search}%");
            })
            ->when($request->statut, function ($query) use ($request) {
                $query->where('statut', $request->statut);
            })
            ->when($request->date_debut, function ($query) use ($request) {
                $query->whereDate('date_vente', '>=', $request->date_debut);
            })
            ->when($request->date_fin, function ($query) use ($request) {
                $query->whereDate('date_vente', '<=', $request->date_fin);
            })
            ->latest('date_vente')
            ->paginate(15)
            ->withQueryString();

        return view('ventes.index', compact('ventes'));
    }

    public function create()
    {
        $boutiques = Boutique::where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        $produits = Produit::where('actif', true)
            ->with('stocks')
            ->orderBy('nom')
            ->get();

        return view('ventes.create', compact('boutiques', 'produits'));
    }

    /**
     * Enregistre une vente, met à jour le stock,
     * enregistre le paiement et crée éventuellement un crédit client.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'boutique_id'          => ['required', 'integer', 'exists:boutiques,id'],
            'client_nom'           => ['required', 'string', 'max:255'],
            'client_telephone'     => ['nullable', 'string', 'max:30'],
            'mode_paiement'        => ['required', 'in:especes,mobile_money,carte_bancaire,virement,cheque'],
            'montant_recu'         => ['required', 'numeric', 'min:0'],
            'lignes'               => ['required', 'array', 'min:1'],
            'lignes.*.produit_id'  => ['required', 'integer', 'exists:produits,id'],
            'lignes.*.quantite'    => ['required', 'numeric', 'min:0.001'],
        ], [
            'lignes.required'     => 'Ajoutez au moins un produit à la vente.',
            'lignes.min'          => 'Ajoutez au moins un produit à la vente.',
            'client_nom.required' => 'Le nom du client est obligatoire.',
        ]);

        $boutiqueId = (int) $data['boutique_id'];
        $montantRecu = (float) $data['montant_recu'];

        try {
            DB::transaction(function () use ($data, $boutiqueId, $montantRecu) {

                // --- Client ---
                $clientNom = trim($data['client_nom']);
                $parts = explode(' ', $clientNom, 2);

                $client = Client::firstOrCreate(
                    [
                        'boutique_id' => $boutiqueId,
                        'nom'         => $parts[0],
                        'prenom'      => $parts[1] ?? null,
                    ],
                    [
                        'telephone' => $data['client_telephone'] ?? null,
                        'statut'    => 'actif',
                    ]
                );

                // --- Préparer les lignes et contrôler le stock ---
                $lignesPreparees = [];
                $totalHt = 0;
                $totalTva = 0;

                foreach ($data['lignes'] as $ligneData) {

                    $produit = Produit::where('boutique_id', $boutiqueId)
                        ->where('actif', true)
                        ->find($ligneData['produit_id']);

                    if (!$produit) {
                        throw new \RuntimeException(
                            'Un produit sélectionné n\'appartient pas à cette boutique.'
                        );
                    }

                    $qty = (float) $ligneData['quantite'];

                    if ($produit->gerez_stock && !$produit->est_service) {

                        $stock = Stock::where('boutique_id', $boutiqueId)
                            ->where('produit_id', $produit->id)
                            ->lockForUpdate()
                            ->first();

                        $disponible = $stock
                            ? (float) $stock->quantite - (float) $stock->quantite_reservee
                            : 0;

                        if (!$stock || $disponible < $qty) {
                            throw new \RuntimeException(
                                "Stock insuffisant pour « {$produit->nom} » (disponible : "
                                . rtrim(rtrim(number_format($disponible, 3, '.', ''), '0'), '.') . ")."
                            );
                        }

                        $stock->decrement('quantite', $qty);
                    }

                    // Le prix vient toujours de la base de données.
                    $prixUnitaire = (float) $produit->prix_vente;
                    $tvaTaux = (float) ($produit->tva_taux ?? 0);

                    $ligneHt = $qty * $prixUnitaire;
                    $ligneTva = $ligneHt * ($tvaTaux / 100);

                    $totalHt += $ligneHt;
                    $totalTva += $ligneTva;

                    $lignesPreparees[] = [
                        'produit_id'       => $produit->id,
                        'quantite'         => $qty,
                        'prix_unitaire_ht' => $prixUnitaire,
                        'tva_taux'         => $tvaTaux,
                        'remise'           => 0,
                        'total_ht'         => $ligneHt,
                        'total_tva'        => $ligneTva,
                        'total_ligne'      => $ligneHt + $ligneTva,
                    ];
                }

                // --- Calcul des montants ---
                $totalTtc = $totalHt + $totalTva;

                // Montant réellement encaissé.
                $montantPaye = min($montantRecu, $totalTtc);

                // Montant restant dû par le client.
                $montantDu = max(0, $totalTtc - $montantPaye);

                // Monnaie à rendre si le client a donné plus que le total.
                $monnaieARendre = max(0, $montantRecu - $totalTtc);

                // --- Création de la vente ---
                $vente = Vente::create([
                    'boutique_id'       => $boutiqueId,
                    'client_id'         => $client->id,
                    'caisse_session_id' => null,
                    'user_id'           => auth()->id(),
                    'numero'            => 'VENTE-' . now()->format('Ymd-His') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                    'date_vente'        => now(),
                    'statut'            => 'validee',
                    'total_ht'          => $totalHt,
                    'total_tva'         => $totalTva,
                    'total_ttc'         => $totalTtc,
                    'remise'            => 0,
                    'montant_paye'      => $montantPaye,
                    'montant_du'        => $montantDu,
                    'mode_paiement'     => $data['mode_paiement'],
                ]);

                // --- Enregistrement des lignes de vente ---
                foreach ($lignesPreparees as $ligne) {
                    $vente->lignes()->create($ligne);
                }

                // --- Enregistrement du paiement réel ---
                if ($montantPaye > 0) {
                    $vente->paiements()->create([
                        'mode'          => $data['mode_paiement'],
                        'montant'       => $montantPaye,
                        'date_paiement' => now(),
                        'user_id'       => auth()->id(),
                    ]);
                }

                // --- Création automatique du crédit client ---
                if ($montantDu > 0) {
                    CreditClient::create([
                        'boutique_id'     => $boutiqueId,
                        'client_id'       => $client->id,
                        'vente_id'        => $vente->id,
                        'montant_initial' => $montantDu,
                        'montant_restant' => $montantDu,
                        'date_echeance'   => null,
                        'statut'          => 'en_cours',
                        'notes'           => 'Crédit généré automatiquement depuis la vente ' . $vente->numero,
                    ]);
                }
            });

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['lignes' => $e->getMessage()]);
        }

        return redirect()
            ->route('ventes.index')
            ->with('success', 'Vente enregistrée et stock mis à jour avec succès.');
    }

    public function show(Vente $vente)
    {
        $vente->load([
            'boutique',
            'client',
            'utilisateur',
            'lignes.produit',
            'paiements'
        ]);

        return view('ventes.show', compact('vente'));
    }

    public function edit(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return redirect()
                ->route('ventes.show', $vente)
                ->with('error', 'Cette vente ne peut plus être modifiée.');
        }

        return view('ventes.edit', compact('vente'));
    }

    public function update(Request $request, Vente $vente)
    {
        return redirect()
            ->route('ventes.show', $vente)
            ->with('success', 'Vente mise à jour avec succès.');
    }

    public function destroy(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente'])) {
            return redirect()
                ->route('ventes.index')
                ->with('error', 'Cette vente ne peut pas être supprimée.');
        }

        $vente->delete();

        return redirect()
            ->route('ventes.index')
            ->with('success', 'Vente supprimée avec succès.');
    }

    public function valider(Vente $vente)
    {
        if ($vente->statut !== 'en_attente') {
            return redirect()
                ->route('ventes.show', $vente)
                ->with('error', 'Seules les ventes en attente peuvent être validées.');
        }

        $vente->update([
            'statut' => 'validee',
            'date_validation' => now()
        ]);

        return redirect()
            ->route('ventes.show', $vente)
            ->with('success', 'Vente validée avec succès.');
    }

    /**
     * Annule une vente et remet les quantités en stock.
     */
    public function annuler(Vente $vente)
    {
        if (!in_array($vente->statut, ['brouillon', 'en_attente', 'validee'])) {
            return redirect()
                ->route('ventes.show', $vente)
                ->with('error', 'Cette vente ne peut pas être annulée.');
        }

        DB::transaction(function () use ($vente) {

            $vente->load('lignes.produit');

            foreach ($vente->lignes as $ligne) {

                $produit = $ligne->produit;

                if ($produit && $produit->gerez_stock && !$produit->est_service) {

                    $stock = Stock::firstOrCreate(
                        [
                            'boutique_id' => $vente->boutique_id,
                            'produit_id'  => $produit->id,
                        ],
                        [
                            'quantite'          => 0,
                            'quantite_reservee' => 0,
                            'prix_moyen_achat'  => $produit->prix_achat,
                        ]
                    );

                    $stock->increment('quantite', $ligne->quantite);
                }
            }

            $vente->update(['statut' => 'annulee']);
        });

        return redirect()
            ->route('ventes.index')
            ->with('success', 'Vente annulée et stock remis à jour.');
    }

    public function imprimer(Vente $vente)
    {
        return view('ventes.print', compact('vente'));
    }

    private function getBoutiqueId(): ?int
    {
        $id = session('boutique_id') ?: auth()->user()?->boutique_id;

        if (!$id) {
            $fallbackBoutique = Boutique::where('statut', 'actif')->first();
            $id = $fallbackBoutique?->id;
        }

        return $id ? (int) $id : null;
    }
}