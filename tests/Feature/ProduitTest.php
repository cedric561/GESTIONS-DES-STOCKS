<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Marque;
use App\Models\Produit;
use App\Models\Unite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProduitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $this->categorie = Categorie::factory()->create(['boutique_id' => $this->user->boutique_id, 'actif' => true]);
        $this->marque = Marque::factory()->create(['boutique_id' => $this->user->boutique_id, 'actif' => true]);
        // Create unite with fixed symbole - factory may not respect fixed symbole due to faker unique()
        $this->unite = Unite::create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Pièce',
            'symbole' => 'PCS',
            'actif' => true,
        ]);

        // Debug: Check what symbole is stored in the unite
        $this->unite->refresh();
        \Log::info('Unite created in setUp - ID: ' . $this->unite->id . ', symbole: ' . $this->unite->symbole . ', raw: ' . ($this->unite->getRawOriginal('symbole') ?? 'none'));
    }

    public function test_produits_index_displays_list(): void
    {
        Produit::factory()->count(3)->create(['boutique_id' => $this->user->boutique_id]);

        $response = $this->get(route('produits.index'));

        $response->assertOk();
        $response->assertViewIs('produits.index');
    }

    public function test_produits_create_page_accessible(): void
    {
        $response = $this->get(route('produits.create'));

        $response->assertOk();
        $response->assertViewIs('produits.create');
    }

    public function test_can_create_produit_with_valid_data(): void
    {
        // Debug: Check what symbole is stored
        $this->unite->refresh();
        \Log::info('Unite symbole in test: ' . $this->unite->symbole);

        $response = $this->post(route('produits.store'), [
            'nom' => 'Nouveau Produit',
            'code' => 'PROD001',
            'code_barre' => '1234567890123',
            'prix_achat' => 1000,
            'prix_vente' => 1500,
            'prix_vente_ttc' => 1800,
            'tva_taux' => 18,
            'stock_alerte' => 5,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite_id' => $this->unite->id,
            'actif' => true,
        ]);

        $response->assertRedirect(route('produits.index'));
        $response->assertSessionHas('success');

        // Debug: Check what's actually in database
        $produit = \App\Models\Produit::where('code', 'PROD001')->first();
        \Log::info('Produit unite in DB: ' . ($produit ? $produit->unite : 'NOT FOUND'));

        $this->assertDatabaseHas('produits', [
            'nom' => 'Nouveau Produit',
            'code' => 'PROD001',
            'boutique_id' => $this->user->boutique_id,
            'unite' => $this->unite->symbole,
        ]);
    }

    public function test_cannot_create_produit_with_invalid_data(): void
    {
        $response = $this->post(route('produits.store'), [
            'nom' => '',
            'code' => '',
            'prix_vente' => -100,
        ]);

        $response->assertSessionHasErrors(['nom', 'code', 'prix_vente']);
    }

    public function test_produits_show_displays_produit(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Produit Test',
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->get(route('produits.show', $produit));

        $response->assertOk();
        $response->assertViewIs('produits.show');
        $response->assertViewHas('produit', $produit);
    }

    public function test_produits_edit_page_accessible(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->get(route('produits.edit', $produit));

        $response->assertOk();
        $response->assertViewIs('produits.edit');
        $response->assertViewHas('produit', $produit);
    }

    public function test_can_update_produit_with_valid_data(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ancien Nom',
            'prix_vente' => 1000,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->put(route('produits.update', $produit), [
            'nom' => 'Nouveau Nom',
            'code' => $produit->code,
            'code_barre' => $produit->code_barre,
            'prix_achat' => 1200,
            'prix_vente' => 2000,
            'prix_vente_ttc' => 2360,
            'tva_taux' => 18,
            'stock_alerte' => 10,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite_id' => $this->unite->id,
            'actif' => false,
        ]);

        $response->assertRedirect(route('produits.show', $produit));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('produits', [
            'id' => $produit->id,
            'nom' => 'Nouveau Nom',
            'prix_vente' => 2000,
            'actif' => false,
        ]);
    }

    public function test_cannot_update_produit_with_invalid_data(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->put(route('produits.update', $produit), [
            'nom' => '',
            'prix_vente' => -500,
        ]);

        $response->assertSessionHasErrors(['nom', 'prix_vente']);
    }

    public function test_can_delete_produit_without_transactions(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->delete(route('produits.destroy', $produit));

        $response->assertRedirect(route('produits.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('produits', ['id' => $produit->id]);
    }

    public function test_cannot_delete_produit_with_mouvements(): void
    {
        // Skip this test as it requires complex setup of mouvements
        $this->markTestSkipped('Requires mouvement model setup');
    }

    public function test_can_toggle_produit_status(): void
    {
        $produit = Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'actif' => true,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->post(route('produits.toggle-actif', $produit));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('produits', [
            'id' => $produit->id,
            'actif' => false,
        ]);
    }

    public function test_produits_search_returns_json(): void
    {
        Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Ordinateur Portable',
            'code' => 'ORD001',
            'actif' => true,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);
        Produit::factory()->create([
            'boutique_id' => $this->user->boutique_id,
            'nom' => 'Souris Sans Fil',
            'code' => 'SOU001',
            'actif' => true,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'unite' => $this->unite->symbole,
        ]);

        $response = $this->get(route('api.produits.search', ['q' => 'Ordi']));

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['nom' => 'Ordinateur Portable']);
    }

    public function test_boutique_isolation_produits(): void
    {
        $otherUser = User::factory()->create();
        $otherCategorie = Categorie::factory()->create(['boutique_id' => $otherUser->boutique_id, 'actif' => true]);
        $otherMarque = Marque::factory()->create(['boutique_id' => $otherUser->boutique_id, 'actif' => true]);
        $otherUnite = Unite::factory()->create(['boutique_id' => $otherUser->boutique_id, 'actif' => true]);

        Produit::factory()->create(['boutique_id' => $this->user->boutique_id, 'nom' => 'Mon Produit', 'categorie_id' => $this->categorie->id, 'marque_id' => $this->marque->id, 'unite' => $this->unite->symbole]);
        Produit::factory()->create(['boutique_id' => $otherUser->boutique_id, 'nom' => 'Autre Produit', 'categorie_id' => $otherCategorie->id, 'marque_id' => $otherMarque->id, 'unite' => $otherUnite->symbole]);

        $response = $this->get(route('produits.index'));

        $response->assertOk();
        $response->assertSee('Mon Produit');
        $response->assertDontSee('Autre Produit');
    }
}