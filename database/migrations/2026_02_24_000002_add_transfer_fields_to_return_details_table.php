<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('return_details', function (Blueprint $table) {
            if (!Schema::hasColumn('return_details', 'transferred_to_user_id')) {
                $table->unsignedBigInteger('transferred_to_user_id')->nullable()->after('lost_form_path');
                $table->foreign('transferred_to_user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('return_details', 'transfer_location')) {
                $table->string('transfer_location', 255)->nullable()->after('transferred_to_user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('return_details', function (Blueprint $table) {
            if (Schema::hasColumn('return_details', 'transferred_to_user_id')) {
                $table->dropForeign(['transferred_to_user_id']);
                $table->dropColumn('transferred_to_user_id');
            }

            if (Schema::hasColumn('return_details', 'transfer_location')) {
                $table->dropColumn('transfer_location');
            }
        });
    }
};
