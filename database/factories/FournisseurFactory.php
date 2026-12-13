<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Fournisseur;
use Illuminate\Database\Eloquent\Factories\Factory;

class FournisseurFactory extends Factory
{
    protected $model = Fournisseur::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => fake()->company(),
            'code' => fake()->bothify('FOU-????'),
            'adresse' => fake()->address(),
            'telephone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'contact_nom' => fake()->name(),
            'rc_numero' => fake()->numerify('RC-#######'),
            'nif_numero' => fake()->numerify('NIF-##########'),
            'rib' => fake()->bothify('RIB-########'),
            'banque' => fake()->company(),
            'encours_max' => fake()->randomFloat(2, 0, 999999.99),
            'statut' => 'actif',
        ];
    }

    /**
     * Indicate that the fournisseur belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}