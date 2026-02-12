<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('borrowing_details')) {
            Schema::table('borrowing_details', function (Blueprint $table) {
                if (!$this->hasIndex('borrowing_details', 'bd_equipment_transaction_idx')) {
                    $table->index(['equipment_id', 'transaction_id'], 'bd_equipment_transaction_idx');
                }
            });
        }

        if (Schema::hasTable('borrowing_transactions')) {
            Schema::table('borrowing_transactions', function (Blueprint $table) {
                if (!$this->hasIndex('borrowing_transactions', 'bt_borrow_date_id_idx')) {
                    $table->index(['borrow_date', 'id'], 'bt_borrow_date_id_idx');
                }

                if (!$this->hasIndex('borrowing_transactions', 'bt_borrower_borrow_date_idx')) {
                    $table->index(['borrower_id', 'borrow_date'], 'bt_borrower_borrow_date_idx');
                }
            });
        }

        if (Schema::hasTable('return_transactions')) {
            Schema::table('return_transactions', function (Blueprint $table) {
                if (!$this->hasIndex('return_transactions', 'rt_borrowing_return_date_idx')) {
                    $table->index(['borrowing_transaction_id', 'return_date'], 'rt_borrowing_return_date_idx');
                }
            });
        }

        if (Schema::hasTable('return_details')) {
            Schema::table('return_details', function (Blueprint $table) {
                if (!$this->hasIndex('return_details', 'rd_return_equipment_idx')) {
                    $table->index(['return_transaction_id', 'equipment_id'], 'rd_return_equipment_idx');
                }

                if (!$this->hasIndex('return_details', 'rd_equipment_created_idx')) {
                    $table->index(['equipment_id', 'created_at'], 'rd_equipment_created_idx');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('borrowing_details') && $this->hasIndex('borrowing_details', 'bd_equipment_transaction_idx')) {
            Schema::table('borrowing_details', function (Blueprint $table) {
                $table->dropIndex('bd_equipment_transaction_idx');
            });
        }

        if (Schema::hasTable('borrowing_transactions') && $this->hasIndex('borrowing_transactions', 'bt_borrow_date_id_idx')) {
            Schema::table('borrowing_transactions', function (Blueprint $table) {
                $table->dropIndex('bt_borrow_date_id_idx');
            });
        }

        if (Schema::hasTable('borrowing_transactions') && $this->hasIndex('borrowing_transactions', 'bt_borrower_borrow_date_idx')) {
            Schema::table('borrowing_transactions', function (Blueprint $table) {
                $table->dropIndex('bt_borrower_borrow_date_idx');
            });
        }

        if (Schema::hasTable('return_transactions') && $this->hasIndex('return_transactions', 'rt_borrowing_return_date_idx')) {
            Schema::table('return_transactions', function (Blueprint $table) {
                $table->dropIndex('rt_borrowing_return_date_idx');
            });
        }

        if (Schema::hasTable('return_details') && $this->hasIndex('return_details', 'rd_return_equipment_idx')) {
            Schema::table('return_details', function (Blueprint $table) {
                $table->dropIndex('rd_return_equipment_idx');
            });
        }

        if (Schema::hasTable('return_details') && $this->hasIndex('return_details', 'rd_equipment_created_idx')) {
            Schema::table('return_details', function (Blueprint $table) {
                $table->dropIndex('rd_equipment_created_idx');
            });
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $result = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]);
        return !empty($result);
    }
};
