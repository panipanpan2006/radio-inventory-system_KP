<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('condition_notes');
            $table->unsignedBigInteger('image_uploaded_by')->nullable()->after('image_path');
            $table->timestamp('image_uploaded_at')->nullable()->after('image_uploaded_by');

            $table->foreign('image_uploaded_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeign(['image_uploaded_by']);
            $table->dropColumn(['image_path', 'image_uploaded_by', 'image_uploaded_at']);
        });
    }
};
