<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SessionCaisse;

class SessionCaisseController extends Controller
{
    /**
     * Display a listing of cash register sessions.
     */
    public function index(Request $request)
    {
        $sessions = SessionCaisse::query()
            ->with(['caisse', 'utilisateur', 'mouvements'])
            ->when($request->caisse_id, fn($q) => $q->where('caisse_id', $request->caisse_id))
            ->when($request->statut, fn($q) => $q->where('statut', $request->statut))
            ->when($request->date_debut, fn($q) => $q->whereDate('date_ouverture', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_ouverture', '<=', $request->date_fin))
            ->latest('date_ouverture')
            ->paginate(15)
            ->withQueryString();

        return view('sessions-caisse.index', compact('sessions'));
    }

    /**
     * Display the specified session.
     */
    public function show(SessionCaisse $sessionCaisse)
    {
        $sessionCaisse->load(['caisse', 'utilisateur', 'mouvements.modePaiement']);
        return view('sessions-caisse.show', compact('sessionCaisse'));
    }

    /**
     * Close a session (admin override).
     */
    public function fermer(SessionCaisse $sessionCaisse)
    {
        if ($sessionCaisse->statut === 'fermee') {
            return back()->with('error', 'Cette session est déjà fermée.');
        }
        return view('sessions-caisse.fermer', compact('sessionCaisse'));
    }

    /**
     * Force close session.
     */
    public function forceFermer(Request $request, SessionCaisse $sessionCaisse)
    {
        // TODO: Validate and force close
        return redirect()->route('sessions-caisse.show', $sessionCaisse)->with('success', 'Session fermée de force.');
    }
}