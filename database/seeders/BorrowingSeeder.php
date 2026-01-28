<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        // Transaksi 1: Pekerja meminjam HT-001, BAT-001, BAT-002, TAB-001
        $borrowing1 = DB::table('borrowing_transactions')->insertGetId([
            'transaction_code' => 'BRW-2026-001',
            'borrower_id' => 4, // Pekerja System
            'officer_id' => 3,  // Petugas System
            'borrow_date' => '2026-01-20',
            'expected_return_date' => '2026-01-27',
            'status' => 'borrowed',
            'notes' => 'Peminjaman untuk kegiatan lapangan zona A',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('borrowing_details')->insert([
            ['transaction_id' => $borrowing1, 'equipment_id' => 1, 'borrowed_condition' => 'good', 'notes' => 'HT-001 kondisi baik', 'created_at' => now()],
            ['transaction_id' => $borrowing1, 'equipment_id' => 5, 'borrowed_condition' => 'good', 'notes' => 'BAT-001 full charge', 'created_at' => now()],
            ['transaction_id' => $borrowing1, 'equipment_id' => 6, 'borrowed_condition' => 'good', 'notes' => 'BAT-002 full charge', 'created_at' => now()],
            ['transaction_id' => $borrowing1, 'equipment_id' => 13, 'borrowed_condition' => 'good', 'notes' => 'TAB-001 lengkap dengan charger', 'created_at' => now()],
        ]);

        // Transaksi 2: Pekerja meminjam HT-002, BAT-003, BAT-004, TAB-002
        $borrowing2 = DB::table('borrowing_transactions')->insertGetId([
            'transaction_code' => 'BRW-2026-002',
            'borrower_id' => 4, // Pekerja System
            'officer_id' => 3,  // Petugas System
            'borrow_date' => '2026-01-21',
            'expected_return_date' => '2026-01-28',
            'status' => 'borrowed',
            'notes' => 'Peminjaman untuk monitoring zona B',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('borrowing_details')->insert([
            ['transaction_id' => $borrowing2, 'equipment_id' => 2, 'borrowed_condition' => 'good', 'notes' => 'HT-002 kondisi baik', 'created_at' => now()],
            ['transaction_id' => $borrowing2, 'equipment_id' => 7, 'borrowed_condition' => 'good', 'notes' => 'BAT-003 full charge', 'created_at' => now()],
            ['transaction_id' => $borrowing2, 'equipment_id' => 8, 'borrowed_condition' => 'good', 'notes' => 'BAT-004 full charge', 'created_at' => now()],
            ['transaction_id' => $borrowing2, 'equipment_id' => 14, 'borrowed_condition' => 'good', 'notes' => 'TAB-002 lengkap dengan charger', 'created_at' => now()],
        ]);

        echo "✅ Borrowing transactions seeded (2 transactions, 8 items total)\n";
    }
}
