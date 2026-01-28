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
            $table->string('nik', 20)->unique()->after('id');
            $table->unsignedBigInteger('role_id')->default(4)->after('email');
            $table->boolean('is_active')->default(false)->after('remember_token');
            $table->string('phone', 20)->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'role_id', 'is_active', 'phone']);
        });
    }
};
