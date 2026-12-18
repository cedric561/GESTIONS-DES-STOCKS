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
       Schema::create('paiement_credit_clients', function (Blueprint $table) {
            $table->id();

            $table->foreignId('credit_client_id')
                ->constrained('credits_clients')
                ->cascadeOnDelete();

            $table->decimal('montant', 15, 2);

            $table->date('date_paiement');

            $table->string('mode_paiement')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiement_credit_clients');
    }
};
