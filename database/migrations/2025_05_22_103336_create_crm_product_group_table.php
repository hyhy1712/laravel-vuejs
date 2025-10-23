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
        Schema::create('product_group', function (Blueprint $table) {
            $table->id(); // ID
            $table->string('name'); // Tên nhóm
            $table->string('code')->unique(); // Mã nhóm
            $table->boolean('status')->default(true); // Trạng thái
            $table->unsignedBigInteger('created_by')->nullable(); // Người tạo
            $table->unsignedBigInteger('updated_by')->nullable(); // Người cập nhật
            $table->unsignedBigInteger('bitrix_id')->nullable(); // ID Bitrix
            $table->timestamps(); // Tạo created_at và updated_at tự động

            $table->index('code');
            $table->index('bitrix_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_product_group');
    }
};
