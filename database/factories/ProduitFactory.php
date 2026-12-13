<?php

namespace Database\Factories;

use App\Models\Boutique;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Unite;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        return [
            'boutique_id' => Boutique::factory(),
            'categorie_id' => null,
            'marque_id' => null,
            'code' => strtoupper(fake()->unique()->numerify('PRD-######')),
            'nom' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'unite' => 'pcs',
            'prix_achat' => fake()->randomFloat(2, 100, 10000),
            'prix_vente' => fake()->randomFloat(2, 200, 20000),
            'prix_vente_ttc' => fake()->randomFloat(2, 200, 25000),
            'tva_taux' => 18.00,
            'seuil_alerte' => 5,
            'stock_max' => fake()->optional()->numberBetween(10, 1000),
            'code_barre' => fake()->optional()->ean13(),
            'image' => null,
            'actif' => true,
            'gerez_stock' => true,
        ];
    }

    /**
     * Indicate that the product belongs to a specific boutique.
     */
    public function forBoutique(Boutique $boutique): static
    {
        return $this->state(fn (array $attributes) => [
            'boutique_id' => $boutique->id,
        ]);
    }
}