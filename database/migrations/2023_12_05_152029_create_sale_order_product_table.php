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
        Schema::create('sale_order_product', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('sale_order_id')->unsigned();
            $table->integer('line_number');
            $table->integer('product_id');
            $table->integer('bitrix_product_id')->nullable();
            $table->string('product_type', 200);
            $table->integer('number_day')->default(0);
            $table->text('active_code')->nullable();
            $table->text('serial_number')->nullable();
            $table->decimal('price', 20, 2)->default(0);
            $table->integer('quantity')->default(0);
            $table->decimal('discount_rate', 12, 4)->default(0);
            $table->decimal('discount', 20, 2)->default(0);
            $table->decimal('total', 20, 2)->default(0);
            $table->string('upsale_extend_id', 200)->nullable();
            $table->string('product_gift', 200)->nullable();
            $table->integer('is_gift');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_order_product');
    }
};
