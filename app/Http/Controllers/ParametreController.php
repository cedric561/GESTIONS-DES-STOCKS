<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;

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
     * Boutique settings.
     */
    public function boutiques()
    {
        return view('parametres.boutiques');
    }

    /**
     * Backup & restore.
     */
    public function sauvegarde()
    {
        return view('parametres.sauvegarde');
    }

    /**
     * System logs.
     */
    public function logs()
    {
        return view('parametres.logs');
    }
}