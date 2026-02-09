<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->unsignedBigInteger('image_deleted_by')->nullable()->after('image_uploaded_at');
            $table->timestamp('image_deleted_at')->nullable()->after('image_deleted_by');

            $table->foreign('image_deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeign(['image_deleted_by']);
            $table->dropColumn(['image_deleted_by', 'image_deleted_at']);
        });
    }
};
