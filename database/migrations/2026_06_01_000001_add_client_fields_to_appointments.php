<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Client info (sans table customers distincte)
            if (!Schema::hasColumn('appointments', 'client_nom')) {
                $table->string('client_nom')->after('id')->default('');
            }
            if (!Schema::hasColumn('appointments', 'client_telephone')) {
                $table->string('client_telephone')->nullable()->after('client_nom');
            }
            if (!Schema::hasColumn('appointments', 'remise')) {
                $table->decimal('remise', 8, 2)->default(0)->after('statut')
                      ->comment('Remise en MRU (montant fixe)');
            }
            if (!Schema::hasColumn('appointments', 'statut_paiement')) {
                $table->enum('statut_paiement', ['en_attente', 'paye'])
                      ->default('en_attente')->after('remise');
            }
            if (!Schema::hasColumn('appointments', 'note')) {
                $table->text('note')->nullable()->after('statut_paiement');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['client_nom', 'client_telephone', 'remise', 'statut_paiement', 'note']);
        });
    }
};
