<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->tinyInteger('is_active')->after('description')->default(\App\Models\System\Role::IS_ACTIVE);
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->string('module')->after('description')->nullable();
            $table->string('group')->after('module')->nullable();
            $table->tinyInteger('is_active')->after('group')->default(\App\Models\System\Permission::IS_ACTIVE);
            $table->integer('sort')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            //
        });
    }
};
