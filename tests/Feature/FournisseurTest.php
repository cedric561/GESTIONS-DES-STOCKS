<?php

namespace Tests\Feature;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FournisseurTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_fournisseurs_index_displays_list(): void
    {
        Fournisseur::factory()->count(3)->forBoutique($this->user->boutique)->create();

        $response = $this->get(route('fournisseurs.index'));

        $response->assertOk();
        $response->assertViewIs('fournisseurs.index');
    }

    public function test_fournisseurs_create_page_accessible(): void
    {
        $response = $this->get(route('fournisseurs.create'));

        $response->assertOk();
        $response->assertViewIs('fournisseurs.create');
    }

    public function test_can_create_fournisseur_with_valid_data(): void
    {
        $response = $this->post(route('fournisseurs.store'), [
            'nom' => 'Test Fournisseur',
            'code' => 'FOU-0001',
            'telephone' => '987654321',
            'email' => 'test@fournisseur.com',
        ]);

        $response->assertRedirect(route('fournisseurs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('fournisseurs', [
            'nom' => 'Test Fournisseur',
            'code' => 'FOU-0001',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_fournisseur_with_invalid_data(): void
    {
        $response = $this->post(route('fournisseurs.store'), [
            'nom' => '',
            'code' => 'TEST-CODE',
        ]);

        $response->assertSessionHasErrors(['nom']);
    }

    public function test_fournisseurs_show_displays_fournisseur(): void
    {
        $fournisseur = Fournisseur::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Fournisseur Test',
            'code' => 'FOU-0002',
        ]);

        $response = $this->get(route('fournisseurs.show', $fournisseur));

        $response->assertOk();
        $response->assertViewIs('fournisseurs.show');
        $response->assertViewHas('fournisseur');
    }

    public function test_fournisseurs_edit_page_accessible(): void
    {
        $fournisseur = Fournisseur::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Fournisseur Edit',
        ]);

        $response = $this->get(route('fournisseurs.edit', $fournisseur));

        $response->assertOk();
        $response->assertViewIs('fournisseurs.edit');
        $response->assertViewHas('fournisseur', $fournisseur);
    }

    public function test_can_update_fournisseur_with_valid_data(): void
    {
        $fournisseur = Fournisseur::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Ancien Nom',
            'code' => 'FOU-0003',
        ]);

        $response = $this->put(route('fournisseurs.update', $fournisseur), [
            'nom' => 'Nouveau Nom',
            'code' => 'FOU-0003',
        ]);

        $response->assertRedirect(route('fournisseurs.show', $fournisseur));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('fournisseurs', [
            'id' => $fournisseur->id,
            'nom' => 'Nouveau Nom',
            'code' => 'FOU-0003',
        ]);
    }

    public function test_cannot_update_fournisseur_with_invalid_data(): void
    {
        $fournisseur = Fournisseur::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Fournisseur Test',
        ]);

        $response = $this->put(route('fournisseurs.update', $fournisseur), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors(['nom']);
    }

    public function test_boutique_isolation_fournisseurs(): void
    {
        $otherUser = User::factory()->create();
        $otherFournisseur = Fournisseur::factory()->forBoutique($otherUser->boutique)->create([
            'nom' => 'Autre Fournisseur',
            'code' => 'FOU-0005',
        ]);

        $response = $this->get(route('fournisseurs.index'));

        $response->assertOk();
        $response->assertDontSee('Autre Fournisseur');
    }
}