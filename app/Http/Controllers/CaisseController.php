<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caisse;
use App\Models\CaisseSession;
use App\Models\Vente;
use App\Models\Depense;
use App\Models\MouvementCaisse;
use App\Models\PaiementVente;

class CaisseController extends Controller
{
    /**
     * Display a listing of caisses.
     */

/**
 * Tableau de bord de la caisse.
 */
    public function index(Request $request)
    {
        $boutiqueId = session('boutique_id');


        // Récupérer les caisses actives de la boutique.
        $caisses = Caisse::query()
            ->with(['boutique', 'sessionActuelle.utilisateur'])
            ->where('boutique_id', $boutiqueId)
            ->where('actif', true)
            ->latest()
            ->get();

        // Récupérer la dernière session ouverte de la boutique.
        $session = CaisseSession::query()
            ->with(['caisse', 'utilisateur'])
            ->where('statut', 'ouverte')
            ->whereHas('caisse', function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->latest('date_ouverture')
            ->first();

        // Valeurs par défaut.
        $montantOuverture = 0;
        $totalEncaissements = 0;
        $totalDecaissements = 0;
        $montantTheorique = 0;
        $nombreEncaissements = 0;
        $nombreDecaissements = 0;

        $mouvements = collect();
        $historique = collect();

        if ($session) {

            // 1. Récupérer les paiements des ventes.
            $paiements = PaiementVente::query()
                ->with(['vente', 'utilisateur'])
                ->where('caisse_session_id', $session->id)
                ->orderByDesc('date_paiement')
                ->get();

            // 2. Récupérer les dépenses validées.
            $depenses = Depense::query()
                ->with('utilisateur')
                ->where('caisse_session_id', $session->id)
                ->where('statut', 'validee')
                ->orderByDesc('date_depense')
                ->get();

            // 3. Récupérer les dépôts et retraits manuels.
            $mouvementsManuels = MouvementCaisse::query()
                ->with('user')
                ->where('caisse_session_id', $session->id)
                ->orderByDesc('date_mouvement')
                ->get();

            // 4. Calculer les totaux.
            $montantOuverture = (float) $session->montant_ouverture;

            $totalPaiements = (float) $paiements->sum('montant');
            $totalDepenses = (float) $depenses->sum('montant');

            $totalDepots = (float) $mouvementsManuels
                ->where('type', 'depot')
                ->sum('montant');

            $totalRetraits = (float) $mouvementsManuels
                ->where('type', 'retrait')
                ->sum('montant');

            // Total des entrées.
            $totalEncaissements = $totalPaiements + $totalDepots;

            // Total des sorties.
            $totalDecaissements = $totalDepenses + $totalRetraits;

            $nombreEncaissements = $paiements->count()
                + $mouvementsManuels->where('type', 'depot')->count();

            $nombreDecaissements = $depenses->count()
                + $mouvementsManuels->where('type', 'retrait')->count();

            // 5. Calculer le solde théorique.
            $montantTheorique = $montantOuverture
                + $totalEncaissements
                - $totalDecaissements;

            // 6. Transformer les paiements en mouvements affichables.
            $mouvementsPaiements = $paiements->map(function ($paiement) {
                return [
                    'date' => $paiement->date_paiement,
                    'type' => 'Encaissement',
                    'mode_paiement' => $paiement->mode,
                    'libelle' => 'Paiement vente #' . ($paiement->vente?->numero ?? 'N/A'),
                    'reference' => $paiement->reference,
                    'montant' => (float) $paiement->montant,
                    'utilisateur' => $paiement->utilisateur?->name ?? 'N/A',
                ];
            });

            // 7. Transformer les dépenses en mouvements affichables.
            $mouvementsDepenses = $depenses->map(function ($depense) {
                return [
                    'date' => $depense->date_depense,
                    'type' => 'Décaissement',
                    'mode_paiement' => $depense->mode_paiement,
                    'libelle' => $depense->libelle,
                    'reference' => $depense->reference,
                    'montant' => -(float) $depense->montant,
                    'utilisateur' => $depense->utilisateur?->name ?? 'N/A',
                ];
            });

            // 8. Transformer les dépôts et retraits manuels.
            $mouvementsManuelsFormates = $mouvementsManuels->map(function ($mouvement) {
                $estDepot = $mouvement->type === 'depot';

                return [
                    'date' => $mouvement->date_mouvement,
                    'type' => $estDepot ? 'Dépôt' : 'Retrait',
                    'mode_paiement' => 'Manuel',
                    'libelle' => $mouvement->libelle,
                    'reference' => $mouvement->reference,
                    'montant' => $estDepot
                        ? (float) $mouvement->montant
                        : -(float) $mouvement->montant,
                    'utilisateur' => $mouvement->user?->name ?? 'N/A',
                ];
            });

            // 9. Regrouper et trier tous les mouvements.
            $mouvements = $mouvementsPaiements
                ->merge($mouvementsDepenses)
                ->merge($mouvementsManuelsFormates)
                ->sortByDesc('date')
                ->values();
        }

        // Historique des dernières sessions.
        $historique = CaisseSession::query()
            ->with(['caisse', 'utilisateur'])
            ->whereHas('caisse', function ($query) use ($boutiqueId) {
                $query->where('boutique_id', $boutiqueId);
            })
            ->latest('date_ouverture')
            ->limit(10)
            ->get();

        return view('caisse.index', compact(
            'caisses',
            'session',
            'montantOuverture',
            'totalEncaissements',
            'totalDecaissements',
            'montantTheorique',
            'nombreEncaissements',
            'nombreDecaissements',
            'mouvements',
            'historique'
        ));
    }



    /**
     * Show the form for creating a new caisse.
     */
    public function create()
    {
        return view('caisse.create');
    }

   public function store(Request $request)
{
    // Récupérer la boutique actuellement sélectionnée.
    $boutiqueId = session('boutique_id');

    // Vérifier qu'une boutique est bien sélectionnée.
    if (!$boutiqueId) {
        return redirect()->route('caisse.index')
            ->with('error', 'Veuillez sélectionner une boutique avant de créer une caisse.');
    }

    // Vérifier que la boutique existe et qu'elle est active.
    $boutiqueExiste = \App\Models\Boutique::where('id', $boutiqueId)
        ->where('statut', 'actif')
        ->exists();

    if (!$boutiqueExiste) {
        return redirect()->route('caisse.index')
            ->with('error', 'La boutique sélectionnée est introuvable ou inactive.');
    }

    // Valider uniquement les informations de la caisse.
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'code' => 'nullable|string|max:50',
        'type' => 'required|in:principale,secondaire,mobile',
        'solde_initial' => 'nullable|numeric|min:0',
        'devise' => 'required|string|size:3',
        'actif' => 'nullable|boolean',
    ]);

