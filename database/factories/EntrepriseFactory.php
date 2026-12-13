<?php

namespace Database\Factories;

use App\Models\Entreprise;
use Illuminate\Database\Eloquent\Factories\Factory;

class EntrepriseFactory extends Factory
{
    protected $model = Entreprise::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->company(),
            'sigle' => strtoupper(fake()->lexify('???')),
            'adresse' => fake()->address(),
            'telephone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'site_web' => fake()->url(),
            'rc_numero' => fake()->numerify('RC-#######'),
            'nif_numero' => fake()->numerify('NIF-##########'),
            'ncc_numero' => fake()->numerify('NCC-##########'),
            'logo' => null,
            'statut' => 'actif',
        ];
    }
}