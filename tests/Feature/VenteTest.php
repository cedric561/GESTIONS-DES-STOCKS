<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class VenteTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_list_ventes(): void
    {
        $this->actingAs($this->user)->get('/ventes')
            ->assertStatus(200);
    }

    public function test_can_create_vente(): void
    {
        $client = \App\Models\Client::factory()->create(['boutique_id' => $this->user->boutique_id]);
        $produit = \App\Models\Produit::factory(['boutique_id' => $this->user->boutique_id])->create();

        $response = $this->actingAs($this->user)->post('/ventes', [
            'boutique_id' => $this->user->boutique_id,
            'user_id' => $this->user->id,
            'client_id' => $client->id,
            'date_vente' => now()->toDateString(),
            'statut' => 'brouillon',
            'lignes' => [
                [
                    'produit_id' => $produit->id,
                    'quantite' => 1,
                    'prix_unitaire_ht' => 100,
                ],
            ],
            'subtotal' => 100,
            'total_discount' => 0,
            'tax_amount' => 18,
            'grand_total' => 118,
        ]);

        $response->assertRedirect('/ventes');
    }

    public function test_can_create_vente_with_lines(): void
    {
        $client = \App\Models\Client::factory()->create(['boutique_id' => $this->user->boutique_id]);
        $produit = \App\Models\Produit::factory(['boutique_id' => $this->user->boutique_id])->create();

        $response = $this->actingAs($this->user)->post('/ventes', [
            'boutique_id' => $this->user->boutique_id,
            'user_id' => $this->user->id,
            'client_id' => $client->id,
            'date_vente' => now()->toDateString(),
            'statut' => 'brouillon',
            'lignes' => [
                [
                    'produit_id' => $produit->id,
                    'quantite' => 2,
                    'prix_unitaire_ht' => 50,
                    'remise' => 10,
                ],
            ],
            'subtotal' => 100,
            'total_discount' => 10,
            'tax_amount' => 18,
            'grand_total' => 118,
        ]);

        $response->assertRedirect('/ventes');
    }

    public function test_cannot_create_vente_without_client(): void
    {
        $response = $this->actingAs($this->user)->post('/ventes', [
            'date_vente' => now()->toDateString(),
            'statut' => 'brouillon',
            'lignes' => [],
            'subtotal' => 0,
            'total_discount' => 0,
            'tax_amount' => 0,
            'grand_total' => 0,
        ]);

        $response->assertSessionHasErrors('client_id');
    }

    public function test_cannot_create_vente_without_lines(): void
    {
        $client = \App\Models\Client::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->post('/ventes', [
            'client_id' => $client->id,
            'date_vente' => now()->toDateString(),
            'statut' => 'brouillon',
            'lignes' => [],
            'subtotal' => 0,
            'total_discount' => 0,
            'tax_amount' => 0,
            'grand_total' => 0,
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_can_show_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->get("/ventes/{$vente->id}");

        $response->assertStatus(200);
        $response->assertSee($vente->numero);
    }

    public function test_can_edit_brouillon_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'brouillon', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->get("/ventes/{$vente->id}/edit");

        $response->assertStatus(200);
    }

    public function test_cannot_edit_validee_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'validee', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->get("/ventes/{$vente->id}/edit");

        $response->assertRedirect("/ventes/{$vente->id}");
        $response->assertSessionHas('error');
    }

    public function test_can_validate_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'en_attente', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->post("/ventes/{$vente->id}/valider");

        $response->assertRedirect("/ventes/{$vente->id}");
    }

    public function test_cannot_validate_non_en_attente_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'validee', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->post("/ventes/{$vente->id}/valider");

        $response->assertRedirect("/ventes/{$vente->id}");
        $response->assertSessionHas('error');
    }

    public function test_can_annuler_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'brouillon', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->post("/ventes/{$vente->id}/annuler");

        $response->assertRedirect("/ventes");
    }

    public function test_cannot_annuler_validee_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'validee', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->post("/ventes/{$vente->id}/annuler");

        $response->assertRedirect("/ventes/{$vente->id}");
        $response->assertSessionHas('error');
    }

    public function test_can_print_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->get("/ventes/{$vente->id}/imprimer");

        $response->assertStatus(200);
    }

    public function test_can_destroy_brouillon_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'brouillon', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->delete("/ventes/{$vente->id}");

        $response->assertRedirect('/ventes');
    }

    public function test_cannot_destroy_validee_vente(): void
    {
        $vente = \App\Models\Vente::factory()->withUser($this->user->id)->create(['statut' => 'validee', 'boutique_id' => $this->user->boutique_id]);

        $response = $this->actingAs($this->user)->delete("/ventes/{$vente->id}");

        $response->assertRedirect('/ventes');
        $response->assertSessionHas('error');
    }
}