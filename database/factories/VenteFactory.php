<?php

namespace Database\Factories;

use App\Models\Vente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vente>
 */
class VenteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'boutique_id' => null,
            'client_id' => null,
            'user_id' => null,
            'date_vente' => now(),
            'statut' => 'brouillon',
            'numero' => 'VENTE-' . now()->format('Ymd-His') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT),
        ];
    }

    public function withUser($userId): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $userId,
        ]);
    }
}