<?php

namespace App\Http\Controllers;

use App\Models\Caisse;
use App\Models\CaisseSession;
use App\Models\MouvementCaisse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MouvementCaisseController extends Controller
{
    public function index()
    {
        $mouvements = MouvementCaisse::with(['session.caisse', 'user'])
            ->whereHas('session.caisse', fn ($q) => $q->where('boutique_id', $this->boutiqueId()))
            ->latest('date_mouvement')
            ->latest('id')
            ->paginate(20);

        $caisse = null;

        return view('caisse.mouvements.index', compact('mouvements', 'caisse'));
    }

    public function create()
    {
        return view('caisse.mouvements.form', [
            'mouvement' => new MouvementCaisse(['date_mouvement' => now()]),
            'caisse' => null,
            'caisses' => $this->caissesOuvertes(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regules() + [
            'caisse_id' => ['required', Rule::exists('caisses', 'id')
                ->where('boutique_id', $this->boutiqueId())
                ->where('actif', true)],
        ]);

        DB::transaction(function () use ($data) {
            $session = CaisseSession::where('caisse_id', $data['caisse_id'])
                ->where('statut', 'ouverte')
                ->latest('date_ouverture')
                ->lockForUpdate()
                ->first();

            if (! $session) {
                throw ValidationException::withMessages([
                    'caisse_id' => "Cette caisse n'a pas de session ouverte.",
                ]);
            }

            unset($data['caisse_id']);

            MouvementCaisse::create($data + [
                'caisse_session_id' => $session->id,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('caisse.mouvements.index')->with('success', 'Mouvement enregistré.');
    }

    public function show(Request $request, MouvementCaisse $mouvement)
    {
        $this->verifierBoutique($mouvement);

        $caisse = $mouvement->session?->caisse;

        return view('caisse.show-mouvement', compact('caisse', 'mouvement'));
    }

    public function edit(MouvementCaisse $mouvement)
    {
        $this->verifierBoutique($mouvement);

        if (! $this->sessionOuverte($mouvement)) {
            return $this->refusSessionFermee();
        }

        return view('caisse.mouvements.form', [
            'mouvement' => $mouvement,
            'caisse' => $mouvement->session?->caisse,
            'caisses' => collect(), // Not needed for edit
        ]);
    }

    public function update(Request $request, MouvementCaisse $mouvement)
    {
        $this->verifierBoutique($mouvement);

        if (! $this->sessionOuverte($mouvement)) {
            return $this->refusSessionFermee();
        }

        $validated = $request->validate($this->regules());

        $mouvement->update($validated);

        return redirect()->route('caisse.mouvements.index')->with('success', 'Mouvement mis à jour.');
    }

    public function destroy(MouvementCaisse $mouvement)
    {
        $this->verifierBoutique($mouvement);

        if (! $this->sessionOuverte($mouvement)) {
            return $this->refusSessionFermee();
        }

        $mouvement->delete();

        return redirect()->route('caisse.mouvements.index')->with('success', 'Mouvement supprimé.');
    }

    private function regules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(MouvementCaisse::TYPES))],
            'montant' => ['required', 'numeric', 'min:1'],
            'libelle' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'date_mouvement' => ['required', 'date'],
        ];
    }

    private function boutiqueId(): ?int
    {
        $id = session('boutique_id') ?: auth()->user()?->boutique_id;

        // If still null, try to get first active boutique as fallback
        if (!$id) {
            $fallbackBoutique = \App\Models\Boutique::where('statut', 'actif')->first();
            $id = $fallbackBoutique?->id;
        }

        return $id ? (int) $id : null;
    }

    private function caissesOuvertes()
    {
        return Caisse::where('boutique_id', $this->boutiqueId())
            ->where('actif', true)
            ->whereHas('sessions', fn ($q) => $q->where('statut', 'ouverte'))
            ->orderBy('nom')
            ->get();
    }

    private function verifierBoutique(MouvementCaisse $mouvement): void
    {
        abort_unless($mouvement->session && (int) $mouvement->session->caisse->boutique_id === $this->boutiqueId(), 404);
    }

    private function sessionOuverte(MouvementCaisse $mouvement): bool
    {
        return $mouvement->session && $mouvement->session->statut === 'ouverte';
    }

    private function refusSessionFermee()
    {
        return redirect()->route('caisse.mouvements.index')
            ->with('error', 'La session de ce mouvement est fermée : il ne peut plus être modifié.');
    }
}