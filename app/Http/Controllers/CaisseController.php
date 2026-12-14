<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caisse;
use App\Models\CaisseSession;
use App\Models\Vente;
use App\Models\Depense;
use App\Models\PaiementVente;

class CaisseController extends Controller
{
    /**
     * Display a listing of caisses.
     */
    public function index(Request $request)
    {
        $caisses = Caisse::query()
            ->with(['boutique', 'sessionActuelle'])
            ->when($request->boutique_id, fn($q) => $q->where('boutique_id', $request->boutique_id))
            ->when($request->actif !== null, fn($q) => $q->where('actif', $request->actif))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('caisse.index', compact('caisses'));
    }

    /**
     * Show the form for creating a new caisse.
     */
    public function create()
    {
        return view('caisse.create');
    }

    /**
     * Store a newly created caisse.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'boutique_id' => 'required|exists:boutiques,id',
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'type' => 'required|in:principale,secondaire,mobile',
            'solde_initial' => 'nullable|numeric|min:0',
            'devise' => 'required|string|size:3',
            'actif' => 'boolean',
        ]);

        Caisse::create($validated);

        return redirect()->route('caisse.index')->with('success', 'Caisse créée avec succès.');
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
        // Get the active session for the current boutique
        $session = CaisseSession::where('statut', 'ouverte')
            ->whereHas('caisse', function ($q) {
                $q->where('boutique_id', session('boutique_id'));
            })
            ->first();

        $caisse = $session ? $session->caisse : null;

        $mouvements = collect();
        if ($session) {
            $ventes = Vente::where('caisse_session_id', $session->id)
                ->where('statut', 'validee')
                ->with('client')
                ->get()
                ->map(function ($v) {
                    return [
                        'date' => $v->date_vente,
                        'type' => 'Vente',
                        'mode_paiement' => $v->mode_paiement,
                        'libelle' => 'Vente #' . $v->numero,
                        'reference' => $v->numero,
                        'montant' => $v->total_ttc,
                        'utilisateur' => $v->user?->name ?? 'N/A',
                    ];
                });

            $paiements = PaiementVente::where('caisse_session_id', $session->id)
                ->with('vente')
                ->get()
                ->map(function ($p) {
                    return [
                        'date' => $p->date_paiement,
                        'type' => 'Paiement',
                        'mode_paiement' => $p->mode,
                        'libelle' => 'Paiement vente #' . ($p->vente->numero ?? 'N/A'),
                        'reference' => $p->reference,
                        'montant' => $p->montant,
                        'utilisateur' => $p->user->name ?? 'N/A',
                    ];
                });

            $depenses = Depense::where('caisse_session_id', $session->id)
                ->where('statut', 'validee')
                ->get()
                ->map(function ($d) {
                    return [
                        'date' => $d->date_depense,
                        'type' => 'Dépense',
                        'mode_paiement' => $d->mode_paiement,
                        'libelle' => $d->libelle,
                        'reference' => $d->reference,
                        'montant' => -$d->montant,
                        'utilisateur' => $d->user->name ?? 'N/A',
                    ];
                });

            $mouvements = $ventes->merge($paiements)->merge($depenses)->sortBy('date');
        }

        return view('caisse.mouvements', compact('caisse', 'session', 'mouvements'));
    }

    /**
     * Daily cash register report.
     */
    public function rapportJournalier(Request $request)
    {
        $date = $request->date ? \Carbon\Carbon::parse($request->date) : now();

        $caisses = Caisse::with(['boutique', 'sessions' => function ($q) use ($date) {
            $q->whereDate('date_ouverture', $date);
        }])->where('boutique_id', session('boutique_id'))->get();

        // Select the caisse to display (first one or selected via query param)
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
            $session = $caisse->sessions->first(); // Only one per date due to query

            if ($session) {
                $ventes = Vente::where('caisse_session_id', $session->id)
                    ->where('statut', 'validee')
                    ->with('client')
                    ->get();

                $paiements = PaiementVente::where('caisse_session_id', $session->id)
                    ->with('vente')
                    ->get();

                $depenses = Depense::where('caisse_session_id', $session->id)
                    ->where('statut', 'validee')
                    ->get();

                $mouvements = collect();
                $totalEncaissements = 0;
                $totalDecaissements = 0;
                $detailParMode = [];
                $detailParType = [];

                // Process ventes
                foreach ($ventes as $v) {
                    $montant = $v->total_ttc;
                    $mouvements->push([
                        'date' => $v->date_vente,
                        'type' => 'Vente',
                        'mode_paiement' => $v->mode_paiement,
                        'libelle' => 'Vente #' . $v->numero,
                        'reference' => $v->numero,
                        'montant' => $montant,
                        'utilisateur' => $v->user?->name ?? 'N/A',
                    ]);
                    $totalEncaissements += $montant;

                    // Par mode
                    $mode = $v->mode_paiement;
                    if (!isset($detailParMode[$mode])) {
                        $detailParMode[$mode] = ['encaissements' => 0, 'decaissements' => 0, 'net' => 0];
                    }
                    $detailParMode[$mode]['encaissements'] += $montant;
                    $detailParMode[$mode]['net'] += $montant;

                    // Par type
                    $type = 'Vente';
                    if (!isset($detailParType[$type])) {
                        $detailParType[$type] = ['count' => 0, 'montant' => 0];
                    }
                    $detailParType[$type]['count']++;
                    $detailParType[$type]['montant'] += $montant;
                }

                // Process paiements
                foreach ($paiements as $p) {
                    $montant = $p->montant;
                    $mouvements->push([
                        'date' => $p->date_paiement,
                        'type' => 'Paiement',
                        'mode_paiement' => $p->mode,
                        'libelle' => 'Paiement vente #' . ($p->vente->numero ?? 'N/A'),
                        'reference' => $p->reference,
                        'montant' => $montant,
                        'utilisateur' => $p->user->name ?? 'N/A',
                    ]);
                    $totalEncaissements += $montant;

                    // Par mode
                    $mode = $p->mode;
                    if (!isset($detailParMode[$mode])) {
                        $detailParMode[$mode] = ['encaissements' => 0, 'decaissements' => 0, 'net' => 0];
                    }
                    $detailParMode[$mode]['encaissements'] += $montant;
                    $detailParMode[$mode]['net'] += $montant;

                    // Par type
                    $type = 'Paiement';
                    if (!isset($detailParType[$type])) {
                        $detailParType[$type] = ['count' => 0, 'montant' => 0];
                    }
                    $detailParType[$type]['count']++;
                    $detailParType[$type]['montant'] += $montant;
                }

                // Process depenses
                foreach ($depenses as $d) {
                    $montant = -$d->montant;
                    $mouvements->push([
                        'date' => $d->date_depense,
                        'type' => 'Dépense',
                        'mode_paiement' => $d->mode_paiement,
                        'libelle' => $d->libelle,
                        'reference' => $d->reference,
                        'montant' => $montant,
                        'utilisateur' => $d->user->name ?? 'N/A',
                    ]);
                    $totalDecaissements += $d->montant;

                    // Par mode
                    $mode = $d->mode_paiement;
                    if (!isset($detailParMode[$mode])) {
                        $detailParMode[$mode] = ['encaissements' => 0, 'decaissements' => 0, 'net' => 0];
                    }
                    $detailParMode[$mode]['decaissements'] += $d->montant;
                    $detailParMode[$mode]['net'] += $montant;

                    // Par type
                    $type = 'Dépense';
                    if (!isset($detailParType[$type])) {
                        $detailParType[$type] = ['count' => 0, 'montant' => 0];
                    }
                    $detailParType[$type]['count']++;
                    $detailParType[$type]['montant'] += $montant;
                }

                $mouvements = $mouvements->sortBy('date');
                $montantTheorique = $session->montant_ouverture + $totalEncaissements - $totalDecaissements;
                $ecart = $session->montant_fermeture !== null ? $session->montant_fermeture - $montantTheorique : 0;
            }
        }

        return view('caisse.rapport-journalier', compact('caisses', 'date', 'caisse', 'session',
            'totalEncaissements', 'totalDecaissements', 'montantTheorique', 'ecart',
            'detailParMode', 'detailParType', 'mouvements'));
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