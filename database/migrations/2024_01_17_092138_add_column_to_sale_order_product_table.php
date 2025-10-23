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
        Schema::table('sale_order_product', function (Blueprint $table) {
            $table->string('product_code', 200);
            $table->integer('is_gen_code');
            $table->decimal('tax_rate', 20, 2)->default(0);
            $table->decimal('tax_value', 20, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_order_product', function (Blueprint $table) {
            //
        });
    }
};
