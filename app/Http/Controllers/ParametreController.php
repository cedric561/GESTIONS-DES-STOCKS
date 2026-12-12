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
     * User management.
     */
    public function utilisateurs()
    {
        $utilisateurs = Utilisateur::query()
            ->with('boutique')
            ->latest()
            ->paginate(15);

        return view('parametres.utilisateurs', compact('utilisateurs'));
    }

    /**
     * Show user form.
     */
    public function createUtilisateur()
    {
        return view('parametres.utilisateurs.create');
    }

    /**
     * Store user.
     */
    public function storeUtilisateur(Request $request)
    {
        return redirect()->route('parametres.utilisateurs')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Edit user.
     */
    public function editUtilisateur(Utilisateur $utilisateur)
    {
        return view('parametres.utilisateurs.edit', compact('utilisateur'));
    }

    /**
     * Update user.
     */
    public function updateUtilisateur(Request $request, Utilisateur $utilisateur)
    {
        return redirect()->route('parametres.utilisateurs')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Delete user.
     */
    public function destroyUtilisateur(Utilisateur $utilisateur)
    {
        $utilisateur->delete();
        return redirect()->route('parametres.utilisateurs')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Role & permission management.
     */
    public function roles()
    {
        return view('parametres.roles');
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