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
        Schema::table('produits', function (Blueprint $table) {
            // Add reference field (from forms)
            if (!Schema::hasColumn('produits', 'reference')) {
                $table->string('reference')->nullable()->after('nom');
            }

            // Add est_service field (from forms - checkbox)
            if (!Schema::hasColumn('produits', 'est_service')) {
                $table->boolean('est_service')->default(false)->after('gerez_stock');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            if (Schema::hasColumn('produits', 'reference')) {
                $table->dropColumn('reference');
            }
            if (Schema::hasColumn('produits', 'est_service')) {
                $table->dropColumn('est_service');
            }
        });
    }
};
