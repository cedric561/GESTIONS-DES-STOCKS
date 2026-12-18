<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caisse;
use App\Models\CaisseSession;
use Illuminate\Validation\Rule;

class SessionCaisseController extends Controller
{
    /**
     * Display a listing of cash register sessions.
     */
    public function index(Request $request)
{
    $boutiqueId = session('boutique_id');

    if (!$boutiqueId) {
        return redirect()->route('caisse.index')
            ->with('error', 'Veuillez sélectionner une boutique.');
    }

    // Caisses de la boutique active
    $caisses = Caisse::query()
        ->where('boutique_id', $boutiqueId)
        ->latest()
        ->get();

    // Sessions appartenant uniquement à la boutique active
    $sessions = CaisseSession::query()
        ->with(['caisse', 'utilisateur', 'mouvements'])
        ->whereHas('caisse', function ($query) use ($boutiqueId) {
            $query->where('boutique_id', $boutiqueId);
        })
        ->when($request->filled('caisse_id'), function ($query) use ($request) {
            $query->where('caisse_id', $request->caisse_id);
        })
        ->when($request->filled('statut'), function ($query) use ($request) {
            $query->where('statut', $request->statut);
        })
        ->when($request->filled('date_debut'), function ($query) use ($request) {
            $query->whereDate('date_ouverture', '>=', $request->date_debut);
        })
        ->when($request->filled('date_fin'), function ($query) use ($request) {
            $query->whereDate('date_ouverture', '<=', $request->date_fin);
        })
        ->latest('date_ouverture')
        ->paginate(15)
        ->withQueryString();

    return view('sessions-caisse.index', compact('sessions', 'caisses'));
}

    /**
     * Show the form for creating a new session (select caisse).
     */
   public function create()
{
    $boutiqueId = session('boutique_id');

    if (!$boutiqueId) {
        return redirect()->route('caisse.index')
            ->with('error', 'Veuillez sélectionner une boutique.');
    }

    $caisses = Caisse::query()
        ->where('boutique_id', $boutiqueId)
        ->where('actif', true)
        ->whereDoesntHave('sessions', function ($query) {
            $query->where('statut', 'ouverte');
        })
        ->orderBy('nom')
        ->get();

    return view('sessions-caisse.create', compact('caisses'));
}

    /**
     * Store a newly created session (open caisse).
     */
  public function store(Request $request)
{
    $boutiqueId = session('boutique_id');

    if (!$boutiqueId) {
        return redirect()->route('caisse.index')
            ->with('error', 'Veuillez sélectionner une boutique.');
    }

    $validated = $request->validate([
        'caisse_id' => [
            'required',
            Rule::exists('caisses', 'id')
                ->where('boutique_id', $boutiqueId)
                ->where('actif', true),
        ],
        'montant_ouverture' => 'required|numeric|min:0',
        'observations' => 'nullable|string',
    ]);

    $caisse = Caisse::where('boutique_id', $boutiqueId)
        ->findOrFail($validated['caisse_id']);

    $sessionOuverte = $caisse->sessions()
        ->where('statut', 'ouverte')
        ->exists();

    if ($sessionOuverte) {
        return back()
            ->with('error', 'Une session est déjà ouverte pour cette caisse.')
            ->withInput();
    }

    CaisseSession::create([
        'caisse_id' => $caisse->id,
        'user_id' => auth()->id(),
        'montant_ouverture' => $validated['montant_ouverture'],
        'date_ouverture' => now(),
        'statut' => 'ouverte',
        'observations' => $validated['observations'] ?? null,
    ]);

    return redirect()->route('caisse.show', $caisse)
        ->with('success', 'Caisse ouverte avec succès.');
}

    /**
     * Display the specified session.
     */
    public function show(CaisseSession $session)
    {
        $session->load(['caisse', 'utilisateur', 'mouvements.modePaiement']);
        return view('sessions-caisse.show', compact('session'));
    }

    /**
     * Show form to close a session.
     */
    public function fermer(CaisseSession $session)
    {
        if ($session->statut === 'fermee') {
            return back()->with('error', 'Cette session est déjà fermée.');
        }
        return view('sessions-caisse.fermer', compact('session'));
    }

    /**
     * Force close session.
     */
    public function forceFermer(Request $request, CaisseSession $session)
    {
        // TODO: Validate and force close
        return redirect()->route('sessions-caisse.show', $session)->with('success', 'Session fermée de force.');
    }

    /**
     * Cloturer session (alternative close method).
     */
    public function cloturer(CaisseSession $session)
    {
        if ($session->statut === 'fermee') {
            return back()->with('error', 'Cette session est déjà fermée.');
        }

        // Calculer le montant théorique
        $ventes = \App\Models\Vente::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();
        $paiements = \App\Models\PaiementVente::where('caisse_session_id', $session->id)->get();
        $depenses = \App\Models\Depense::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();

        $totalPaiements = $paiements->sum('montant');
        $totalDepenses = $depenses->sum('montant');

        $montantTheorique = $session->montant_ouverture + $totalPaiements - $totalDepenses;

        return view('sessions-caisse.cloturer', compact('session', 'montantTheorique'));
    }

    /**
     * Store cloture.
     */
    public function storeCloture(Request $request, CaisseSession $session)
    {
        $validated = $request->validate([
            'montant_fermeture' => 'required|numeric|min:0',
            'observations' => 'nullable|string',
        ]);

        if ($session->statut === 'fermee') {
            return back()->with('error', 'Cette session est déjà fermée.');
        }

        // Calculer le montant théorique
        $ventes = \App\Models\Vente::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();
        $paiements = \App\Models\PaiementVente::where('caisse_session_id', $session->id)->get();
        $depenses = \App\Models\Depense::where('caisse_session_id', $session->id)->where('statut', 'validee')->get();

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

        return redirect()->route('sessions-caisse.show', $session)->with('success', 'Session clôturée avec succès.');
    }
}
