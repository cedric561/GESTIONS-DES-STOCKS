<?php

namespace Tests\Feature;

use App\Models\ModePaiement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModePaiementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_modes_paiement_index_displays_list(): void
    {
        ModePaiement::factory()->count(3)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('modes-paiement.index'));

        $response->assertOk();
        $response->assertViewIs('modes-paiement.index');
    }

    public function test_modes_paiement_create_page_accessible(): void
    {
        $response = $this->get(route('modes-paiement.create'));

        $response->assertOk();
        $response->assertViewIs('modes-paiement.create');
    }

    public function test_can_create_mode_paiement_with_valid_data(): void
    {
        $response = $this->post(route('modes-paiement.store'), [
            'nom' => 'Nouveau Mode',
            'description' => 'Description de test',
            'actif' => true,
        ]);

        $response->assertRedirect(route('modes-paiement.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('modes_paiement', [
            'nom' => 'Nouveau Mode',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_mode_paiement_with_invalid_data(): void
    {
        $response = $this->post(route('modes-paiement.store'), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_modes_paiement_show_displays_mode(): void
    {
        $mode = ModePaiement::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Mode Test',
        ]);

        $response = $this->get(route('modes-paiement.show', $mode));

        $response->assertOk();
        $response->assertViewIs('modes-paiement.show');
        $response->assertViewHas('modePaiement', $mode);
    }

    public function test_modes_paiement_edit_page_accessible(): void
    {
        $mode = ModePaiement::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('modes-paiement.edit', $mode));

        $response->assertOk();
        $response->assertViewIs('modes-paiement.edit');
        $response->assertViewHas('modePaiement', $mode);
    }

    public function test_can_update_mode_paiement_with_valid_data(): void
    {
        $mode = ModePaiement::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ancien Nom',
        ]);

        $response = $this->put(route('modes-paiement.update', $mode), [
            'nom' => 'Nouveau Nom',
            'description' => 'Nouvelle description',
            'actif' => false,
        ]);

        $response->assertRedirect(route('modes-paiement.show', $mode));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('modes_paiement', [
            'id' => $mode->id,
            'nom' => 'Nouveau Nom',
            'actif' => false,
        ]);
    }

    public function test_cannot_update_mode_paiement_with_invalid_data(): void
    {
        $mode = ModePaiement::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->put(route('modes-paiement.update', $mode), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_can_delete_mode_paiement_without_transactions(): void
    {
        $mode = ModePaiement::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('modes-paiement.destroy', $mode));

        $response->assertRedirect(route('modes-paiement.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('modes_paiement', ['id' => $mode->id]);
    }

    public function test_can_toggle_mode_paiement_status(): void
    {
        $mode = ModePaiement::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'actif' => true,
        ]);

        $response = $this->post(route('modes-paiement.toggle-actif', $mode));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('modes_paiement', [
            'id' => $mode->id,
            'actif' => false,
        ]);
    }

    public function test_boutique_isolation_modes_paiement(): void
    {
        $otherUser = User::factory()->create();
        ModePaiement::factory()->create(['boutique_id' => $this->user->boutique_id, 'nom' => 'Mon Mode']);
        ModePaiement::factory()->create(['boutique_id' => $otherUser->boutique_id, 'nom' => 'Autre Mode']);

        $response = $this->get(route('modes-paiement.index'));

        $response->assertOk();
        $response->assertSee('Mon Mode');
        $response->assertDontSee('Autre Mode');
    }
}