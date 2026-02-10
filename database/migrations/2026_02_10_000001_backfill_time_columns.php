<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("UPDATE borrowing_transactions SET borrow_time = TIME(created_at) WHERE borrow_time IS NULL");
        DB::statement("UPDATE return_transactions SET return_time = TIME(created_at) WHERE return_time IS NULL");
    }

    public function down(): void
    {
        // No-op: do not revert timestamps.
    }
};
