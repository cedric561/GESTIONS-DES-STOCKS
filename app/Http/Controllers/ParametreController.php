<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Boutique;
use App\Models\Entreprise;
use App\Models\Tva;

class ParametreController extends Controller
{
    /**
     * Get the current boutique ID from session, user, or first boutique.
     */
    protected function getCurrentBoutiqueId(): ?int
    {
        // Priority: session > authenticated user > first active boutique
        if (session('boutique_id')) {
            return (int) session('boutique_id');
        }

        if (auth()->check() && auth()->user()->boutique_id) {
            return (int) auth()->user()->boutique_id;
        }

        return Boutique::where('statut', 'actif')->value('id');
    }

    /**
     * Display the settings dashboard.
     */
    public function index()
    {
        return view('parametres.index');
    }

    /**
     * General settings.
     */
    public function general()
    {
        return view('parametres.general');
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request)
    {
        return back()->with('success', 'Paramètres généraux mis à jour.');
    }

    /**
     * Enterprise settings.
     */
    public function entreprise()
    {
        $entreprise = Entreprise::first();
        return view('parametres.entreprise', compact('entreprise'));
    }

    /**
     * Update enterprise settings.
     */
    public function updateEntreprise(Request $request)
    {
        return back()->with('success', 'Paramètres entreprise mis à jour.');
    }

    /**
     * Boutique settings.
     */
    public function boutique()
    {
        $boutiques = Boutique::where('statut', 'actif')->get();
        return view('parametres.boutique', compact('boutiques'));
    }

    /**
     * Update boutique settings.
     */
    public function updateBoutique(Request $request)
    {
        return back()->with('success', 'Paramètres boutique mis à jour.');
    }

    /**
     * TVA settings.
     */
    public function tva()
    {
        $boutiqueId = $this->getCurrentBoutiqueId();
        $tvas = Tva::where('boutique_id', $boutiqueId)->get();
        $entreprise = Entreprise::first();
        return view('parametres.tva', compact('tvas', 'entreprise'));
    }

    /**
     * Update TVA settings.
     */
    public function updateTva(Request $request)
    {
        return back()->with('success', 'Paramètres TVA mis à jour.');
    }

    /**
     * Create TVA rate.
     */
    public function createTva()
    {
        return view('parametres.tva-create');
    }

