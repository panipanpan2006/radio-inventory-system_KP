<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        // HANYA 3 TIPE - JANGAN DITAMBAH!
        DB::table('equipment_types')->insert([
            ['name' => 'Handy Talky', 'description' => 'Portable radio communication device', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Baterai', 'description' => 'Battery pack untuk radio', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tablet', 'description' => 'Tablet untuk monitoring', 'created_at' => now(), 'updated_at' => now()],
        ]);

        echo "✅ Equipment types seeded (3 types ONLY)\n";
    }
}
