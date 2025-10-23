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
        Schema::create('delivery_notes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('phone', 200)->nullable();
            $table->bigInteger('province_id')->unsigned();
            $table->bigInteger('district_id')->unsigned();
            $table->text('address')->nullable();
            $table->integer('status')->unsigned();
            $table->integer('payment_method')->unsigned();
            $table->integer('shipping_carrier')->unsigned();
            $table->text('notes')->nullable();
            $table->date('order_date')->nullable();
            $table->string('delivery_order_code', 200)->nullable();
            $table->string('reference_code', 200)->nullable();
            $table->bigInteger('sale_order_id')->unsigned();
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned();
            $table->bigInteger('user_care_id')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_notes');
    }
};
