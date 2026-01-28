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
        Schema::create('borrowing_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 50)->unique();
            $table->unsignedBigInteger('borrower_id');
            $table->unsignedBigInteger('officer_id');
            $table->date('borrow_date');
            $table->date('expected_return_date');
            $table->string('status', 20)->default('borrowed');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('borrower_id')->references('id')->on('users');
            $table->foreign('officer_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowing_transactions');
    }
};
