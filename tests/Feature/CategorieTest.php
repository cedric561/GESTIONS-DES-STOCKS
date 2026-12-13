<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorieTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_categories_index_displays_list(): void
    {
        Categorie::factory()->count(3)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('categories.index'));

        $response->assertOk();
        $response->assertViewIs('categories.index');
    }

    public function test_categories_create_page_accessible(): void
    {
        $response = $this->get(route('categories.create'));

        $response->assertOk();
        $response->assertViewIs('categories.create');
    }

    public function test_can_create_category_with_valid_data(): void
    {
        $response = $this->post(route('categories.store'), [
            'nom' => 'Nouvelle Catégorie',
            'description' => 'Description de test',
            'actif' => true,
        ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'nom' => 'Nouvelle Catégorie',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_category_with_invalid_data(): void
    {
        $response = $this->post(route('categories.store'), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_categories_show_displays_category(): void
    {
        $categorie = Categorie::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Catégorie Test',
        ]);

        $response = $this->get(route('categories.show', $categorie));

        $response->assertOk();
        $response->assertViewIs('categories.show');
        $response->assertViewHas('categorie', $categorie);
    }

    public function test_categories_edit_page_accessible(): void
    {
        $categorie = Categorie::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('categories.edit', $categorie));

        $response->assertOk();
        $response->assertViewIs('categories.edit');
        $response->assertViewHas('categorie', $categorie);
    }

    public function test_can_update_category_with_valid_data(): void
    {
        $categorie = Categorie::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ancien Nom',
        ]);

        $response = $this->put(route('categories.update', $categorie), [
            'nom' => 'Nouveau Nom',
            'description' => 'Nouvelle description',
            'actif' => false,
        ]);

        $response->assertRedirect(route('categories.show', $categorie));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $categorie->id,
            'nom' => 'Nouveau Nom',
            'actif' => false,
        ]);
    }

    public function test_cannot_update_category_with_invalid_data(): void
    {
        $categorie = Categorie::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->put(route('categories.update', $categorie), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors('nom');
    }

    public function test_can_delete_category_without_products(): void
    {
        $categorie = Categorie::factory()->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('categories.destroy', $categorie));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $categorie->id]);
    }

    public function test_cannot_delete_category_with_products(): void
    {
        $categorie = Categorie::factory()->create(['boutique_id' => $this->user->boutique_id]);
        Produit::factory()->create(['categorie_id' => $categorie->id, 'boutique_id' => $this->user->boutique_id]);

        $response = $this->delete(route('categories.destroy', $categorie));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $categorie->id]);
    }

    public function test_can_toggle_category_status(): void
    {
        $categorie = Categorie::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'actif' => true,
        ]);

        $response = $this->post(route('categories.toggle-actif', $categorie));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $categorie->id,
            'actif' => false,
        ]);
    }

    public function test_categories_search_returns_json(): void
    {
        Categorie::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Électronique',
            'actif' => true,
        ]);
        Categorie::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Vêtements',
            'actif' => true,
        ]);

        $response = $this->get(route('api.categories.search', ['q' => 'Élec']));

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['nom' => 'Électronique']);
    }

    public function test_boutique_isolation_categories(): void
    {
        $otherUser = User::factory()->create();

        // Create categories for each user's own boutique (separate boutiques)
        Categorie::factory()->create(['boutique_id' => $this->user->boutique_id, 'nom' => 'Ma Catégorie']);
        Categorie::factory()->create(['boutique_id' => $otherUser->boutique_id, 'nom' => 'Autre Catégorie']);

        $response = $this->get(route('categories.index'));

        $response->assertOk();
        $response->assertSee('Ma Catégorie');
        $response->assertDontSee('Autre Catégorie');
    }
}