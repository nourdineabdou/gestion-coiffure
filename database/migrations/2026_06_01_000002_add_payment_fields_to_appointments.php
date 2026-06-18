<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'mode_paiement')) {
                $table->enum('mode_paiement', ['cash', 'bankili', 'masrivi'])
                      ->nullable()->after('statut_paiement');
            }
            if (!Schema::hasColumn('appointments', 'sale_id')) {
                $table->unsignedBigInteger('sale_id')->nullable()->after('mode_paiement');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['mode_paiement', 'sale_id']);
        });
    }
};
