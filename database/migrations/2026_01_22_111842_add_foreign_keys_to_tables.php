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
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->foreign('type_id')->references('id')->on('equipment_types')->onDelete('cascade');
            $table->foreign('status_id')->references('id')->on('equipment_statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeign(['type_id']);
            $table->dropForeign(['status_id']);
        });
    }
};
