<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingDataSeeder extends Seeder
{
    public function run(): void
    {
        // Pekerja 1 (Joko Widodo - ID 7) meminjam: HT-001, BAT-001, BAT-002, TAB-001
        // Dijaga oleh Petugas 1 (Ahmad Dahlan - ID 3)
        $borrowing1 = DB::table('borrowing_transactions')->insertGetId([
            'transaction_code' => 'BRW-2026-001',
            'borrower_id' => 7, // Joko Widodo
            'officer_id' => 3,  // Ahmad Dahlan (Petugas)
            'borrow_date' => '2026-01-20',
            'expected_return_date' => '2026-01-27',
            'status' => 'borrowed',
            'notes' => 'Peminjaman untuk kegiatan lapangan zona A',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Detail peminjaman 1
        $details1 = [
            ['transaction_id' => $borrowing1, 'equipment_id' => 2, 'borrowed_condition' => 'good', 'notes' => 'HT-001 kondisi baik'], // HT-001
            ['transaction_id' => $borrowing1, 'equipment_id' => 6, 'borrowed_condition' => 'good', 'notes' => 'BAT-001 full charge'], // BAT-001
            ['transaction_id' => $borrowing1, 'equipment_id' => 7, 'borrowed_condition' => 'good', 'notes' => 'BAT-002 full charge'], // BAT-002
            ['transaction_id' => $borrowing1, 'equipment_id' => 14, 'borrowed_condition' => 'good', 'notes' => 'TAB-001 lengkap dengan charger'], // TAB-001
        ];

        foreach ($details1 as $detail) {
            DB::table('borrowing_details')->insert(array_merge($detail, ['created_at' => now()]));
        }

        // Pekerja 2 (Sri Mulyani - ID 8) meminjam: HT-002, BAT-003, BAT-004, TAB-002
        // Dijaga oleh Petugas 2 (Dewi Lestari - ID 4)
        $borrowing2 = DB::table('borrowing_transactions')->insertGetId([
            'transaction_code' => 'BRW-2026-002',
            'borrower_id' => 8, // Sri Mulyani
            'officer_id' => 4,  // Dewi Lestari (Petugas)
            'borrow_date' => '2026-01-21',
            'expected_return_date' => '2026-01-28',
            'status' => 'borrowed',
            'notes' => 'Peminjaman untuk monitoring zona B',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Detail peminjaman 2
        $details2 = [
            ['transaction_id' => $borrowing2, 'equipment_id' => 3, 'borrowed_condition' => 'good', 'notes' => 'HT-002 kondisi baik'], // HT-002
            ['transaction_id' => $borrowing2, 'equipment_id' => 8, 'borrowed_condition' => 'good', 'notes' => 'BAT-003 full charge'], // BAT-003
            ['transaction_id' => $borrowing2, 'equipment_id' => 9, 'borrowed_condition' => 'good', 'notes' => 'BAT-004 full charge'], // BAT-004
            ['transaction_id' => $borrowing2, 'equipment_id' => 15, 'borrowed_condition' => 'good', 'notes' => 'TAB-002 lengkap dengan charger'], // TAB-002
        ];

        foreach ($details2 as $detail) {
            DB::table('borrowing_details')->insert(array_merge($detail, ['created_at' => now()]));
        }

        echo "✅ Data peminjaman berhasil dibuat!\n";
        echo "- Transaksi 1: Joko Widodo meminjam HT-001, BAT-001, BAT-002, TAB-001 (Petugas: Ahmad Dahlan)\n";
        echo "- Transaksi 2: Sri Mulyani meminjam HT-002, BAT-003, BAT-004, TAB-002 (Petugas: Dewi Lestari)\n";
    }
}
