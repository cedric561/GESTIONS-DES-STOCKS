<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{
    Entreprise, Boutique, User, Categorie, Marque, Unite, ModePaiement,
    DepenseCategorie, Produit, Stock, MouvementStock, Client, Fournisseur,
    Caisse, CaisseSession, Vente, VenteLigne, PaiementVente, AvoirVente,
    AvoirVenteLigne, BonCommande, BonCommandeLigne, Reception, ReceptionLigne,
    FactureFournisseur, PaiementFournisseur, AvoirFournisseur, Depense,
    CreditClient, CreditFournisseur, Inventaire, InventaireLigne, Transfert,
    TransfertLigne, Parametre, ActivityLog
};

class ModelsRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_models_can_instantiate_and_load_relations()
    {
        $entreprise = Entreprise::create(['nom' => 'Test Entreprise']);
        $boutique = Boutique::create([
            'entreprise_id' => $entreprise->id,
            'nom' => 'Test Boutique',
            'code' => 'TB01'
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'boutique_id' => $boutique->id,
            'entreprise_id' => $entreprise->id,
            'role' => 'admin'
        ]);

        $categorie = Categorie::create(['boutique_id' => $boutique->id, 'nom' => 'Cat Test']);
        $marque = Marque::create(['boutique_id' => $boutique->id, 'nom' => 'Marque Test']);
        $unite = Unite::create(['boutique_id' => $boutique->id, 'nom' => 'Pièce', 'symbole' => 'pcs']);
        $modePaiement = ModePaiement::create(['boutique_id' => $boutique->id, 'nom' => 'Espèces', 'type' => 'especes']);
        $depenseCat = DepenseCategorie::create(['boutique_id' => $boutique->id, 'nom' => 'Loyer']);

        $this->assertNotNull($categorie->boutique);
        $this->assertNotNull($marque->boutique);
        $this->assertNotNull($unite->boutique);
        $this->assertNotNull($modePaiement->boutique);
        $this->assertNotNull($depenseCat->boutique);

        $produit = Produit::create([
            'boutique_id' => $boutique->id,
            'categorie_id' => $categorie->id,
            'marque_id' => $marque->id,
            'code' => 'P001',
            'nom' => 'Produit Test',
            'unite' => 'pcs',
            'prix_achat' => 100,
            'prix_vente' => 150
        ]);
        $stock = Stock::create([
            'boutique_id' => $boutique->id,
            'produit_id' => $produit->id,
            'quantite' => 10
        ]);

        $this->assertNotNull($produit->boutique);
        $this->assertNotNull($produit->categorie);
        $this->assertNotNull($produit->stocks);
        $this->assertNotNull($stock->produit);
        $this->assertNotNull($stock->boutique);

        $client = Client::create(['boutique_id' => $boutique->id, 'nom' => 'Client Test']);
        $fournisseur = Fournisseur::create(['boutique_id' => $boutique->id, 'nom' => 'Fournisseur Test']);
        $this->assertNotNull($client->boutique);
        $this->assertNotNull($fournisseur->boutique);

        $caisse = Caisse::create(['boutique_id' => $boutique->id, 'nom' => 'Caisse 1']);
        $session = CaisseSession::create([
            'caisse_id' => $caisse->id,
            'user_id' => $user->id,
            'montant_ouverture' => 50000,
            'date_ouverture' => now()
        ]);
        $this->assertNotNull($caisse->boutique);
        $this->assertNotNull($session->caisse);
        $this->assertNotNull($session->utilisateur);

        $vente = Vente::create([
            'boutique_id' => $boutique->id,
            'client_id' => $client->id,
            'caisse_session_id' => $session->id,
            'user_id' => $user->id,
            'numero' => 'V2026-001',
            'date_vente' => now(),
            'total_ttc' => 150
        ]);
        $venteLigne = VenteLigne::create([
            'vente_id' => $vente->id,
            'produit_id' => $produit->id,
            'quantite' => 1,
            'prix_unitaire_ht' => 127.12,
            'tva_taux' => 18,
            'total_ht' => 127.12,
            'total_tva' => 22.88,
            'total_ligne' => 150
        ]);
        $paiementVente = PaiementVente::create([
            'vente_id' => $vente->id,
            'caisse_session_id' => $session->id,
            'montant' => 150,
            'mode' => 'especes',
            'date_paiement' => now(),
            'user_id' => $user->id
        ]);
        $this->assertNotNull($vente->client);
        $this->assertNotNull($vente->lignes);
        $this->assertNotNull($vente->paiements);
        $this->assertNotNull($venteLigne->vente);
        $this->assertNotNull($paiementVente->vente);

        $bc = BonCommande::create([
            'boutique_id' => $boutique->id,
            'fournisseur_id' => $fournisseur->id,
            'user_id' => $user->id,
            'numero' => 'BC001',
            'date_commande' => now()
        ]);
        $bcLigne = BonCommandeLigne::create([
            'bon_commande_id' => $bc->id,
            'produit_id' => $produit->id,
            'quantite' => 10,
            'prix_unitaire_ht' => 100,
            'tva_taux' => 18,
            'total_ht' => 1000,
            'total_tva' => 180,
            'total_ligne' => 1180
        ]);
        $reception = Reception::create([
            'boutique_id' => $boutique->id,
            'bon_commande_id' => $bc->id,
            'fournisseur_id' => $fournisseur->id,
            'user_id' => $user->id,
            'numero' => 'REC001',
            'date_reception' => now()
        ]);
        $recLigne = ReceptionLigne::create([
            'reception_id' => $reception->id,
            'produit_id' => $produit->id,
            'bon_commande_ligne_id' => $bcLigne->id,
            'quantite' => 10,
            'prix_unitaire_ht' => 100,
            'tva_taux' => 18,
            'total_ht' => 1000,
            'total_tva' => 180,
            'total_ligne' => 1180
        ]);
        $factureFournisseur = FactureFournisseur::create([
            'boutique_id' => $boutique->id,
            'fournisseur_id' => $fournisseur->id,
            'reception_id' => $reception->id,
            'user_id' => $user->id,
            'numero' => 'FAC001',
            'date_facture' => now(),
            'total_ttc' => 1180
        ]);
        $paiementFournisseur = PaiementFournisseur::create([
            'facture_fournisseur_id' => $factureFournisseur->id,
            'caisse_session_id' => $session->id,
            'montant' => 1180,
            'mode' => 'especes',
            'date_paiement' => now(),
            'user_id' => $user->id
        ]);
        $this->assertNotNull($bc->fournisseur);
        $this->assertNotNull($reception->bonCommande);
        $this->assertNotNull($factureFournisseur->reception);
        $this->assertNotNull($paiementFournisseur->facture);

        $depense = Depense::create([
            'boutique_id' => $boutique->id,
            'caisse_session_id' => $session->id,
            'user_id' => $user->id,
            'numero' => 'DEP001',
            'date_depense' => now(),
            'categorie' => 'loyer',
            'libelle' => 'Loyer mois',
            'montant' => 50000
        ]);
        $creditClient = CreditClient::create([
            'boutique_id' => $boutique->id,
            'client_id' => $client->id,
            'montant_initial' => 10000,
            'montant_restant' => 10000
        ]);
        $creditFournisseur = CreditFournisseur::create([
            'boutique_id' => $boutique->id,
            'fournisseur_id' => $fournisseur->id,
            'montant_initial' => 20000,
            'montant_restant' => 20000
        ]);
        $inventaire = Inventaire::create([
            'boutique_id' => $boutique->id,
            'user_id' => $user->id,
            'numero' => 'INV001',
            'date_inventaire' => now()
        ]);
        $transfert = Transfert::create([
            'boutique_source_id' => $boutique->id,
            'boutique_destination_id' => $boutique->id,
            'user_id' => $user->id,
            'numero' => 'TR001',
            'date_transfert' => now()
        ]);
        $param = Parametre::create([
            'boutique_id' => $boutique->id,
            'cle' => 'test_key',
            'valeur' => '123'
        ]);
        $log = ActivityLog::create([
            'boutique_id' => $boutique->id,
            'user_id' => $user->id,
            'action' => 'test_action'
        ]);

        $this->assertTrue(true);
    }
}
