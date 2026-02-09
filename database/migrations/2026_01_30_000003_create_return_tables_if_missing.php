<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('return_transactions')) {
            Schema::create('return_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_code', 50)->unique();
                $table->unsignedBigInteger('borrowing_transaction_id');
                $table->unsignedBigInteger('receiver_officer_id');
                $table->date('return_date')->nullable();
                $table->string('status', 20)->default('returned');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('borrowing_transaction_id')->references('id')->on('borrowing_transactions')->onDelete('cascade');
                $table->foreign('receiver_officer_id')->references('id')->on('users');
            });
        }

        if (!Schema::hasTable('return_details')) {
            Schema::create('return_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('return_transaction_id');
                $table->unsignedBigInteger('equipment_id');
                $table->string('returned_condition', 50)->default('good');
                $table->text('damage_description')->nullable();
                $table->string('damage_photo_path')->nullable();
                $table->boolean('is_damaged')->default(false);
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('return_transaction_id')->references('id')->on('return_transactions')->onDelete('cascade');
                $table->foreign('equipment_id')->references('id')->on('equipment');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('return_details')) {
            Schema::drop('return_details');
        }
        if (Schema::hasTable('return_transactions')) {
            Schema::drop('return_transactions');
        }
    }
};
