<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Boutique;

class InitializeBoutique
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Only run for authenticated users
        if (Auth::check()) {
            // If boutique_id is not in session, initialize it
            if (!session()->has('boutique_id')) {
                $user = Auth::user();

                // Try to get user's assigned boutique
                $boutiqueId = $user->boutique_id;

                // If user has no boutique assigned, get the first active boutique
                if (!$boutiqueId) {
                    $fallbackBoutique = Boutique::where('statut', 'actif')->first();
                    $boutiqueId = $fallbackBoutique?->id;
                }

                // Set in session if we found a valid boutique
                if ($boutiqueId) {
                    session(['boutique_id' => $boutiqueId]);
                }
            }
        }

        return $next($request);
    }
}