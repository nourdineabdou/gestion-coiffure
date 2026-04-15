<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('service_sale')) {
            Schema::create('service_sale', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sale_id');
                $table->unsignedBigInteger('service_id');
                $table->decimal('price', 10, 2)->default(0);
                $table->timestamps();

                if (Schema::hasTable('sales')) {
                    $table->foreign('sale_id')->references('id')->on('sales')->onDelete('cascade');
                }
                if (Schema::hasTable('services')) {
                    $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_sale');
    }
};
