<?php

namespace Tests\Feature;

use App\Models\Produit;
use App\Models\Unite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_unites_index_displays_list(): void
    {
        Unite::factory()->count(3)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('unites.index'));

        $response->assertOk();
        $response->assertViewIs('unites.index');
    }

    public function test_unites_create_page_accessible(): void
    {
        $response = $this->get(route('unites.create'));

        $response->assertOk();
        $response->assertViewIs('unites.create');
    }

    public function test_can_create_unite_with_valid_data(): void
    {
        $response = $this->post(route('unites.store'), [
            'nom' => 'Nouvelle Unité',
            'symbole' => 'NU',
            'description' => 'Description de test',
            'actif' => true,
        ]);

        $response->assertRedirect(route('unites.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('unites', [
            'nom' => 'Nouvelle Unité',
            'symbole' => 'NU',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_unite_with_invalid_data(): void
    {
        $response = $this->post(route('unites.store'), [
            'nom' => '',
            'symbole' => '',
        ]);

        $response->assertSessionHasErrors(['nom', 'symbole']);
    }

    public function test_unites_show_displays_unite(): void
    {
        $unite = Unite::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Unité Test',
            'symbole' => 'UT',
        ]);

        $response = $this->get(route('unites.show', $unite));

        $response->assertOk();
        $response->assertViewIs('unites.show');
        $response->assertViewHas('unite', $unite);
    }

    public function test_unites_edit_page_accessible(): void
    {
        $unite = Unite::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('unites.edit', $unite));

        $response->assertOk();
        $response->assertViewIs('unites.edit');
        $response->assertViewHas('unite', $unite);
    }

    public function test_can_update_unite_with_valid_data(): void
    {
        $unite = Unite::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ancien Nom',
            'symbole' => 'AN',
        ]);

        $response = $this->put(route('unites.update', $unite), [
            'nom' => 'Nouveau Nom',
            'symbole' => 'NN',
            'description' => 'Nouvelle description',
            'actif' => false,
        ]);

        $response->assertRedirect(route('unites.show', $unite));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('unites', [
            'id' => $unite->id,
            'nom' => 'Nouveau Nom',
            'symbole' => 'NN',
            'actif' => false,
        ]);
    }

    public function test_cannot_update_unite_with_invalid_data(): void
    {
        $unite = Unite::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->put(route('unites.update', $unite), [
            'nom' => '',
            'symbole' => '',
        ]);

        $response->assertSessionHasErrors(['nom', 'symbole']);
    }

    public function test_can_delete_unite_without_products(): void
    {
        $unite = Unite::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('unites.destroy', $unite));

        $response->assertRedirect(route('unites.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('unites', ['id' => $unite->id]);
    }

    public function test_cannot_delete_unite_with_products(): void
    {
        $unite = Unite::factory()->create(['boutique_id' => $this->user->boutique_id, 'symbole' => 'PCS']);
        Produit::factory()->create(['unite' => $unite->symbole, 'boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('unites.destroy', $unite));

        $response->assertRedirect(route('unites.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('unites', ['id' => $unite->id]);
    }

    public function test_can_toggle_unite_status(): void
    {
        $unite = Unite::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'actif' => true,
        ]);

        $response = $this->post(route('unites.toggle-actif', $unite));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('unites', [
            'id' => $unite->id,
            'actif' => false,
        ]);
    }

    public function test_boutique_isolation_unites(): void
    {
        $otherUser = User::factory()->create();
        Unite::factory()->create(['boutique_id' => $this->user->boutique_id, 'nom' => 'Mon Unité', 'symbole' => 'MU']);
        Unite::factory()->create(['boutique_id' => $otherUser->boutique_id, 'nom' => 'Autre Unité', 'symbole' => 'AU']);

        $response = $this->get(route('unites.index'));

        $response->assertOk();
        $response->assertSee('Mon Unité');
        $response->assertDontSee('Autre Unité');
    }
}