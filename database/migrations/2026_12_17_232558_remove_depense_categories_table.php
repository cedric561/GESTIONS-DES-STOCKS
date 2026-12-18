<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Supprimer la relation et la colonne categorie_id
        if (Schema::hasColumn('depenses', 'categorie_id')) {
            Schema::table('depenses', function (Blueprint $table) {
                $table->dropForeign(['categorie_id']);
                $table->dropColumn('categorie_id');
            });
        }

        // Supprimer la table des catégories
        Schema::dropIfExists('depense_categories');
    }

    public function down(): void
    {
        Schema::create('depense_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::table('depenses', function (Blueprint $table) {
            $table->foreignId('categorie_id')
                ->nullable()
                ->constrained('depense_categories')
                ->nullOnDelete();
        });
    }
};