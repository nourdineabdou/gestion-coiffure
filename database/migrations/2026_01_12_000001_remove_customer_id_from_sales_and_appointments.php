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
        // Remove foreign keys and columns referencing customers
        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                if (Schema::hasColumn('appointments', 'customer_id')) {
                    try { $table->dropForeign(['customer_id']); } catch (\Throwable $e) {}
                    $table->dropColumn('customer_id');
                }
            });
        }

        if (Schema::hasTable('sales')) {
            Schema::table('sales', function (Blueprint $table) {
                if (Schema::hasColumn('sales', 'customer_id')) {
                    try { $table->dropForeign(['customer_id']); } catch (\Throwable $e) {}
                    $table->dropColumn('customer_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                if (!Schema::hasColumn('appointments', 'customer_id')) {
                    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
                }
            });
        }

        if (Schema::hasTable('sales')) {
            Schema::table('sales', function (Blueprint $table) {
                if (!Schema::hasColumn('sales', 'customer_id')) {
                    $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
                }
            });
        }
    }
};
