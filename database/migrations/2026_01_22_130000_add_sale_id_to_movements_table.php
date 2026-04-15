<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->foreignId('sale_id')->nullable()->after('product_id')->constrained('sales')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sale_id');
        });
    }
};
