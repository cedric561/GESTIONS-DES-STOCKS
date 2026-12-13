<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\ModePaiement;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModePaiementFactory extends Factory
{
    protected $model = ModePaiement::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'nom' => $this->faker->unique()->randomElement(['Espèces', 'Carte bancaire', 'Mobile Money', 'Chèque', 'Virement', 'Crédit']),
            'code' => $this->faker->unique()->bothify('MP-????'),
            'type' => $this->faker->randomElement(['especes', 'carte', 'mobile', 'cheque', 'virement', 'credit']),
            'actif' => true,
            'frais_taux' => $this->faker->randomFloat(2, 0, 5),
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the mode de paiement belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}