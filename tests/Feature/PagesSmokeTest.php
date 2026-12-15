<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Entreprise;
use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\Marque;
use App\Models\Unite;
use App\Models\ModePaiement;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\Caisse;
use App\Models\CaisseSession;
use App\Models\DepenseCategorie;
use App\Models\Depense;
use App\Models\CreditClient;
use App\Models\CreditFournisseur;
use App\Models\Tva;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $entreprise;
    protected $boutique;
    protected $categorie;
    protected $marque;
    protected $unite;
    protected $modePaiement;
    protected $client;
    protected $fournisseur;
    protected $produit;
    protected $caisse;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer l'utilisateur
        $this->user = User::factory()->create();

        // Créer une entreprise
        $this->entreprise = Entreprise::create([
            'nom' => 'Test Entreprise',
            'sigle' => 'TE',
            'adresse' => 'Adresse Test',
            'telephone' => '123456789',
            'email' => 'test@test.com',
            'statut' => 'actif',
        ]);

        // Créer une boutique
        $this->boutique = Boutique::create([
            'entreprise_id' => $this->entreprise->id,
            'nom' => 'Test Boutique',
            'code' => 'TB01',
            'adresse' => 'Adresse Test',
            'telephone' => '123456789',
            'email' => 'test@test.com',
            'gerant_nom' => 'Gérant Test',
            'statut' => 'actif',
            'config_tva' => ['taux' => 18, 'regime' => 'reel'],
            'config_devise' => ['code' => 'XOF', 'symbole' => 'FCFA'],
        ]);

        // Assigner la boutique à l'utilisateur
        $this->user->update(['boutique_id' => $this->boutique->id, 'entreprise_id' => $this->entreprise->id]);

        // Créer les données de référence
        $this->categorie = Categorie::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Catégorie Test',
            'description' => 'Description',
            'code' => 'CAT01',
            'actif' => true,
        ]);

        $this->marque = Marque::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Marque Test',
            'description' => 'Description',
            'code' => 'MK01',
            'actif' => true,
        ]);

        $this->unite = Unite::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Unité Test',
            'symbole' => 'UT',
            'description' => 'Description',
            'actif' => true,
        ]);

        $this->modePaiement = ModePaiement::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Espèces',
            'code' => 'ESP',
            'type' => 'especes',
            'frais_taux' => 0,
            'actif' => true,
        ]);

        // Créer un client
        $this->client = Client::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Client Test',
            'code' => 'CL01',
            'adresse' => 'Adresse Client',
            'telephone' => '123456789',
            'email' => 'client@test.com',
            'type' => 'particulier',
            'encours_max' => 100000,
            'statut' => 'actif',
        ]);

        // Créer un fournisseur
        $this->fournisseur = Fournisseur::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Fournisseur Test',
            'code' => 'FOU01',
            'adresse' => 'Adresse Fournisseur',
            'telephone' => '123456789',
            'email' => 'fournisseur@test.com',
            'contact_nom' => 'Contact Test',
            'rc_numero' => 'RC-1234567',
            'nif_numero' => 'NIF-1234567890',
            'rib' => 'RIB-12345678',
            'banque' => 'Banque Test',
            'encours_max' => 100000,
            'statut' => 'actif',
        ]);

        // Créer un produit
        $this->produit = Produit::create([
            'boutique_id' => $this->boutique->id,
            'categorie_id' => $this->categorie->id,
            'marque_id' => $this->marque->id,
            'code' => 'PRD001',
            'nom' => 'Produit Test',
            'description' => 'Description produit',
            'unite' => 'pcs',
            'prix_achat' => 50,
            'prix_vente' => 100,
            'prix_vente_ttc' => 118,
            'tva_taux' => 18.00,
            'seuil_alerte' => 5,
            'stock_max' => 1000,
            'stock_disponible' => 100,
            'actif' => true,
            'gerez_stock' => true,
        ]);

        // Créer une caisse
        $this->caisse = Caisse::create([
            'boutique_id' => $this->boutique->id,
            'nom' => 'Caisse Principale',
            'code' => 'CP01',
            'type' => 'principale',
            'solde_initial' => 0,
            'devise' => 'XOF',
            'actif' => true,
        ]);

        // Authentifier l'utilisateur
        $this->actingAs($this->user);
        session(['boutique_id' => $this->boutique->id, 'entreprise_id' => $this->entreprise->id]);
    }

    /**
     * Test Dashboard
     */
    public function test_dashboard_page_loads(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_dashboard_stats_endpoint(): void
    {
        $response = $this->get('/dashboard/stats');
        $response->assertStatus(200);
    }

    public function test_dashboard_activity_endpoint(): void
    {
        $response = $this->get('/dashboard/activity');
        $response->assertStatus(200);
    }

    /**
     * Test Entreprises
     */
    public function test_entreprises_index_page_loads(): void
    {
        $response = $this->get('/entreprises');
        $response->assertStatus(200);
    }

    public function test_entreprises_create_page_loads(): void
    {
        $response = $this->get('/entreprises/create');
        $response->assertStatus(200);
    }

    public function test_entreprises_store(): void
    {
        $response = $this->post('/entreprises', [
            'nom' => 'Nouvelle Entreprise',
            'adresse' => 'Adresse Test',
            'telephone' => '123456789',
            'email' => 'test@test.com',
            'statut' => 'actif',
        ]);
        $response->assertRedirect('/entreprises');
    }

    /**
     * Test Boutiques
     */
    public function test_boutiques_index_page_loads(): void
    {
        $response = $this->get('/boutiques');
        $response->assertStatus(200);
    }

    public function test_boutiques_create_page_loads(): void
    {
        $response = $this->get('/boutiques/create');
        $response->assertStatus(200);
    }

    public function test_boutiques_store(): void
    {
        $response = $this->post('/boutiques', [
            'entreprise_id' => $this->entreprise->id,
            'nom' => 'Nouvelle Boutique',
            'adresse' => 'Adresse Test',
            'telephone' => '123456789',
            'statut' => 'actif',
        ]);
        $response->assertRedirect('/boutiques');
    }

    /**
     * Test Ventes
     */
    public function test_ventes_index_page_loads(): void
    {
        $response = $this->get('/ventes');
        $response->assertStatus(200);
    }

    public function test_ventes_create_page_loads(): void
    {
        $response = $this->get('/ventes/create');
        $response->assertStatus(200);
    }

    public function test_ventes_store(): void
    {
        $response = $this->post('/ventes', [
            'boutique_id' => $this->boutique->id,
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'date_vente' => now()->toDateString(),
            'statut' => 'brouillon',
            'lignes' => [
                [
                    'produit_id' => $this->produit->id,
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

    public function test_ventes_show_page_loads(): void
    {
        $vente = Vente::factory()->create([
            'boutique_id' => $this->boutique->id,
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
        ]);
        $response = $this->get("/ventes/{$vente->id}");
        $response->assertStatus(200);
    }

    public function test_ventes_edit_page_loads(): void
    {
        $vente = Vente::factory()->create([
            'boutique_id' => $this->boutique->id,
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
            'statut' => 'brouillon',
        ]);
        $response = $this->get("/ventes/{$vente->id}/edit");
        $response->assertStatus(200);
    }

    public function test_ventes_valider(): void
    {
        $vente = Vente::factory()->create([
            'boutique_id' => $this->boutique->id,
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
            'statut' => 'en_attente',
        ]);
        $response = $this->post("/ventes/{$vente->id}/valider");
        $response->assertRedirect("/ventes/{$vente->id}");
    }

    public function test_ventes_annuler(): void
    {
        $vente = Vente::factory()->create([
            'boutique_id' => $this->boutique->id,
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
            'statut' => 'brouillon',
        ]);
        $response = $this->post("/ventes/{$vente->id}/annuler");
        $response->assertRedirect('/ventes');
    }

    public function test_ventes_imprimer_page_loads(): void
    {
        $vente = Vente::factory()->create([
            'boutique_id' => $this->boutique->id,
            'client_id' => $this->client->id,
            'user_id' => $this->user->id,
        ]);
        $response = $this->get("/ventes/{$vente->id}/imprimer");
        $response->assertStatus(200);
    }

    /**
     * Test Stock
     */
    public function test_stock_index_page_loads(): void
    {
        $response = $this->get('/stock');
        $response->assertStatus(200);
    }

    public function test_stock_alertes_page_loads(): void
    {
        $response = $this->get('/stock/alertes');
        $response->assertStatus(200);
    }

    public function test_stock_mouvements_index_page_loads(): void
    {
        $response = $this->get('/stock/mouvements');
        $response->assertStatus(200);
    }

    public function test_stock_mouvements_create_page_loads(): void
    {
        $response = $this->get('/stock/mouvements/create');
        $response->assertStatus(200);
    }

    public function test_stock_inventaire_page_loads(): void
    {
        $response = $this->get('/stock/inventaire');
        $response->assertStatus(200);
    }

    public function test_stock_transferts_page_loads(): void
    {
        $response = $this->get('/stock/transferts');
        $response->assertStatus(200);
    }

    /**
     * Test Réapprovisionnement
     */
    public function test_reapprovisionnement_index_page_loads(): void
    {
        $response = $this->get('/reapprovisionnement');
        $response->assertStatus(200);
    }

    public function test_reapprovisionnement_bons_commande_index_page_loads(): void
    {
        $response = $this->get('/reapprovisionnement/bons-commande');
        $response->assertStatus(200);
    }

    public function test_reapprovisionnement_bons_commande_create_page_loads(): void
    {
        $response = $this->get('/reapprovisionnement/bons-commande/create');
        $response->assertStatus(200);
    }

    public function test_reapprovisionnement_receptions_index_page_loads(): void
    {
        $response = $this->get('/reapprovisionnement/receptions');
        $response->assertStatus(200);
    }

    public function test_reapprovisionnement_receptions_create_page_loads(): void
    {
        $response = $this->get('/reapprovisionnement/receptions/create');
        $response->assertStatus(200);
    }

    /**
     * Test Caisse
     */
    public function test_caisse_index_page_loads(): void
    {
        $response = $this->get('/caisse');
        $response->assertStatus(200);
    }

    public function test_caisse_rapport_journalier_page_loads(): void
    {
        $response = $this->get('/caisse/rapport-journalier');
        $response->assertStatus(200);
    }

    public function test_caisse_sessions_index_page_loads(): void
    {
        $response = $this->get('/caisse/sessions');
        $response->assertStatus(200);
    }

    public function test_caisse_sessions_create_page_loads(): void
    {
        $response = $this->get('/caisse/sessions/create');
        $response->assertStatus(200);
    }

    public function test_caisse_mouvements_index_page_loads(): void
    {
        $response = $this->get('/caisse/mouvements');
        $response->assertStatus(200);
    }

    public function test_caisse_mouvements_create_page_loads(): void
    {
        $response = $this->get('/caisse/mouvements/create');
        $response->assertStatus(200);
    }

    /**
     * Test Dépenses
     */
    public function test_depenses_index_page_loads(): void
    {
        $response = $this->get('/depenses');
        $response->assertStatus(200);
    }

    public function test_depenses_create_page_loads(): void
    {
        $response = $this->get('/depenses/create');
        $response->assertStatus(200);
    }

    public function test_depenses_categories_index_page_loads(): void
    {
        $response = $this->get('/depenses/categories');
        $response->assertStatus(200);
    }

    public function test_depenses_categories_create_page_loads(): void
    {
        $response = $this->get('/depenses/categories/create');
        $response->assertStatus(200);
    }

    /**
     * Test Crédits Client
     */
    public function test_credits_client_index_page_loads(): void
    {
        $response = $this->get('/credits-client');
        $response->assertStatus(200);
    }

    public function test_credits_client_create_page_loads(): void
    {
        $response = $this->get('/credits-client/create');
        $response->assertStatus(200);
    }

    public function test_credits_client_echances_page_loads(): void
    {
        $response = $this->get('/credits-client/echances');
        $response->assertStatus(200);
    }

    public function test_credits_client_relances_page_loads(): void
    {
        $response = $this->get('/credits-client/relances');
        $response->assertStatus(200);
    }

    /**
     * Test Crédits Fournisseur
     */
    public function test_credits_fournisseur_index_page_loads(): void
    {
        $response = $this->get('/credits-fournisseur');
        $response->assertStatus(200);
    }

    public function test_credits_fournisseur_create_page_loads(): void
    {
        $response = $this->get('/credits-fournisseur/create');
        $response->assertStatus(200);
    }

    public function test_credits_fournisseur_echances_page_loads(): void
    {
        $response = $this->get('/credits-fournisseur/echances');
        $response->assertStatus(200);
    }

    /**
     * Test Clients
     */
    public function test_clients_index_page_loads(): void
    {
        $response = $this->get('/clients');
        $response->assertStatus(200);
    }

    public function test_clients_create_page_loads(): void
    {
        $response = $this->get('/clients/create');
        $response->assertStatus(200);
    }

    /**
     * Test Fournisseurs
     */
    public function test_fournisseurs_index_page_loads(): void
    {
        $response = $this->get('/fournisseurs');
        $response->assertStatus(200);
    }

    public function test_fournisseurs_create_page_loads(): void
    {
        $response = $this->get('/fournisseurs/create');
        $response->assertStatus(200);
    }

    /**
     * Test Produits
     */
    public function test_produits_index_page_loads(): void
    {
        $response = $this->get('/produits');
        $response->assertStatus(200);
    }

    public function test_produits_create_page_loads(): void
    {
        $response = $this->get('/produits/create');
        $response->assertStatus(200);
    }

    public function test_produits_import_page_loads(): void
    {
        $response = $this->get('/produits/import');
        $response->assertStatus(200);
    }

    public function test_produits_export_page_loads(): void
    {
        $response = $this->get('/produits/export');
        $response->assertStatus(200);
    }

    /**
     * Test Catégories
     */
    public function test_categories_index_page_loads(): void
    {
        $response = $this->get('/categories');
        $response->assertStatus(200);
    }

    public function test_categories_create_page_loads(): void
    {
        $response = $this->get('/categories/create');
        $response->assertStatus(200);
    }

    /**
     * Test Marques
     */
    public function test_marques_index_page_loads(): void
    {
        $response = $this->get('/marques');
        $response->assertStatus(200);
    }

    public function test_marques_create_page_loads(): void
    {
        $response = $this->get('/marques/create');
        $response->assertStatus(200);
    }

    /**
     * Test Unités
     */
    public function test_unites_index_page_loads(): void
    {
        $response = $this->get('/unites');
        $response->assertStatus(200);
    }

    public function test_unites_create_page_loads(): void
    {
        $response = $this->get('/unites/create');
        $response->assertStatus(200);
    }

    /**
     * Test Modes de paiement
     */
    public function test_modes_paiement_index_page_loads(): void
    {
        $response = $this->get('/modes-paiement');
        $response->assertStatus(200);
    }

    public function test_modes_paiement_create_page_loads(): void
    {
        $response = $this->get('/modes-paiement/create');
        $response->assertStatus(200);
    }

    /**
     * Test Rapports
     */
    public function test_rapports_index_page_loads(): void
    {
        $response = $this->get('/rapports');
        $response->assertStatus(200);
    }

    public function test_rapports_ventes_page_loads(): void
    {
        $response = $this->get('/rapports/ventes');
        $response->assertStatus(200);
    }

    public function test_rapports_stock_page_loads(): void
    {
        $response = $this->get('/rapports/stock');
        $response->assertStatus(200);
    }

    public function test_rapports_caisse_page_loads(): void
    {
        $response = $this->get('/rapports/caisse');
        $response->assertStatus(200);
    }

    public function test_rapports_depenses_page_loads(): void
    {
        $response = $this->get('/rapports/depenses');
        $response->assertStatus(200);
    }

    public function test_rapports_credits_client_page_loads(): void
    {
        $response = $this->get('/rapports/credits-client');
        $response->assertStatus(200);
    }

    public function test_rapports_credits_fournisseur_page_loads(): void
    {
        $response = $this->get('/rapports/credits-fournisseur');
        $response->assertStatus(200);
    }

    public function test_rapports_clients_page_loads(): void
    {
        $response = $this->get('/rapports/clients');
        $response->assertStatus(200);
    }

    public function test_rapports_fournisseurs_page_loads(): void
    {
        $response = $this->get('/rapports/fournisseurs');
        $response->assertStatus(200);
    }

    public function test_rapports_produits_page_loads(): void
    {
        $response = $this->get('/rapports/produits');
        $response->assertStatus(200);
    }

    public function test_rapports_marges_page_loads(): void
    {
        $response = $this->get('/rapports/marges');
        $response->assertStatus(200);
    }

    /**
     * Test Paramètres
     */
    public function test_parametres_index_page_loads(): void
    {
        $response = $this->get('/parametres');
        $response->assertStatus(200);
    }

    public function test_parametres_general_page_loads(): void
    {
        $response = $this->get('/parametres/general');
        $response->assertStatus(200);
    }

    public function test_parametres_entreprise_page_loads(): void
    {
        $response = $this->get('/parametres/entreprise');
        $response->assertStatus(200);
    }

    public function test_parametres_boutique_page_loads(): void
    {
        $response = $this->get('/parametres/boutique');
        $response->assertStatus(200);
    }

    public function test_parametres_tva_page_loads(): void
    {
        $response = $this->get('/parametres/tva');
        $response->assertStatus(200);
    }

    public function test_parametres_numerotation_page_loads(): void
    {
        $response = $this->get('/parametres/numérotation');
        $response->assertStatus(200);
    }

    public function test_parametres_sauvegarde_page_loads(): void
    {
        $response = $this->get('/parametres/sauvegarde');
        $response->assertStatus(200);
    }

    public function test_parametres_logs_page_loads(): void
    {
        $response = $this->get('/parametres/logs');
        $response->assertStatus(200);
    }

    /**
     * Test TVA CRUD operations
     */
    public function test_parametres_tva_create_page_loads(): void
    {
        $response = $this->get('/parametres/tva/create');
        $response->assertStatus(200);
    }

    public function test_parametres_tva_store_creates_tva(): void
    {
        $response = $this->post('/parametres/tva', [
            'code' => 'TVA20',
            'libelle' => 'TVA 20%',
            'taux' => 20,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
        ]);

        $response->assertRedirect('/parametres/tva');
        $response->assertSessionHas('success');

        // Verify the TVA was actually created in the database
        $this->assertDatabaseHas('tvas', [
            'code' => 'TVA20',
            'libelle' => 'TVA 20%',
            'taux' => 20,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
            'boutique_id' => $this->boutique->id,
        ]);
    }

    public function test_parametres_tva_edit_page_loads(): void
    {
        $tva = Tva::create([
            'boutique_id' => $this->boutique->id,
            'code' => 'TVA10',
            'libelle' => 'TVA 10%',
            'taux' => 10,
            'type' => 'reduit',
            'actif' => true,
            'est_defaut_vente' => false,
            'est_defaut_achat' => false,
        ]);

        $response = $this->get("/parametres/tva/{$tva->id}/edit");
        $response->assertStatus(200);
    }

    public function test_parametres_tva_update_record(): void
    {
        $tva = Tva::create([
            'boutique_id' => $this->boutique->id,
            'code' => 'TVA10',
            'libelle' => 'TVA 10%',
            'taux' => 10,
            'type' => 'reduit',
            'actif' => true,
            'est_defaut_vente' => false,
            'est_defaut_achat' => false,
        ]);

        $response = $this->put("/parametres/tva/{$tva->id}", [
            'code' => 'TVA10',
            'libelle' => 'TVA 10% Modifiée',
            'taux' => 10.5,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
        ]);

        $response->assertRedirect('/parametres/tva');
        $response->assertSessionHas('success');

        // Verify the TVA was actually updated in the database
        $this->assertDatabaseHas('tvas', [
            'id' => $tva->id,
            'libelle' => 'TVA 10% Modifiée',
            'taux' => 10.5,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
        ]);
    }

    public function test_parametres_tva_destroy(): void
    {
        $tva = Tva::create([
            'boutique_id' => $this->boutique->id,
            'code' => 'TVA5',
            'libelle' => 'TVA 5%',
            'taux' => 5,
            'type' => 'particulier',
            'actif' => true,
            'est_defaut_vente' => false,
            'est_defaut_achat' => false,
        ]);

        $response = $this->delete("/parametres/tva/{$tva->id}");

        $response->assertRedirect('/parametres/tva');
        $response->assertSessionHas('success');

        // Verify the TVA was actually deleted from the database
        $this->assertDatabaseMissing('tvas', [
            'id' => $tva->id,
        ]);
    }

    public function test_parametres_tva_exclusive_default_vente(): void
    {
        // Create first TVA as default vente
        $tva1 = Tva::create([
            'boutique_id' => $this->boutique->id,
            'code' => 'TVA20',
            'libelle' => 'TVA 20%',
            'taux' => 20,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
        ]);

        // Create second TVA as default vente - should remove default from first
        $response = $this->post('/parametres/tva', [
            'code' => 'TVA15',
            'libelle' => 'TVA 15%',
            'taux' => 15,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => true,
            'est_defaut_achat' => false,
        ]);

        $response->assertRedirect('/parametres/tva');

        // Verify only the second TVA is default vente
        $this->assertDatabaseHas('tvas', [
            'id' => $tva1->id,
            'est_defaut_vente' => false,
        ]);

        $this->assertDatabaseHas('tvas', [
            'code' => 'TVA15',
            'est_defaut_vente' => true,
        ]);
    }

    public function test_parametres_tva_exclusive_default_achat(): void
    {
        // Create first TVA as default achat
        $tva1 = Tva::create([
            'boutique_id' => $this->boutique->id,
            'code' => 'TVA20',
            'libelle' => 'TVA 20%',
            'taux' => 20,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => false,
            'est_defaut_achat' => true,
        ]);

        // Create second TVA as default achat - should remove default from first
        $response = $this->post('/parametres/tva', [
            'code' => 'TVA15',
            'libelle' => 'TVA 15%',
            'taux' => 15,
            'type' => 'normal',
            'actif' => true,
            'est_defaut_vente' => false,
            'est_defaut_achat' => true,
        ]);

        $response->assertRedirect('/parametres/tva');

        // Verify only the second TVA is default achat
        $this->assertDatabaseHas('tvas', [
            'id' => $tva1->id,
            'est_defaut_achat' => false,
        ]);

        $this->assertDatabaseHas('tvas', [
            'code' => 'TVA15',
            'est_defaut_achat' => true,
        ]);
    }

    /**
     * Test API endpoints
     */
    public function test_api_boutique_current(): void
    {
        $response = $this->get('/api/boutique/current');
        $response->assertStatus(200);
    }

    public function test_api_produits_search(): void
    {
        $response = $this->get('/api/produits/search?q=test');
        $response->assertStatus(200);
    }

    public function test_api_clients_search(): void
    {
        $response = $this->get('/api/clients/search?q=test');
        $response->assertStatus(200);
    }

    public function test_api_fournisseurs_search(): void
    {
        $response = $this->get('/api/fournisseurs/search?q=test');
        $response->assertStatus(200);
    }

    public function test_api_categories_search(): void
    {
        $response = $this->get('/api/categories/search?q=test');
        $response->assertStatus(200);
    }

    public function test_api_stock_check(): void
    {
        $response = $this->get("/api/stock/check/{$this->produit->id}/{$this->boutique->id}");
        $response->assertStatus(200);
    }

    public function test_api_dashboard_widgets(): void
    {
        $response = $this->get('/api/dashboard/widgets');
        $response->assertStatus(200);
    }
}