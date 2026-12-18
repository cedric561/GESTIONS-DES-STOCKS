<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BonCommande;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Boutique;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReapprovisionnementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    // Boutique sélectionnée dans le sélecteur global
    $boutiqueId = session('boutique_id');

    // Récupération des bons de commande
    $bons = BonCommande::query()
        ->with([
            'boutique',
            'fournisseur',
            'utilisateur',
            'lignes.produit'
        ])

        ->when($boutiqueId, function ($q) use ($boutiqueId) {
            $q->where('boutique_id', $boutiqueId);
        })

        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('numero', 'like', '%' . $request->search . '%');
        })

        ->when($request->filled('statut'), function ($q) use ($request) {
            $q->where('statut', $request->statut);
        })

        ->when($request->filled('boutique_id'), function ($q) use ($request) {
            $q->where('boutique_id', $request->boutique_id);
        })

        ->when($request->filled('fournisseur_id'), function ($q) use ($request) {
            $q->where('fournisseur_id', $request->fournisseur_id);
        })

        ->latest('date_commande')
        ->paginate(15)
        ->withQueryString();

    $fournisseurs = Fournisseur::query()
    ->where('statut', 'actif')
    ->orderBy('nom')
    ->get();

    // Boutiques disponibles pour le filtre
    $boutiques = Boutique::query()
        ->when($boutiqueId, function ($q) use ($boutiqueId) {
            $q->where('id', $boutiqueId);
        })
        ->orderBy('nom')
        ->get();

    return view('reapprovisionnement.index', compact(
        'bons',
        'fournisseurs',
        'boutiques'
    ));
}
        public function create()
    {
        $boutiqueId = session('boutique_id');

        $boutiques = Boutique::query()
            ->where('statut', 'actif')
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('id', $boutiqueId);
            })
            ->orderBy('nom')
            ->get();

        // Tous les fournisseurs actifs sont accessibles.
        $fournisseurs = Fournisseur::query()
            ->where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        // Les produits restent propres à la boutique sélectionnée.
        $produits = Produit::query()
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->orderBy('nom')
            ->get();

        return view('reapprovisionnement.create', compact(
            'boutiques',
            'fournisseurs',
            'produits'
        ));
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        return redirect()->route('reapprovisionnement.index')->with('success', 'Bon de commande créé avec succès.');
    }

    // ============================================
    // BONS DE COMMANDE
    // ============================================

    /**
     * Display a listing of bons de commande.
     */
    public function bonsCommande(Request $request)
    {
        $bons = BonCommande::query()
            ->with(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->fournisseur_id, fn($q) => $q->where('fournisseur_id', $request->fournisseur_id))
            ->latest('date_commande')
            ->paginate(15)
            ->withQueryString();

        return view('reapprovisionnement.bons-commande.index', compact('bons'));
    }

    /**
     * Show the form for creating a new bon de commande.
     */
    public function createBonCommande()
    {
        $boutiqueId = session('boutique_id');

        $boutiques = Boutique::query()
            ->where('statut', 'actif')
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('id', $boutiqueId);
            })
            ->orderBy('nom')
            ->get();

        // Tous les fournisseurs actifs.
        $fournisseurs = Fournisseur::query()
            ->where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        // Produits de la boutique sélectionnée uniquement.
        $produits = Produit::query()
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->when($boutiqueId, function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->orderBy('nom')
            ->get();

        return view('reapprovisionnement.bons-commande.create', compact(
            'boutiques',
            'fournisseurs',
            'produits'
        ));
    }

   /**
 * Enregistrer un nouveau bon de commande fournisseur.
 */
    public function storeBonCommande(Request $request)
    {
    // 1. Validation des données
    $validated = $request->validate([
        'boutique_id' => [
            'required',
            'integer',
            'exists:boutiques,id',
        ],

        'fournisseur_id' => [
            'required',
            'integer',
            'exists:fournisseurs,id',
        ],

        'date_commande' => [
            'required',
            'date',
        ],

        'date_prevue_livraison' => [
            'nullable',
            'date',
            'after_or_equal:date_commande',
        ],

        'statut' => [
            'required',
            'in:brouillon,envoye',
        ],

        'lignes' => [
            'required',
            'array',
            'min:1',
        ],

        'lignes.*.produit_id' => [
            'required',
            'integer',
            'exists:produits,id',
        ],

        'lignes.*.prix_unitaire_ht' => [
            'required',
            'numeric',
            'gt:0',
        ],

        'lignes.*.quantite' => [
            'required',
            'numeric',
            'gt:0',
        ],
    ]);

    // 2. Vérifier la boutique sélectionnée
    $boutiqueId = session('boutique_id');

    if ($boutiqueId && (int) $validated['boutique_id'] !== (int) $boutiqueId) {
        return back()
            ->withInput()
            ->withErrors([
                'boutique_id' => 'La boutique sélectionnée ne correspond pas à votre boutique active.',
            ]);
    }

    // 3. Vérifier que le fournisseur est actif
    $fournisseur = Fournisseur::where('id', $validated['fournisseur_id'])
        ->where('statut', 'actif')
        ->first();

    if (!$fournisseur) {
        return back()
            ->withInput()
            ->withErrors([
                'fournisseur_id' => 'Le fournisseur sélectionné est introuvable ou inactif.',
            ]);
    }

    // 4. Récupérer les produits de la boutique
    $produitIds = collect($validated['lignes'])
        ->pluck('produit_id')
        ->unique();

    $produits = Produit::whereIn('id', $produitIds)
        ->where('boutique_id', $validated['boutique_id'])
        ->where('actif', true)
        ->where('gerez_stock', true)
        ->get()
        ->keyBy('id');

    if ($produits->count() !== $produitIds->count()) {
        return back()
            ->withInput()
            ->withErrors([
                'lignes' => 'Un ou plusieurs produits sont invalides ou ne correspondent pas à la boutique sélectionnée.',
            ]);
    }

    // 5. Enregistrement du bon et de ses lignes
    try {

        $bonCommande = DB::transaction(function () use ($validated, $produits) {

            $totalHT = 0;
            $totalTVA = 0;

            // Calcul des montants
            $lignesCalculees = [];

            foreach ($validated['lignes'] as $ligne) {

                $produit = $produits->get($ligne['produit_id']);

                $prix = (float) $ligne['prix_unitaire_ht'];
                $quantite = (float) $ligne['quantite'];

                // Le taux de TVA provient du produit en base.
                $tauxTVA = (float) $produit->tva_taux;

                $montantHT = round($prix * $quantite, 2);

                $montantTVA = round(
                    $montantHT * $tauxTVA / 100,
                    2
                );

                $montantTTC = round(
                    $montantHT + $montantTVA,
                    2
                );

                $totalHT += $montantHT;
                $totalTVA += $montantTVA;

                $lignesCalculees[] = [
                    'produit_id' => $produit->id,
                    'quantite' => $quantite,
                    'prix_unitaire_ht' => $prix,
                    'tva_taux' => $tauxTVA,
                    'total_ht' => $montantHT,
                    'total_tva' => $montantTVA,
                    'total_ligne' => $montantTTC,
                ];
            }

            // Génération d'une référence unique
            do {
                $numero = 'BC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            } while (BonCommande::where('numero', $numero)->exists());

            // Création du bon de commande
            $bonCommande = BonCommande::create([
                'boutique_id' => $validated['boutique_id'],
                'fournisseur_id' => $validated['fournisseur_id'],
                'user_id' => auth()->id(),
                'numero' => $numero,
                'date_commande' => $validated['date_commande'],
                'date_prevue_livraison' => $validated['date_prevue_livraison'] ?? null,
                'statut' => $validated['statut'],
                'total_ht' => round($totalHT, 2),
                'total_tva' => round($totalTVA, 2),
                'total_ttc' => round($totalHT + $totalTVA, 2),
            ]);

            // Enregistrement des lignes de commande
            foreach ($lignesCalculees as $ligne) {
                $bonCommande->lignes()->create($ligne);
            }

            return $bonCommande;
        });

        return redirect()
            ->route('reapprovisionnement.index')
            ->with('success', 'Bon de commande ' . $bonCommande->numero . ' créé avec succès.');

    } catch (\Throwable $e) {

        report($e);

        return back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la création du bon de commande. Veuillez réessayer.');
    }
}

    /**
     * Display the specified bon de commande.
     */

        public function showBonCommande($id)
{
    $boutiqueId = session('boutique_id');

    // Vérifier qu'une boutique est active
    if (!$boutiqueId) {
        return redirect()
            ->route('reapprovisionnement.index')
            ->with('error', 'Veuillez sélectionner une boutique avant de consulter ce bon de commande.');
    }

    // Récupérer le bon de commande de la boutique active
    $bonCommande = BonCommande::with([
        'boutique',
        'fournisseur',
        'utilisateur',
        'lignes.produit',
        'receptions'
    ])
    ->where('boutique_id', $boutiqueId)
    ->findOrFail($id);

    return view('reapprovisionnement.bons-commande.show', compact('bonCommande'));
}

    /**
     * Show the form for editing the specified bon de commande.
     */
    public function editBonCommande(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon', 'envoye'])) {
            return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('error', 'Ce bon ne peut plus être modifié.');
        }
        $fournisseurs = Fournisseur::where('statut', 'actif')
        ->orderBy('nom')
        ->get();

        $produits = Produit::where('boutique_id', $bonCommande->boutique_id)
        ->where('actif', true)
        ->where('gerez_stock', true)
        ->get();

        return view('reapprovisionnement.bons-commande.edit', compact('bonCommande', 'fournisseurs', 'produits'));
    }

    /**
     * Update the specified bon de commande.
     */
    public function updateBonCommande(Request $request, BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('success', 'Bon de commande mis à jour avec succès.');
    }

    /**
     * Remove the specified bon de commande.
     */
    public function destroyBonCommande(BonCommande $bonCommande)
    {
        if (!in_array($bonCommande->statut, ['brouillon'])) {
            return redirect()->route('reapprovisionnement.bons-commande.index')->with('error', 'Ce bon ne peut pas être supprimé.');
        }
        $bonCommande->delete();
        return redirect()->route('reapprovisionnement.bons-commande.index')->with('success', 'Bon de commande supprimé avec succès.');
    }

    /**
     * Envoyer le bon de commande au fournisseur.
     */
    public function envoyerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.show', $bonCommande)->with('success', 'Bon de commande envoyé avec succès.');
    }

    /**
     * Annuler le bon de commande.
     */
    public function annulerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.index')->with('success', 'Bon de commande annulé avec succès.');
    }

    /**
     * Imprimer le bon de commande.
     */
    public function imprimerBonCommande(BonCommande $bonCommande)
    {
        $bonCommande->load(['boutique', 'fournisseur', 'utilisateur', 'lignes.produit']);
        return view('reapprovisionnement.bons-commande.imprimer', compact('bonCommande'));
    }

    /**
     * Dupliquer le bon de commande.
     */
    public function dupliquerBonCommande(BonCommande $bonCommande)
    {
        return redirect()->route('reapprovisionnement.bons-commande.create')->with('success', 'Bon de commande dupliqué, veuillez vérifier les informations.');
    }

    // ============================================
    // RÉCEPTIONS
    // ============================================

    /**
     * Display a listing of receptions.
     */
    public function receptions(Request $request)
    {
        $receptions = \App\Models\Reception::query()
            ->with(['boutique', 'fournisseur', 'bonCommande', 'utilisateur', 'lignes.produit'])
            ->when($request->search, fn($q) => $q->where('numero', 'like', "%{$request->search}%"))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->latest('date_reception')
            ->paginate(15)
            ->withQueryString();

        return view('reapprovisionnement.receptions.index', compact('receptions'));
    }

    /**
     * Show the form for creating a new reception.
     */
    public function createReception()
    {
        $bonsCommande = BonCommande::where('boutique_id', session('boutique_id'))
            ->whereIn('statut', ['envoye', 'recu_partiel'])
            ->with(['fournisseur', 'lignes.produit'])
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();

        return view('reapprovisionnement.receptions.create', compact('bonsCommande', 'produits'));
    }

    /**
     * Store a newly created reception.
     */
    public function storeReception(Request $request)
    {
        return redirect()->route('reapprovisionnement.receptions.index')->with('success', 'Réception enregistrée avec succès.');
    }

    /**
     * Display the specified reception.
     */
    public function showReception(\App\Models\Reception $reception)
    {
        $reception->load(['boutique', 'fournisseur', 'bonCommande', 'utilisateur', 'lignes.produit']);
        return view('reapprovisionnement.receptions.show', compact('reception'));
    }

    /**
     * Show the form for editing the specified reception.
     */
    public function editReception(\App\Models\Reception $reception)
    {
        if ($reception->statut !== 'brouillon') {
            return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('error', 'Cette réception ne peut plus être modifiée.');
        }
        $bonsCommande = BonCommande::where('boutique_id', session('boutique_id'))
            ->whereIn('statut', ['envoye', 'recu_partiel'])
            ->with(['fournisseur', 'lignes.produit'])
            ->get();
        $produits = Produit::where('boutique_id', session('boutique_id'))
            ->where('actif', true)
            ->where('gerez_stock', true)
            ->get();

        return view('reapprovisionnement.receptions.edit', compact('reception', 'bonsCommande', 'produits'));
    }

    /**
     * Update the specified reception.
     */
    public function updateReception(Request $request, \App\Models\Reception $reception)
    {
        return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('success', 'Réception mise à jour avec succès.');
    }

    /**
     * Remove the specified reception.
     */
    public function destroyReception(\App\Models\Reception $reception)
    {
        if ($reception->statut !== 'brouillon') {
            return redirect()->route('reapprovisionnement.receptions.index')->with('error', 'Cette réception ne peut pas être supprimée.');
        }
        $reception->delete();
        return redirect()->route('reapprovisionnement.receptions.index')->with('success', 'Réception supprimée avec succès.');
    }

    /**
     * Valider la réception (mise à jour stock).
     */
    public function validerReception(\App\Models\Reception $reception)
    {
        return redirect()->route('reapprovisionnement.receptions.show', $reception)->with('success', 'Réception validée avec succès.');
    }
}