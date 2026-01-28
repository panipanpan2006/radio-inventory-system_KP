<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('equipment_statuses')->insert([
            ['status_name' => 'Available', 'description' => 'Equipment is available for borrowing', 'created_at' => now(), 'updated_at' => now()],
            ['status_name' => 'Borrowed', 'description' => 'Equipment is currently borrowed', 'created_at' => now(), 'updated_at' => now()],
            ['status_name' => 'Damaged', 'description' => 'Equipment is damaged', 'created_at' => now(), 'updated_at' => now()],
            ['status_name' => 'Lost', 'description' => 'Equipment is lost', 'created_at' => now(), 'updated_at' => now()],
            ['status_name' => 'Maintenance', 'description' => 'Equipment is under maintenance', 'created_at' => now(), 'updated_at' => now()],
        ]);

        echo "✅ Equipment statuses seeded (5 statuses)\n";
    }
}
