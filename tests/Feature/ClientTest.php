<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_clients_index_displays_list(): void
    {
        Client::factory()->count(3)->forBoutique($this->user->boutique)->create();

        $response = $this->get(route('clients.index'));

        $response->assertOk();
        $response->assertViewIs('clients.index');
    }

    public function test_clients_create_page_accessible(): void
    {
        $response = $this->get(route('clients.create'));

        $response->assertOk();
        $response->assertViewIs('clients.create');
    }

    public function test_can_create_client_with_valid_data(): void
    {
        $response = $this->post(route('clients.store'), [
            'nom' => 'Test Client',
            'code' => 'CLI-0001',
            'telephone' => '123456789',
            'email' => 'test@client.com',
        ]);

        $response->assertRedirect(route('clients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('clients', [
            'nom' => 'Test Client',
            'code' => 'CLI-0001',
            'boutique_id' => $this->user->boutique_id,
        ]);
    }

    public function test_cannot_create_client_with_invalid_data(): void
    {
        $response = $this->post(route('clients.store'), [
            'nom' => '',
            'code' => 'TEST-CODE',
        ]);

        $response->assertSessionHasErrors(['nom']);
    }

    public function test_clients_show_displays_client(): void
    {
        $client = Client::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Client Test',
            'code' => 'CLI-0002',
        ]);

        $response = $this->get(route('clients.show', $client));

        $response->assertOk();
        $response->assertViewIs('clients.show');
        $response->assertViewHas('client');
    }

    public function test_clients_edit_page_accessible(): void
    {
        $client = Client::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Client Edit',
        ]);

        $response = $this->get(route('clients.edit', $client));

        $response->assertOk();
        $response->assertViewIs('clients.edit');
        $response->assertViewHas('client', $client);
    }

    public function test_can_update_client_with_valid_data(): void
    {
        $client = Client::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Ancien Nom',
            'code' => 'CLI-0003',
        ]);

        $response = $this->put(route('clients.update', $client), [
            'nom' => 'Nouveau Nom',
            'code' => 'CLI-0003',
        ]);

        $response->assertRedirect(route('clients.show', $client));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'nom' => 'Nouveau Nom',
            'code' => 'CLI-0003',
        ]);
    }

    public function test_cannot_update_client_with_invalid_data(): void
    {
        $client = Client::factory()->forBoutique($this->user->boutique)->create([
            'nom' => 'Client Test',
        ]);

        $response = $this->put(route('clients.update', $client), [
            'nom' => '',
        ]);

        $response->assertSessionHasErrors(['nom']);
    }

    public function test_boutique_isolation_clients(): void
    {
        $otherUser = User::factory()->create();
        $otherClient = Client::factory()->forBoutique($otherUser->boutique)->create([
            'nom' => 'Autre Client',
            'code' => 'CLI-0005',
        ]);

        $response = $this->get(route('clients.index'));

        $response->assertOk();
        $response->assertDontSee('Autre Client');
    }

}