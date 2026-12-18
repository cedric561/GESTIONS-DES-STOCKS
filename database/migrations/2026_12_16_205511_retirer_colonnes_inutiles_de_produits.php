<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Retirer les clés étrangères de categorie_id et marque_id
        foreach (['categorie_id', 'marque_id'] as $colonne) {
            foreach (Schema::getForeignKeys('produits') as $cle) {
                if (in_array($colonne, $cle['columns'], true)) {
                    Schema::table('produits', fn (Blueprint $t) => $t->dropForeign($cle['name']));
                }
            }
        }

        // 2) Retirer les colonnes, seulement si elles existent
        foreach (['categorie_id', 'marque_id', 'code', 'code_barre', 'reference'] as $colonne) {
            if (Schema::hasColumn('produits', $colonne)) {
                Schema::table('produits', fn (Blueprint $t) => $t->dropColumn($colonne));
            }
        }
    }

    public function down(): void
    {
        // Volontairement vide : suppression définitive.
    }
};