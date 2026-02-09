<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('return_details')) {
            return;
        }

        Schema::table('return_details', function (Blueprint $table) {
            if (!Schema::hasColumn('return_details', 'damage_photo_path')) {
                $table->string('damage_photo_path')->nullable()->after('damage_description');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('return_details')) {
            return;
        }

        Schema::table('return_details', function (Blueprint $table) {
            if (Schema::hasColumn('return_details', 'damage_photo_path')) {
                $table->dropColumn('damage_photo_path');
            }
        });
    }
};
