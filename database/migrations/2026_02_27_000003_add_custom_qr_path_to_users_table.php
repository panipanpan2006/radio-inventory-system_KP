<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'custom_qr_path')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('custom_qr_path')->nullable()->after('profile_photo_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'custom_qr_path')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('custom_qr_path');
            });
        }
    }
};
