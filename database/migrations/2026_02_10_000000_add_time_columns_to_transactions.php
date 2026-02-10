<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('borrowing_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('borrowing_transactions', 'borrow_time')) {
                $table->time('borrow_time')->nullable()->after('borrow_date');
            }
        });

        Schema::table('return_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('return_transactions', 'return_time')) {
                $table->time('return_time')->nullable()->after('return_date');
            }
        });

        if (Schema::hasColumn('borrowing_transactions', 'borrow_time')) {
            DB::statement("UPDATE borrowing_transactions SET borrow_time = TIME(created_at) WHERE borrow_time IS NULL");
        }

        if (Schema::hasColumn('return_transactions', 'return_time')) {
            DB::statement("UPDATE return_transactions SET return_time = TIME(created_at) WHERE return_time IS NULL");
        }
    }

    public function down(): void
    {
        Schema::table('borrowing_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('borrowing_transactions', 'borrow_time')) {
                $table->dropColumn('borrow_time');
            }
        });

        Schema::table('return_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('return_transactions', 'return_time')) {
                $table->dropColumn('return_time');
            }
        });
    }
};
