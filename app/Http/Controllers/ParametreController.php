<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use App\Models\Boutique;
use App\Models\Entreprise;
use App\Models\Tva;

class ParametreController extends Controller
{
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
        $tvas = Tva::where('boutique_id', session('boutique_id'))->get();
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
        return back()->with('success', 'Taux de TVA créé avec succès.');
    }

    /**
     * Edit TVA rate.
     */
    public function editTva(Tva $tva)
    {
        return view('parametres.tva-edit', compact('tva'));
    }

    /**
     * Update TVA rate record.
     */
    public function updateTvaRecord(Request $request, Tva $tva)
    {
        return back()->with('success', 'Taux de TVA mis à jour.');
    }

    /**
     * Destroy TVA rate.
     */
    public function destroyTva(Tva $tva)
    {
        $tva->delete();
        return back()->with('success', 'Taux de TVA supprimé.');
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