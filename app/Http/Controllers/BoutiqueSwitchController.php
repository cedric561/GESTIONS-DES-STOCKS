<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use Illuminate\Http\RedirectResponse;

class BoutiqueSwitchController extends Controller
{
    public function __invoke(string $boutique): RedirectResponse
    {
        if ($boutique === 'all') {
            session()->forget('boutique_id');
        } else {
            $selection = Boutique::findOrFail($boutique);
            session(['boutique_id' => $selection->id]);
        }

        return back();
    }
}
