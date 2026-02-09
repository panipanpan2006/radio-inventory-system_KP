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
        Schema::table('return_details', function (Blueprint $table) {
            $table->string('lost_form_path')->nullable()->after('damage_photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('return_details', function (Blueprint $table) {
            $table->dropColumn('lost_form_path');
        });
    }
};
