<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => fake()->name(),
            'code' => fake()->bothify('CL-????'),
            'adresse' => fake()->address(),
            'telephone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'type' => fake()->word(),
            'rc_numero' => fake()->numerify('RC-#######'),
            'nif_numero' => fake()->numerify('NIF-##########'),
            'encours_max' => fake()->randomFloat(2, 0, 999999.99),
            'statut' => 'actif',
        ];
    }

    /**
     * Indicate that the client belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}