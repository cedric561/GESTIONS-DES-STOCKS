<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Entreprise;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoutiqueFactory extends Factory
{
    protected $model = Boutique::class;

    public function definition(): array
    {
        return [
            'entreprise_id' => Entreprise::factory(),
            'nom' => fake()->company(),
            'code' => strtoupper(fake()->lexify('???')),
            'adresse' => fake()->address(),
            'telephone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'gerant_nom' => fake()->name(),
            'statut' => 'actif',
            'config_tva' => ['taux' => 18, 'regime' => 'reel'],
            'config_devise' => ['code' => 'XOF', 'symbole' => 'FCFA'],
        ];
    }
}