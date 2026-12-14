<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tvas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('libelle');
            $table->decimal('taux', 5, 2)->default(18.00);
            $table->string('type')->default('normal'); // normal, reduit, particulier
            $table->boolean('actif')->default(true);
            $table->boolean('est_defaut_vente')->default(false);
            $table->boolean('est_defaut_achat')->default(false);
            $table->timestamps();
            $table->unique(['boutique_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tvas');
    }
};