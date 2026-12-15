<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('prenom')->nullable()->after('nom');
            $table->string('ville')->nullable()->after('adresse');
            $table->string('code_postal')->nullable()->after('ville');
            $table->foreignId('boutique_preferee_id')->nullable()->constrained('boutiques')->nullOnDelete()->after('code_postal');
            $table->decimal('plafond_credit', 15, 2)->default(0)->after('boutique_preferee_id');
            $table->integer('delai_paiement')->default(30)->after('plafond_credit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'prenom',
                'ville',
                'code_postal',
                'boutique_preferee_id',
                'plafond_credit',
                'delai_paiement',
            ]);
        });
    }
};
