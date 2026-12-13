<?php

namespace Tests\Feature;

use App\Models\Marque;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarqueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_marques_index_displays_list(): void
    {
        Marque::factory()->count(3)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('marques.index'));

        $response->assertOk();
        $response->assertViewIs('marques.index');
    }

    public function test_marques_create_page_accessible(): void
    {
        $response = $this->get(route('marques.create'));

        $response->assertOk();
        $response->assertViewIs('marques.create');
    }

    public function test_can_create_marque_with_valid_data(): void
    {
        $response = $this->post(route('marques.store'), [
            'nom' => 'Nouvelle Marque',
            'description' => 'Description de test',
            'actif' => true,
        ]);

        $response->assertRedirect(route('marques.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('marques', [
            'nom' => 'Nouvelle Marque',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_marque_with_invalid_data(): void
    {
        $response = $this->post(route('marques.store'), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_marques_show_displays_marque(): void
    {
        $marque = Marque::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Marque Test',
        ]);

        $response = $this->get(route('marques.show', $marque));

        $response->assertOk();
        $response->assertViewIs('marques.show');
        $response->assertViewHas('marque', $marque);
    }

    public function test_marques_edit_page_accessible(): void
    {
        $marque = Marque::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('marques.edit', $marque));

        $response->assertOk();
        $response->assertViewIs('marques.edit');
        $response->assertViewHas('marque', $marque);
    }

    public function test_can_update_marque_with_valid_data(): void
    {
        $marque = Marque::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ancien Nom',
        ]);

        $response = $this->put(route('marques.update', $marque), [
            'nom' => 'Nouveau Nom',
            'description' => 'Nouvelle description',
            'actif' => false,
        ]);

        $response->assertRedirect(route('marques.show', $marque));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('marques', [
            'id' => $marque->id,
            'nom' => 'Nouveau Nom',
            'actif' => false,
        ]);
    }

    public function test_cannot_update_marque_with_invalid_data(): void
    {
        $marque = Marque::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->put(route('marques.update', $marque), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_can_delete_marque_without_products(): void
    {
        $marque = Marque::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('marques.destroy', $marque));

        $response->assertRedirect(route('marques.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('marques', ['id' => $marque->id]);
    }

    public function test_cannot_delete_marque_with_products(): void
    {
        $marque = Marque::factory()->create(['boutique_id' => $this->user->boutique_id]);
        Produit::factory()->create(['marque_id' => $marque->id, 'boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('marques.destroy', $marque));

        $response->assertRedirect(route('marques.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('marques', ['id' => $marque->id]);
    }

    public function test_can_toggle_marque_status(): void
    {
        $marque = Marque::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'actif' => true,
        ]);

        $response = $this->post(route('marques.toggle-actif', $marque));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('marques', [
            'id' => $marque->id,
            'actif' => false,
        ]);
    }

    public function test_boutique_isolation_marques(): void
    {
        $otherUser = User::factory()->create();
        Marque::factory()->create(['boutique_id' => $this->user->boutique_id, 'nom' => 'Ma Marque']);
        Marque::factory()->create(['boutique_id' => $otherUser->boutique_id, 'nom' => 'Autre Marque']);

        $response = $this->get(route('marques.index'));

        $response->assertOk();
        $response->assertSee('Ma Marque');
        $response->assertDontSee('Autre Marque');
    }
}