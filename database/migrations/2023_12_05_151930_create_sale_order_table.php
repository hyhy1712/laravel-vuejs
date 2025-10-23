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
        Schema::create('sale_order', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 200);
            $table->string('receiver_phone', 200);
            $table->integer('user_id')->default(1);
            $table->timestamp('order_date');
            $table->integer('status')->default(0);
            $table->text('address');
            $table->integer('province_id');
            $table->integer('district_id');
            $table->integer('payment_method');
            $table->integer('fot_id');
            $table->string('reference_code')->nullable();
            $table->string('order_code', 200);
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->string('discount_list')->nullable();
            $table->integer('department_id');
            $table->integer('bitrix_order_id')->nullable();
            $table->integer('children_id')->nullable();
            $table->string('order_type', 200);
            $table->integer('contact_id')->nullable();
            $table->integer('payment_status')->default(0);
            $table->integer('campaign_id');
            $table->string('customer_name', 200);
            $table->decimal('price', 20, 2)->default(0);
            $table->decimal('discount_rate', 12, 4)->default(0);
            $table->decimal('discount', 20, 2)->default(0);
            $table->decimal('total_payment', 20, 2)->default(0);
            $table->integer('order_change_id')->nullable();
            $table->decimal('change_amount', 20, 2)->default(0);
            $table->decimal('payment_discount', 20, 2)->default(0);
            $table->decimal('money_received', 20, 2)->default(0);
            $table->text('sale_note')->nullable();
            $table->text('account_note')->nullable();
            $table->text('delivery_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_order');
    }
};
