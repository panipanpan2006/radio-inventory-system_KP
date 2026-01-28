<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $equipment = [
            // 4 Handy Talky (type_id = 1)
            ['code' => 'HT-001', 'name' => 'Motorola GP338', 'type_id' => 1, 'status_id' => 2, 'serial_number' => 'SN-HT-001', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-01-15', 'warranty_end' => '2026-01-15'],
            ['code' => 'HT-002', 'name' => 'Motorola GP328', 'type_id' => 1, 'status_id' => 2, 'serial_number' => 'SN-HT-002', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-02-10', 'warranty_end' => '2026-02-10'],
            ['code' => 'HT-003', 'name' => 'Icom IC-V80', 'type_id' => 1, 'status_id' => 1, 'serial_number' => 'SN-HT-003', 'description' => 'Handy Talky kondisi baik', 'location' => 'Gudang A', 'purchase_date' => '2024-03-20', 'warranty_end' => '2026-03-20'],
            ['code' => 'HT-004', 'name' => 'Yaesu VX-6R', 'type_id' => 1, 'status_id' => 1, 'serial_number' => 'SN-HT-004', 'description' => 'Handy Talky waterproof', 'location' => 'Gudang A', 'purchase_date' => '2024-04-05', 'warranty_end' => '2026-04-05'],

            // 8 Baterai (type_id = 2)
            ['code' => 'BAT-001', 'name' => 'Battery Pack 2000mAh', 'type_id' => 2, 'status_id' => 2, 'serial_number' => 'SN-BAT-001', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-002', 'name' => 'Battery Pack 2000mAh', 'type_id' => 2, 'status_id' => 2, 'serial_number' => 'SN-BAT-002', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-003', 'name' => 'Battery Pack 2000mAh', 'type_id' => 2, 'status_id' => 2, 'serial_number' => 'SN-BAT-003', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-004', 'name' => 'Battery Pack 2000mAh', 'type_id' => 2, 'status_id' => 2, 'serial_number' => 'SN-BAT-004', 'description' => 'Baterai untuk HT Motorola', 'location' => 'Gudang B', 'purchase_date' => '2024-05-10', 'warranty_end' => '2025-05-10'],
            ['code' => 'BAT-005', 'name' => 'Battery Pack 1800mAh', 'type_id' => 2, 'status_id' => 1, 'serial_number' => 'SN-BAT-005', 'description' => 'Baterai untuk HT Icom', 'location' => 'Gudang B', 'purchase_date' => '2024-06-01', 'warranty_end' => '2025-06-01'],
            ['code' => 'BAT-006', 'name' => 'Battery Pack 1800mAh', 'type_id' => 2, 'status_id' => 1, 'serial_number' => 'SN-BAT-006', 'description' => 'Baterai untuk HT Icom', 'location' => 'Gudang B', 'purchase_date' => '2024-06-01', 'warranty_end' => '2025-06-01'],
            ['code' => 'BAT-007', 'name' => 'Battery Pack 2200mAh', 'type_id' => 2, 'status_id' => 1, 'serial_number' => 'SN-BAT-007', 'description' => 'Baterai untuk HT Yaesu', 'location' => 'Gudang B', 'purchase_date' => '2024-06-15', 'warranty_end' => '2025-06-15'],
            ['code' => 'BAT-008', 'name' => 'Battery Pack 2200mAh', 'type_id' => 2, 'status_id' => 1, 'serial_number' => 'SN-BAT-008', 'description' => 'Baterai untuk HT Yaesu', 'location' => 'Gudang B', 'purchase_date' => '2024-06-15', 'warranty_end' => '2025-06-15'],

            // 4 Tablet (type_id = 3)
            ['code' => 'TAB-001', 'name' => 'Samsung Galaxy Tab A8', 'type_id' => 3, 'status_id' => 2, 'serial_number' => 'SN-TAB-001', 'description' => 'Tablet untuk monitoring lapangan', 'location' => 'Kantor', 'purchase_date' => '2024-07-01', 'warranty_end' => '2026-07-01'],
            ['code' => 'TAB-002', 'name' => 'Samsung Galaxy Tab A8', 'type_id' => 3, 'status_id' => 2, 'serial_number' => 'SN-TAB-002', 'description' => 'Tablet untuk monitoring lapangan', 'location' => 'Kantor', 'purchase_date' => '2024-07-01', 'warranty_end' => '2026-07-01'],
            ['code' => 'TAB-003', 'name' => 'Lenovo Tab M10', 'type_id' => 3, 'status_id' => 1, 'serial_number' => 'SN-TAB-003', 'description' => 'Tablet untuk dokumentasi', 'location' => 'Kantor', 'purchase_date' => '2024-08-10', 'warranty_end' => '2026-08-10'],
            ['code' => 'TAB-004', 'name' => 'Lenovo Tab M10', 'type_id' => 3, 'status_id' => 1, 'serial_number' => 'SN-TAB-004', 'description' => 'Tablet untuk dokumentasi', 'location' => 'Kantor', 'purchase_date' => '2024-08-10', 'warranty_end' => '2026-08-10'],
        ];

        foreach ($equipment as $eq) {
            DB::table('equipment')->insert(array_merge($eq, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        echo "✅ Equipment seeded (16 items: 4 HT, 8 Baterai, 4 Tablet)\n";
    }
}