    /**
     * Store TVA rate.
     */
    public function storeTva(Request $request)
    {
        $boutiqueId = $this->getCurrentBoutiqueId();

        if (!$boutiqueId) {
            return back()->with('error', 'Aucune boutique active trouvée.')->withInput();
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tvas')->where('boutique_id', $boutiqueId),
            ],
            'libelle' => 'required|string|max:100',
            'taux' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:normal,reduit,particulier',
            'actif' => 'boolean',
            'est_defaut_vente' => 'boolean',
            'est_defaut_achat' => 'boolean',
        ]);

        // Handle exclusive defaults: only one default per type per boutique
        if ($validated['est_defaut_vente'] ?? false) {
            Tva::where('boutique_id', $boutiqueId)
                ->where('est_defaut_vente', true)
                ->update(['est_defaut_vente' => false]);
        }

        if ($validated['est_defaut_achat'] ?? false) {
            Tva::where('boutique_id', $boutiqueId)
                ->where('est_defaut_achat', true)
                ->update(['est_defaut_achat' => false]);
        }

        // Ensure boutique_id is set
        $validated['boutique_id'] = $boutiqueId;
        $validated['actif'] = $validated['actif'] ?? true;
        $validated['est_defaut_vente'] = $validated['est_defaut_vente'] ?? false;
        $validated['est_defaut_achat'] = $validated['est_defaut_achat'] ?? false;

        Tva::create($validated);

        return redirect()->route('parametres.tva')
            ->with('success', 'Taux de TVA créé avec succès.');
    }

    /**
     * Edit TVA rate.
     */
    public function editTva(Tva $tva)
    {
        // Verify the TVA belongs to the current boutique
        $boutiqueId = $this->getCurrentBoutiqueId();
        if ($boutiqueId && $tva->boutique_id !== $boutiqueId) {
            abort(404);
        }

        return view('parametres.tva-edit', compact('tva'));
    }

    /**
     * Update TVA rate record.
     */
    public function updateTvaRecord(Request $request, Tva $tva)
    {
        $boutiqueId = $this->getCurrentBoutiqueId();

        // Verify the TVA belongs to the current boutique
        if ($boutiqueId && $tva->boutique_id !== $boutiqueId) {
            abort(404);
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tvas')->where('boutique_id', $tva->boutique_id)->ignore($tva->id),
            ],
            'libelle' => 'required|string|max:100',
            'taux' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:normal,reduit,particulier',
            'actif' => 'boolean',
            'est_defaut_vente' => 'boolean',
            'est_defaut_achat' => 'boolean',
        ]);

        // Handle exclusive defaults: only one default per type per boutique
        if (($validated['est_defaut_vente'] ?? false) && !$tva->est_defaut_vente) {
            Tva::where('boutique_id', $tva->boutique_id)
                ->where('est_defaut_vente', true)
                ->where('id', '!=', $tva->id)
                ->update(['est_defaut_vente' => false]);
        }

        if (($validated['est_defaut_achat'] ?? false) && !$tva->est_defaut_achat) {
            Tva::where('boutique_id', $tva->boutique_id)
                ->where('est_defaut_achat', true)
                ->where('id', '!=', $tva->id)
                ->update(['est_defaut_achat' => false]);
        }

        $validated['actif'] = $validated['actif'] ?? false;
        $validated['est_defaut_vente'] = $validated['est_defaut_vente'] ?? false;
        $validated['est_defaut_achat'] = $validated['est_defaut_achat'] ?? false;

        $tva->update($validated);

        return redirect()->route('parametres.tva')
            ->with('success', 'Taux de TVA mis à jour.');
    }

    /**
     * Destroy TVA rate.
     */
    public function destroyTva(Tva $tva)
    {
        $boutiqueId = $this->getCurrentBoutiqueId();

        // Verify the TVA belongs to the current boutique
        if ($boutiqueId && $tva->boutique_id !== $boutiqueId) {
            abort(404);
        }

        $tva->delete();
        return redirect()->route('parametres.tva')
            ->with('success', 'Taux de TVA supprimé.');
    }

    /**
     * Numbering settings.
     */
    public function numerotation()
    {
        return view('parametres.numerotation');
    }

    /**
     * Update numbering settings.
     */
    public function updateNumerotation(Request $request)
    {
        return back()->with('success', 'Paramètres de numérotation mis à jour.');
    }

    /**
     * Backup & restore.
     */
    public function sauvegarde()
    {
        $sauvegardes = []; // TODO: list backup files
        $config = [
            'sauvegarde_auto_frequence' => config('app.sauvegarde_auto_frequence', 'none'),
            'sauvegarde_auto_heure' => config('app.sauvegarde_auto_heure', '02:00'),
            'sauvegarde_auto_retention' => config('app.sauvegarde_auto_retention', 30),
            'sauvegarde_auto_compresser' => config('app.sauvegarde_auto_compresser', true),
        ];
        return view('parametres.sauvegarde', compact('sauvegardes', 'config'));
    }

    /**
     * Create backup.
     */
    public function createSauvegarde(Request $request)
    {
        return back()->with('success', 'Sauvegarde créée avec succès.');
    }

    /**
     * Restore backup.
     */
    public function restaurerSauvegarde(Request $request)
    {
        return back()->with('success', 'Sauvegarde restaurée.');
    }

    /**
     * Download backup.
     */
    public function downloadSauvegarde($nom)
    {
        return back()->with('success', 'Téléchargement...');
    }

    /**
     * Delete backup.
     */
    public function deleteSauvegarde($nom)
    {
        return back()->with('success', 'Sauvegarde supprimée.');
    }

    /**
     * Update auto backup config.
     */
    public function updateSauvegardeAuto(Request $request)
    {
        return back()->with('success', 'Planification mise à jour.');
    }

    /**
     * System logs.
     */
    public function logs()
    {
        $logs = new LengthAwarePaginator([], 0, 25);
        $users = User::all();
        return view('parametres.logs', compact('logs', 'users'));
    }

    /**
     * Export logs.
     */
    public function exportLogs(Request $request)
    {
        return back()->with('success', 'Export en cours...');
    }

    /**
     * Clean logs.
     */
    public function cleanLogs(Request $request)
    {
        return back()->with('success', 'Logs nettoyés.');
    }

    /**
     * Log details.
     */
    public function logDetails($log)
    {
        return response()->json(['message' => 'Details not implemented']);
    }
}