    // Associer automatiquement la caisse à la boutique active.
    $validated['boutique_id'] = $boutiqueId;

    // Définir les valeurs par défaut.
    $validated['solde_initial'] = $validated['solde_initial'] ?? 0;
    $validated['actif'] = $request->boolean('actif');

    // Créer la caisse.
    Caisse::create($validated);

    return redirect()->route('caisse.index')
        ->with('success', 'Caisse créée avec succès.');
}

    /**
     * Display the specified caisse.
     */
    public function show(Caisse $caisse)
    {
        $caisse->load(['boutique', 'sessionActuelle.utilisateur', 'sessions.utilisateur']);
        return view('caisse.show', compact('caisse'));
    }

    /**
     * Show the form for editing the specified caisse.
     */
    public function edit(Caisse $caisse)
    {
        return view('caisse.edit', compact('caisse'));
    }

    /**
     * Update the specified caisse.
     */
    public function update(Request $request, Caisse $caisse)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'type' => 'required|in:principale,secondaire,mobile',
            'solde_initial' => 'nullable|numeric|min:0',
            'devise' => 'required|string|size:3',
            'actif' => 'boolean',
        ]);

        $caisse->update($validated);

        return redirect()->route('caisse.show', $caisse)->with('success', 'Caisse mise à jour avec succès.');
    }

    /**
     * Remove the specified caisse.
     */
    public function destroy(Caisse $caisse)
    {
        $caisse->delete();
        return redirect()->route('caisse.index')->with('success', 'Caisse supprimée avec succès.');
    }

    /**
     * Open cash register session.
     */
    public function ouvrir(Caisse $caisse)
    {
        // Vérifier qu'il n'y a pas déjà une session ouverte
        $sessionOuverte = $caisse->sessions()->where('statut', 'ouverte')->first();
        if ($sessionOuverte) {
            return redirect()->route('caisse.show', $caisse)->with('error', 'Une session est déjà ouverte pour cette caisse.');
        }

        return view('caisse.ouvrir', compact('caisse'));
    }

    /**
     * Store opening session.
     */
    public function storeOuverture(Request $request, Caisse $caisse)
    {
        $validated = $request->validate([
            'montant_ouverture' => 'required|numeric|min:0',
            'observations' => 'nullable|string',
        ]);

        // Vérifier qu'il n'y a pas déjà une session ouverte
        $sessionOuverte = $caisse->sessions()->where('statut', 'ouverte')->first();
        if ($sessionOuverte) {
            return redirect()->route('caisse.show', $caisse)->with('error', 'Une session est déjà ouverte pour cette caisse.');
        }

        CaisseSession::create([
            'caisse_id' => $caisse->id,
            'user_id' => auth()->id(),
            'montant_ouverture' => $validated['montant_ouverture'],
            'date_ouverture' => now(),
            'statut' => 'ouverte',
            'observations' => $validated['observations'] ?? null,
        ]);

        return redirect()->route('caisse.show', $caisse)->with('success', 'Caisse ouverte avec succès.');
    }

    /**
     * Close cash register session.
     */
    public function fermer(Caisse $caisse)
    {
        $session = $caisse->sessions()->where('statut', 'ouverte')->first();
        if (!$session) {
            return redirect()->route('caisse.show', $caisse)->with('error', 'Aucune session ouverte pour cette caisse.');
        }

        // Calculer le montant théorique
        $ventes = Vente::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();
        $paiements = PaiementVente::where('caisse_session_id', $session->id)->get();
        $depenses = Depense::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();

        $totalVentes = $ventes->sum('total_ttc');
        $totalPaiements = $paiements->sum('montant');
        $totalDepenses = $depenses->sum('montant');

        $montantTheorique = $session->montant_ouverture + $totalPaiements - $totalDepenses;

        return view('caisse.fermer', compact('caisse', 'session', 'montantTheorique'));
    }

    /**
     * Store closing session.
     */
    public function storeFermeture(Request $request, Caisse $caisse)
    {
        $validated = $request->validate([
            'montant_fermeture' => 'required|numeric|min:0',
            'observations' => 'nullable|string',
        ]);

        $session = $caisse->sessions()->where('statut', 'ouverte')->first();
        if (!$session) {
            return redirect()->route('caisse.show', $caisse)->with('error', 'Aucune session ouverte pour cette caisse.');
        }

        // Calculer le montant théorique
        $ventes = Vente::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();
        $paiements = PaiementVente::where('caisse_session_id', $session->id)->get();
        $depenses = Depense::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();

        $totalVentes = $ventes->sum('total_ttc');
        $totalPaiements = $paiements->sum('montant');
        $totalDepenses = $depenses->sum('montant');

        $montantTheorique = $session->montant_ouverture + $totalPaiements - $totalDepenses;
        $ecart = $validated['montant_fermeture'] - $montantTheorique;

        $session->update([
            'montant_fermeture' => $validated['montant_fermeture'],
            'date_fermeture' => now(),
            'statut' => 'fermee',
            'ecart' => $ecart,
            'observations' => $validated['observations'] ?? $session->observations,
        ]);

        return redirect()->route('caisse.show', $caisse)->with('success', 'Caisse fermée avec succès.');
    }

    /**
     * Cash register movements.
     * Works with the currently active session (no caisse parameter in route).
     */
    public function mouvements(Request $request)
{
    // Récupérer la session ouverte de la boutique active
    $session = CaisseSession::where('statut', 'ouverte')
        ->whereHas('caisse', function ($q) {
            $q->where('boutique_id', session('boutique_id'));
        })
        ->latest('date_ouverture')
        ->first();

    $caisse = $session ? $session->caisse : null;

    $mouvements = collect();

    if ($session) {

        // Récupérer uniquement les paiements réellement encaissés
        $paiements = PaiementVente::where('caisse_session_id', $session->id)
            ->with(['vente', 'utilisateur'])
            ->get()
            ->map(function ($p) {
                return [
                    'date' => $p->date_paiement,
                    'type' => 'Paiement',
                    'mode_paiement' => $p->mode,
                    'libelle' => 'Paiement vente #' . ($p->vente->numero ?? 'N/A'),
                    'reference' => $p->reference,
                    'montant' => $p->montant,
                    'utilisateur' => $p->utilisateur?->name ?? 'N/A',
                ];
            });

        // Récupérer les dépenses validées
        $depenses = Depense::where('caisse_session_id', $session->id)
            ->where('statut', 'validee')
            ->with('user')
            ->get()
            ->map(function ($d) {
                return [
                    'date' => $d->date_depense,
                    'type' => 'Dépense',
                    'mode_paiement' => $d->mode_paiement,
                    'libelle' => $d->libelle,
                    'reference' => $d->reference,
                    'montant' => -$d->montant,
                    'utilisateur' => $d->user?->name ?? 'N/A',
                ];
            });

        // Fusionner et trier les mouvements chronologiquement
        $mouvements = $paiements
            ->merge($depenses)
            ->sortBy('date')
            ->values();
    }

    return view('caisse.mouvements', compact(
        'caisse',
        'session',
        'mouvements'
    ));
}

    /**
     * Daily cash register report.
     */
    public function rapportJournalier(Request $request)
{
    $date = $request->date
        ? \Carbon\Carbon::parse($request->date)
        : now();

    $caisses = Caisse::with([
        'boutique',
        'sessions' => function ($q) use ($date) {
            $q->whereDate('date_ouverture', $date);
        }
    ])
        ->where('boutique_id', session('boutique_id'))
        ->get();

    $selectedCaisseId = $request->caisse_id;

    $caisse = null;
    $session = null;

    $totalEncaissements = 0;
    $totalDecaissements = 0;
    $montantTheorique = 0;
    $ecart = 0;

    $detailParMode = [];
    $detailParType = [];
    $mouvements = collect();

    if ($selectedCaisseId) {
        $caisse = Caisse::where('boutique_id', session('boutique_id'))
            ->find($selectedCaisseId);
    } elseif ($caisses->count() > 0) {
        $caisse = $caisses->first();
    }

    if ($caisse) {
        $session = $caisse->sessions->first();

        if ($session) {

            // Récupérer les paiements réellement encaissés
            $paiements = PaiementVente::where(
                'caisse_session_id',
                $session->id
            )
                ->with(['vente', 'utilisateur'])
                ->get();

            // Récupérer les dépenses validées
            $depenses = Depense::where('caisse_session_id', $session->id)
                ->where('statut', 'validee')
                ->with('user')
                ->get();

            // Traiter les paiements
            foreach ($paiements as $p) {
                $montant = (float) $p->montant;

                $mouvements->push([
                    'date' => $p->date_paiement,
                    'type' => 'Paiement',
                    'mode_paiement' => $p->mode,
                    'libelle' => 'Paiement vente #' . ($p->vente->numero ?? 'N/A'),
                    'reference' => $p->reference,
                    'montant' => $montant,
                    'utilisateur' => $p->utilisateur?->name ?? 'N/A',
                ]);

                $totalEncaissements += $montant;

                $mode = $p->mode ?? 'Non précisé';

                if (!isset($detailParMode[$mode])) {
                    $detailParMode[$mode] = [
                        'encaissements' => 0,
                        'decaissements' => 0,
                        'net' => 0,
                    ];
                }

                $detailParMode[$mode]['encaissements'] += $montant;
                $detailParMode[$mode]['net'] += $montant;

                $type = 'Paiement';

                if (!isset($detailParType[$type])) {
                    $detailParType[$type] = [
                        'count' => 0,
                        'montant' => 0,
                    ];
                }

                $detailParType[$type]['count']++;
                $detailParType[$type]['montant'] += $montant;
            }

            // Traiter les dépenses
            foreach ($depenses as $d) {
                $montant = (float) $d->montant;
                $montantNegatif = -$montant;

                $mouvements->push([
                    'date' => $d->date_depense,
                    'type' => 'Dépense',
                    'mode_paiement' => $d->mode_paiement,
                    'libelle' => $d->libelle,
                    'reference' => $d->reference,
                    'montant' => $montantNegatif,
                    'utilisateur' => $d->user?->name ?? 'N/A',
                ]);

                $totalDecaissements += $montant;

                $mode = $d->mode_paiement ?? 'Non précisé';

                if (!isset($detailParMode[$mode])) {
                    $detailParMode[$mode] = [
                        'encaissements' => 0,
                        'decaissements' => 0,
                        'net' => 0,
                    ];
                }

                $detailParMode[$mode]['decaissements'] += $montant;
                $detailParMode[$mode]['net'] += $montantNegatif;

                $type = 'Dépense';

                if (!isset($detailParType[$type])) {
                    $detailParType[$type] = [
                        'count' => 0,
                        'montant' => 0,
                    ];
                }

                $detailParType[$type]['count']++;
                $detailParType[$type]['montant'] += $montantNegatif;
            }

            // Trier les mouvements par date
            $mouvements = $mouvements
                ->sortBy('date')
                ->values();

            // Calculer le solde théorique
            $montantTheorique = (float) $session->montant_ouverture
                + $totalEncaissements
                - $totalDecaissements;

            // Calculer l'écart après fermeture
            $ecart = $session->montant_fermeture !== null
                ? (float) $session->montant_fermeture - $montantTheorique
                : 0;
        }
    }

    return view('caisse.rapport-journalier', compact(
        'caisses',
        'date',
        'caisse',
        'session',
        'totalEncaissements',
        'totalDecaissements',
        'montantTheorique',
        'ecart',
        'detailParMode',
        'detailParType',
        'mouvements'
    ));
}

    /**
     * Create movement (income/expense).
     * Works with the currently active session (no caisse parameter in route).
     * Displays form even without open session, with message and list of open caisses.
     */
    public function createMouvement(Request $request)
    {
        $session = CaisseSession::where('statut', 'ouverte')
            ->whereHas('caisse', function ($q) {
                $q->where('boutique_id', session('boutique_id'));
            })
            ->first();

        $caissesOuvertes = Caisse::where('actif', true)
            ->whereHas('sessions', function ($q) {
                $q->where('statut', 'ouverte');
            })
            ->get();

        if (!$session) {
            return view('caisse.create-mouvement', [
                'caisse' => null,
                'session' => null,
                'noSessionMessage' => 'Aucune session ouverte. Sélectionnez une caisse ci-dessous pour créer un mouvement.',
                'caissesOuvertes' => $caissesOuvertes,
            ]);
        }

        $caisse = $session->caisse;

        return view('caisse.create-mouvement', compact('caisse', 'session'));
    }

    /**
     * Store movement.
     */
    public function storeMouvement(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:Vente,Paiement,Retrait,Depot,Autre',
            'libelle' => 'required|string|max:255',
            'reference' => 'nullable|string|max:255',
            'montant' => 'required|numeric|min:1',
            'date_mouvement' => 'required|date',
            'caisse_id' => 'required|exists:caisses,id',
        ]);

        $caisse = Caisse::find($validated['caisse_id']);

        // Vérifier que la caisse a une session ouverte
        $session = $caisse->sessions()->where('statut', 'ouverte')->first();
        if (!$session) {
            return back()->with('error', 'Impossible d\'enregistrer un mouvement : la caisse "' . $caisse->nom . '" n\'a pas de session ouverte. Ouvrez une session d\'abord.');
        }

        CaisseSession::create([
            'caisse_id' => $caisse->id,
            'user_id' => auth()->id(),
            'montant_ouverture' => 0,
            'date_ouverture' => now(),
            'statut' => 'ouverte',
            'observations' => "Mouvement: {$validated['type']} - {$validated['libelle']}",
        ]);

        // Enregistrer le mouvement selon le type
        if ($validated['type'] === 'Vente') {
            Vente::create([
                'caisse_session_id' => null, // will be set if linked
                'numero' => $validated['reference'] ?? 'MANUELLE',
                'date_vente' => $validated['date_mouvement'],
                'client_id' => null,
                'mode_paiement' => $validated['mode_paiement'],
                'statut' => 'validee',
                'total_ht' => $validated['montant'],
                'total_tva' => 0,
                'total_ttc' => $validated['montant'],
            ]);
        } elseif ($validated['type'] === 'Paiement') {
            // Paiement fournisseur - enregistrer comme dépense ou mouvement spécifique
            Depense::create([
                'caisse_session_id' => null,
                'mode_paiement' => $validated['mode_paiement'],
                'libelle' => $validated['libelle'],
                'reference' => $validated['reference'],
                'montant' => $validated['montant'],
                'statut' => 'validee',
            ]);
        }

        return redirect()->route('caisse.mouvements')->with('success', 'Mouvement enregistré avec succès.');
    }

    /**
     * Show movement.
     */
    public function showMouvement($mouvement)
    {
        // Récupérer la caisse depuis le mouvement
        $caisse = null;
        $session = null;

        if ($mouvement) {
            // Essayer de trouver la session associée
            $session = \App\Models\CaisseSession::where('id', $mouvement->caisse_session_id ?? null)->first();

            if ($session) {
                $caisse = $session->caisse;
            } else {
                // Fallback: chercher dans les mouvements précédents
                $caisse = \App\Models\Caisse::first();
            }
        }

        return view('caisse.show-mouvement', compact('caisse', 'mouvement'));
    }

    /**
     * Edit movement.
     */
    public function editMouvement($mouvement)
    {
        // Récupérer la caisse depuis le mouvement
        $caisse = null;
        $session = null;

        if ($mouvement) {
            $session = \App\Models\CaisseSession::where('id', $mouvement->caisse_session_id ?? null)->first();

            if ($session) {
                $caisse = $session->caisse;
            } else {
                $caisse = \App\Models\Caisse::first();
            }
        }

        return view('caisse.edit-mouvement', compact('caisse', 'mouvement'));
    }

    /**
     * Update movement.
     */
    public function updateMouvement(Request $request)
    {
        $validated = $request->validate([
            'type' => 'sometimes|required|in:Vente,Paiement,Retrait,Depot,Autre',
            'libelle' => 'sometimes|required|string|max:255',
            'reference' => 'nullable|string|max:255',
            'montant' => 'sometimes|required|numeric|min:1',
            'date_mouvement' => 'sometimes|required|date',
        ]);

        // TODO: Implement actual update logic
        return redirect()->route('caisse.mouvements')->with('success', 'Mouvement mis à jour.');
    }

    /**
     * Destroy movement.
     */
    public function destroyMouvement(Request $request)
    {
        // TODO: Implement actual destroy logic
        return redirect()->route('caisse.mouvements')->with('success', 'Mouvement supprimé.');
    }
}
