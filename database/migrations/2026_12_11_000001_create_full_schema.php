<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Entreprises
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('sigle')->nullable();
            $table->text('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('site_web')->nullable();
            $table->string('rc_numero')->nullable();
            $table->string('nif_numero')->nullable();
            $table->string('ncc_numero')->nullable();
            $table->string('logo')->nullable();
            $table->string('statut')->default('actif');
            $table->timestamps();
        });

        // Boutiques
        Schema::create('boutiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('code')->unique();
            $table->text('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('gerant_nom')->nullable();
            $table->string('statut')->default('actif');
            $table->json('config_tva')->nullable();
            $table->json('config_devise')->nullable();
            $table->timestamps();
        });

        // Update users table to add boutique_id and entreprise_id
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('entreprise_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('boutique_id')->nullable()->constrained()->nullOnDelete();
            $table->string('telephone')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->boolean('actif')->default(true);
        });

        // Familles produits
        Schema::create('familles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('code')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // Produits
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('famille_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('unite')->default('pcs');
            $table->decimal('prix_achat', 15, 2)->default(0);
            $table->decimal('prix_vente', 15, 2)->default(0);
            $table->decimal('prix_vente_ttc', 15, 2)->default(0);
            $table->decimal('tva_taux', 5, 2)->default(18.00);
            $table->integer('seuil_alerte')->default(5);
            $table->integer('stock_max')->nullable();
            $table->string('code_barre')->nullable();
            $table->string('image')->nullable();
            $table->boolean('actif')->default(true);
            $table->integer('stock_disponible')->default(0);
            $table->boolean('gerez_stock')->default(true);
            $table->timestamps();
        });

        // Stocks
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite', 15, 3)->default(0);
            $table->decimal('quantite_reservee', 15, 3)->default(0);
            $table->decimal('prix_moyen_achat', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['boutique_id', 'produit_id']);
        });

        // Mouvements stock
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // entree, sortie, transfert, ajustement, inventaire
            $table->string('reference_type')->nullable(); // vente, achat, bon_commande, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('quantite', 15, 3);
            $table->decimal('prix_unitaire', 15, 2)->nullable();
            $table->text('motif')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // Fournisseurs
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('code')->nullable();
            $table->text('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_nom')->nullable();
            $table->string('rc_numero')->nullable();
            $table->string('nif_numero')->nullable();
            $table->string('rib')->nullable();
            $table->string('banque')->nullable();
            $table->decimal('encours_max', 15, 2)->default(0);
            $table->string('statut')->default('actif');
            $table->timestamps();
        });

        // Clients
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('code')->nullable();
            $table->text('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('type')->default('particulier'); // particulier, entreprise
            $table->string('rc_numero')->nullable();
            $table->string('nif_numero')->nullable();
            $table->decimal('encours_max', 15, 2)->default(0);
            $table->string('statut')->default('actif');
            $table->timestamps();
        });

        // Caisses
        Schema::create('caisses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('code')->nullable();
            $table->string('type')->default('principale'); // principale, secondaire, mobile
            $table->decimal('solde_initial', 15, 2)->default(0);
            $table->string('devise')->default('XOF');
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // Caisse sessions
        Schema::create('caisse_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caisse_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('montant_ouverture', 15, 2)->default(0);
            $table->decimal('montant_fermeture', 15, 2)->nullable();
            $table->decimal('ecart', 15, 2)->nullable();
            $table->timestamp('date_ouverture');
            $table->timestamp('date_fermeture')->nullable();
            $table->string('statut')->default('ouverte'); // ouverte, fermee, cloturee
            $table->text('observations')->nullable();
            $table->timestamps();
        });

        // Ventes
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('caisse_session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('numero')->unique();
            $table->date('date_vente');
            $table->string('statut')->default('brouillon'); // brouillon, en_attente, validee, annulee
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->decimal('remise', 15, 2)->default(0);
            $table->decimal('montant_paye', 15, 2)->default(0);
            $table->decimal('montant_du', 15, 2)->default(0);
            $table->string('mode_paiement')->default('especes'); // especes, carte, cheque, virement, mobile, mixte
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Vente lignes
        Schema::create('vente_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite', 15, 3);
            $table->decimal('prix_unitaire_ht', 15, 2);
            $table->decimal('tva_taux', 5, 2);
            $table->decimal('remise', 15, 2)->default(0);
            $table->decimal('total_ht', 15, 2);
            $table->decimal('total_tva', 15, 2);
            $table->decimal('total_ligne', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Paiements vente
        Schema::create('paiements_vente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('caisse_session_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('montant', 15, 2);
            $table->string('mode'); // especes, carte, cheque, virement, mobile
            $table->string('reference')->nullable();
            $table->date('date_paiement');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Avoirs vente
        Schema::create('avoirs_vente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_avoir');
            $table->string('motif'); // retour, erreur, commercial, autre
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->string('statut')->default('brouillon'); // brouillon, validee, annulee
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Avoir vente lignes
        Schema::create('avoir_vente_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('avoir_vente_id')->constrained('avoirs_vente')->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite', 15, 3);
            $table->decimal('prix_unitaire_ht', 15, 2);
            $table->decimal('tva_taux', 5, 2);
            $table->decimal('total_ht', 15, 2);
            $table->decimal('total_tva', 15, 2);
            $table->decimal('total_ligne', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Achats (Bons de commande fournisseur)
        Schema::create('bons_commande', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_commande');
            $table->date('date_prevue_livraison')->nullable();
            $table->string('statut')->default('brouillon'); // brouillon, envoye, recu_partiel, recu_total, annule
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Bon commande lignes
        Schema::create('bon_commande_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bon_commande_id')->constrained('bons_commande')->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite', 15, 3);
            $table->decimal('prix_unitaire_ht', 15, 2);
            $table->decimal('tva_taux', 5, 2);
            $table->decimal('total_ht', 15, 2);
            $table->decimal('total_tva', 15, 2);
            $table->decimal('total_ligne', 15, 2);
            $table->decimal('quantite_recue', 15, 3)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Réceptions (Entrées stock)
        Schema::create('receptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained('boutiques')->cascadeOnDelete();
            $table->foreignId('bon_commande_id')->nullable()->constrained('bons_commande')->nullOnDelete();
            $table->foreignId('fournisseur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_reception');
            $table->string('statut')->default('brouillon'); // brouillon, validee, annulee
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Reception lignes
        Schema::create('reception_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reception_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bon_commande_ligne_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('quantite', 15, 3);
            $table->decimal('prix_unitaire_ht', 15, 2);
            $table->decimal('tva_taux', 5, 2);
            $table->decimal('total_ht', 15, 2);
            $table->decimal('total_tva', 15, 2);
            $table->decimal('total_ligne', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Factures fournisseur (Achats)
        Schema::create('factures_fournisseur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reception_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->string('numero_fournisseur')->nullable();
            $table->date('date_facture');
            $table->date('date_echeance')->nullable();
            $table->string('statut')->default('brouillon'); // brouillon, en_attente, validee, payee, annulee
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->decimal('montant_paye', 15, 2)->default(0);
            $table->decimal('montant_du', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Paiements fournisseur
        Schema::create('paiements_fournisseur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_fournisseur_id')->constrained('factures_fournisseur')->cascadeOnDelete();
            $table->foreignId('caisse_session_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('montant', 15, 2);
            $table->string('mode'); // especes, carte, cheque, virement, mobile
            $table->string('reference')->nullable();
            $table->date('date_paiement');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Avoirs fournisseur
        Schema::create('avoirs_fournisseur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('facture_fournisseur_id')->constrained('factures_fournisseur')->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_avoir');
            $table->string('motif'); // retour, erreur, commercial, autre
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->string('statut')->default('brouillon'); // brouillon, validee, annulee
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Dépenses
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('caisse_session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_depense');
            $table->string('categorie'); // loyer, electricite, transport, marketing, autre
            $table->string('libelle');
            $table->decimal('montant', 15, 2);
            $table->string('mode_paiement')->default('especes');
            $table->string('reference')->nullable();
            $table->string('statut')->default('validee'); // brouillon, validee, annulee
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Crédits clients
        Schema::create('credits_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vente_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('montant_initial', 15, 2);
            $table->decimal('montant_restant', 15, 2);
            $table->date('date_echeance')->nullable();
            $table->string('statut')->default('en_cours'); // en_cours, solde, en_retard, annule
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Crédits fournisseurs
        Schema::create('credits_fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('facture_fournisseur_id')->nullable()->constrained('factures_fournisseur')->nullOnDelete();
            $table->decimal('montant_initial', 15, 2);
            $table->decimal('montant_restant', 15, 2);
            $table->date('date_echeance')->nullable();
            $table->string('statut')->default('en_cours'); // en_cours, solde, en_retard, annule
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Inventaires
        Schema::create('inventaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_inventaire');
            $table->string('statut')->default('brouillon'); // brouillon, en_cours, termine, valide
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Inventaire lignes
        Schema::create('inventaire_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventaire_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite_systeme', 15, 3);
            $table->decimal('quantite_physique', 15, 3);
            $table->decimal('ecart', 15, 3);
            $table->decimal('valeur_ecart', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Transferts stock
        Schema::create('transferts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_source_id')->constrained('boutiques')->cascadeOnDelete();
            $table->foreignId('boutique_destination_id')->constrained('boutiques')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->date('date_transfert');
            $table->string('statut')->default('brouillon'); // brouillon, en_attente, expedie, recu, annule
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Transfert lignes
        Schema::create('transfert_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantite', 15, 3);
            $table->decimal('quantite_recue', 15, 3)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Paramètres
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('cle');
            $table->text('valeur')->nullable();
            $table->string('type')->default('string'); // string, integer, decimal, boolean, json, array
            $table->string('groupe')->default('general');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['boutique_id', 'cle']);
        });

        // Logs activité
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('modele')->nullable();
            $table->unsignedBigInteger('modele_id')->nullable();
            $table->json('anciennes_valeurs')->nullable();
            $table->json('nouvelles_valeurs')->nullable();
            $table->string('ip')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('parametres');
        Schema::dropIfExists('transfert_lignes');
        Schema::dropIfExists('transferts');
        Schema::dropIfExists('inventaire_lignes');
        Schema::dropIfExists('inventaires');
        Schema::dropIfExists('credits_fournisseurs');
        Schema::dropIfExists('credits_clients');
        Schema::dropIfExists('depenses');
        Schema::dropIfExists('avoirs_fournisseur');
        Schema::dropIfExists('paiements_fournisseur');
        Schema::dropIfExists('factures_fournisseur');
        Schema::dropIfExists('reception_lignes');
        Schema::dropIfExists('receptions');
        Schema::dropIfExists('bon_commande_lignes');
        Schema::dropIfExists('bons_commande');
        Schema::dropIfExists('avoir_vente_lignes');
        Schema::dropIfExists('avoirs_vente');
        Schema::dropIfExists('paiements_vente');
        Schema::dropIfExists('vente_lignes');
        Schema::dropIfExists('ventes');
        Schema::dropIfExists('caisse_sessions');
        Schema::dropIfExists('caisses');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('fournisseurs');
        Schema::dropIfExists('mouvements_stock');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('produits');
        Schema::dropIfExists('familles');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['entreprise_id']);
            $table->dropForeign(['boutique_id']);
            $table->dropColumn(['entreprise_id', 'boutique_id', 'role', 'telephone', 'avatar', 'last_login_at', 'actif']);
        });
        Schema::dropIfExists('boutiques');
        Schema::dropIfExists('entreprises');
    }
};