<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Marque;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarqueFactory extends Factory
{
    protected $model = Marque::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => $this->faker->unique()->company(),
            'description' => $this->faker->optional()->sentence(),
            'code' => $this->faker->unique()->bothify('MK-????'),
            'actif' => true,
        ];
    }

    /**
     * Indicate that the marque belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}