<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 11 Users
        $users = [
            // 2 Admin
            ['name' => 'Budi Santoso', 'nik' => '1001', 'email' => 'admin1@radio.com', 'password' => Hash::make('password'), 'role_id' => 1, 'is_active' => true, 'phone' => '081234567801'],
            ['name' => 'Siti Nurhaliza', 'nik' => '1002', 'email' => 'admin2@radio.com', 'password' => Hash::make('password'), 'role_id' => 1, 'is_active' => true, 'phone' => '081234567802'],

            // 4 Petugas (Staff)
            ['name' => 'Ahmad Dahlan', 'nik' => '2001', 'email' => 'staff1@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567803'],
            ['name' => 'Dewi Lestari', 'nik' => '2002', 'email' => 'staff2@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567804'],
            ['name' => 'Rudi Hartono', 'nik' => '2003', 'email' => 'staff3@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567805'],
            ['name' => 'Rina Kusuma', 'nik' => '2004', 'email' => 'staff4@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567806'],

            // 3 Pekerja (User)
            ['name' => 'Joko Widodo', 'nik' => '3001', 'email' => 'worker1@radio.com', 'password' => Hash::make('password'), 'role_id' => 3, 'is_active' => true, 'phone' => '081234567807'],
            ['name' => 'Sri Mulyani', 'nik' => '3002', 'email' => 'worker2@radio.com', 'password' => Hash::make('password'), 'role_id' => 3, 'is_active' => true, 'phone' => '081234567808'],
            ['name' => 'Bambang Sutrisno', 'nik' => '3003', 'email' => 'worker3@radio.com', 'password' => Hash::make('password'), 'role_id' => 3, 'is_active' => true, 'phone' => '081234567809'],

            // 2 Manager (menggunakan role Staff dengan catatan khusus)
            ['name' => 'Eko Prasetyo', 'nik' => '4001', 'email' => 'manager1@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567810'],
            ['name' => 'Maya Sari', 'nik' => '4002', 'email' => 'manager2@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567811'],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert(array_merge($user, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        // 2. Add Equipment Types (Baterai & Tablet)
        DB::table('equipment_types')->insert([
            ['name' => 'Baterai', 'description' => 'Battery pack untuk radio', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tablet', 'description' => 'Tablet untuk monitoring', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Create 16 Equipment
        $equipment = [
            // 4 Handy Talky
            ['code' => 'HT-001', 'name' => 'Motorola GP338', 'type_id' => 1, 'status_id' => 2, 'serial_number' => 'SN-HT-001', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-01-15', 'warranty_end' => '2026-01-15'],
            ['code' => 'HT-002', 'name' => 'Motorola GP328', 'type_id' => 1, 'status_id' => 2, 'serial_number' => 'SN-HT-002', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-02-10', 'warranty_end' => '2026-02-10'],
            ['code' => 'HT-003', 'name' => 'Icom IC-V80', 'type_id' => 1, 'status_id' => 1, 'serial_number' => 'SN-HT-003', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-03-20', 'warranty_end' => '2026-03-20'],
            ['code' => 'HT-004', 'name' => 'Yaesu VX-6R', 'type_id' => 1, 'status_id' => 1, 'serial_number' => 'SN-HT-004', 'description' => 'Handy Talky waterproof', 'location' => 'Gudang A', 'purchase_date' => '2024-04-05', 'warranty_end' => '2026-04-05'],

            // 8 Baterai
            ['code' => 'BAT-001', 'name' => 'Battery Pack 2000mAh', 'type_id' => 5, 'status_id' => 2, 'serial_number' => 'SN-BAT-001', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-002', 'name' => 'Battery Pack 2000mAh', 'type_id' => 5, 'status_id' => 2, 'serial_number' => 'SN-BAT-002', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-003', 'name' => 'Battery Pack 2000mAh', 'type_id' => 5, 'status_id' => 2, 'serial_number' => 'SN-BAT-003', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-004', 'name' => 'Battery Pack 2000mAh', 'type_id' => 5, 'status_id' => 2, 'serial_number' => 'SN-BAT-004', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-005', 'name' => 'Battery Pack 1800mAh', 'type_id' => 5, 'status_id' => 1, 'serial_number' => 'SN-BAT-005', 'description' => 'Baterai untuk HT Icom', 'location' => 'Gudang B', 'purchase_date' => '2024-06-01', 'warranty_end' => '2025-06-01'],
            ['code' => 'BAT-006', 'name' => 'Battery Pack 1800mAh', 'type_id' => 5, 'status_id' => 1, 'serial_number' => 'SN-BAT-006', 'description' => 'Baterai untuk HT Icom', 'location' => 'Gudang B', 'purchase_date' => '2024-06-01', 'warranty_end' => '2025-06-01'],
            ['code' => 'BAT-007', 'name' => 'Battery Pack 2200mAh', 'type_id' => 5, 'status_id' => 1, 'serial_number' => 'SN-BAT-007', 'description' => 'Baterai untuk HT Yaesu', 'location' => 'Gudang B', 'purchase_date' => '2024-06-15', 'warranty_end' => '2025-06-15'],
            ['code' => 'BAT-008', 'name' => 'Battery Pack 2200mAh', 'type_id' => 5, 'status_id' => 1, 'serial_number' => 'SN-BAT-008', 'description' => 'Baterai untuk HT Yaesu', 'location' => 'Gudang B', 'purchase_date' => '2024-06-15', 'warranty_end' => '2025-06-15'],

            // 4 Tablet
            ['code' => 'TAB-001', 'name' => 'Samsung Galaxy Tab A8', 'type_id' => 6, 'status_id' => 2, 'serial_number' => 'SN-TAB-001', 'description' => 'Tablet untuk monitoring lapangan', 'location' => 'Kantor', 'purchase_date' => '2024-07-01', 'warranty_end' => '2026-07-01'],
            ['code' => 'TAB-002', 'name' => 'Samsung Galaxy Tab A8', 'type_id' => 6, 'status_id' => 2, 'serial_number' => 'SN-TAB-002', 'description' => 'Tablet untuk monitoring lapangan', 'location' => 'Kantor', 'purchase_date' => '2024-07-01', 'warranty_end' => '2026-07-01'],
            ['code' => 'TAB-003', 'name' => 'Lenovo Tab M10', 'type_id' => 6, 'status_id' => 1, 'serial_number' => 'SN-TAB-003', 'description' => 'Tablet untuk dokumentasi', 'location' => 'Kantor', 'purchase_date' => '2024-08-10', 'warranty_end' => '2026-08-10'],
            ['code' => 'TAB-004', 'name' => 'Lenovo Tab M10', 'type_id' => 6, 'status_id' => 1, 'serial_number' => 'SN-TAB-004', 'description' => 'Tablet untuk dokumentasi', 'location' => 'Kantor', 'purchase_date' => '2024-08-10', 'warranty_end' => '2026-08-10'],
        ];

        foreach ($equipment as $eq) {
            DB::table('equipment')->insert(array_merge($eq, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        echo "✅ Data dummy berhasil dibuat!\n";
        echo "- 11 Users (2 Admin, 4 Staff, 3 User, 2 Manager)\n";
        echo "- 16 Equipment (4 HT, 8 Baterai, 4 Tablet)\n";
    }
}
