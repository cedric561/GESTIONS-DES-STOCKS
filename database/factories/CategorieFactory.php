<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'code' => strtoupper(fake()->lexify('???')),
            'actif' => true,
        ];
    }

    /**
     * Indicate that the category belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}