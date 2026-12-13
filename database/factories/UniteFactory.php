<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Unite;
use Illuminate\Database\Eloquent\Factories\Factory;

class UniteFactory extends Factory
{
    protected $model = Unite::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => $this->faker->unique()->randomElement(['Kilogramme', 'Litre', 'Mètre', 'Pièce', 'Carton', 'Sac', 'Bouteille', 'Boîte']),
            'symbole' => $this->faker->unique()->bothify('???'),
            'description' => $this->faker->optional()->sentence(),
            'actif' => true,
        ];
    }

    /**
     * Indicate that the unite belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}