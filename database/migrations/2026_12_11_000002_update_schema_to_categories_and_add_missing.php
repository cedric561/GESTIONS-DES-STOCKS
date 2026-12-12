<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename table familles to categories
        if (Schema::hasTable('familles') && !Schema::hasTable('categories')) {
            Schema::rename('familles', 'categories');
        }

        // 2. Rename famille_id to categorie_id in produits table if needed
        if (Schema::hasColumn('produits', 'famille_id') && !Schema::hasColumn('produits', 'categorie_id')) {
            Schema::table('produits', function (Blueprint $table) {
                // Drop foreign key if exists (Laravel naming convention)
                $table->dropForeign(['famille_id']);
                $table->renameColumn('famille_id', 'categorie_id');
            });
            // Re-add foreign key constraint pointing to categories
            Schema::table('produits', function (Blueprint $table) {
                $table->foreign('categorie_id')->references('id')->on('categories')->nullOnDelete();
            });
        }

        // 3. Add missing tables
        if (!Schema::hasTable('marques')) {
            Schema::create('marques', function (Blueprint $table) {
                $table->id();
                $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
                $table->string('nom');
                $table->text('description')->nullable();
                $table->string('code')->nullable();
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('unites')) {
            Schema::create('unites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
                $table->string('nom');
                $table->string('symbole');
                $table->text('description')->nullable();
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('modes_paiement')) {
            Schema::create('modes_paiement', function (Blueprint $table) {
                $table->id();
                $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
                $table->string('nom');
                $table->string('code')->nullable();
                $table->string('type')->default('especes');
                $table->decimal('frais_taux', 5, 2)->default(0);
                $table->boolean('actif')->default(true);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('depense_categories')) {
            Schema::create('depense_categories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
                $table->string('nom');
                $table->string('code')->nullable();
                $table->text('description')->nullable();
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
        }

        // 4. Add marque_id to produits if missing
        if (!Schema::hasColumn('produits', 'marque_id')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->foreignId('marque_id')->nullable()->after('categorie_id')->constrained('marques')->nullOnDelete();
            });
        }

        // 5. Add categorie_id to depenses if missing
        if (!Schema::hasColumn('depenses', 'categorie_id')) {
            Schema::table('depenses', function (Blueprint $table) {
                $table->foreignId('categorie_id')->nullable()->after('user_id')->constrained('depense_categories')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('depenses', 'categorie_id')) {
            Schema::table('depenses', function (Blueprint $table) {
                $table->dropForeign(['categorie_id']);
                $table->dropColumn('categorie_id');
            });
        }

        if (Schema::hasColumn('produits', 'marque_id')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->dropForeign(['marque_id']);
                $table->dropColumn('marque_id');
            });
        }

        Schema::dropIfExists('depense_categories');
        Schema::dropIfExists('modes_paiement');
        Schema::dropIfExists('unites');
        Schema::dropIfExists('marques');

               if (Schema::hasTable('categories') && !Schema::hasTable('familles')) {
            Schema::rename('categories', 'familles');
        }

        if (Schema::hasColumn('produits', 'categorie_id')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->dropForeign(['categorie_id']);
                $table->renameColumn('categorie_id', 'famille_id');
                $table->foreign('famille_id')->references('id')->on('familles')->nullOnDelete();
            });
        }
    }
};
