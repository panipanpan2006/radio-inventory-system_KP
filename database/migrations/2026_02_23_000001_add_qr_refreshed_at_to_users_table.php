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
        if (!Schema::hasColumn('users', 'qr_refreshed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('qr_refreshed_at')->nullable()->after('qr_code_data');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'qr_refreshed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('qr_refreshed_at');
            });
        }
    }
};
