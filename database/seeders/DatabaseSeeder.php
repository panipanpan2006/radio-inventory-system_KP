<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('borrowing_details')->truncate();
        DB::table('borrowing_transactions')->truncate();
        DB::table('equipment')->truncate();
        DB::table('equipment_types')->truncate();
        DB::table('equipment_statuses')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        echo "✅ Database cleared!\n\n";

        // Seed in order
        $this->call([
            RoleSeeder::class,
            EquipmentStatusSeeder::class,
            EquipmentTypeSeeder::class,
            UserSeeder::class,
            EquipmentSeeder::class,
            BorrowingSeeder::class,
        ]);
    }
}
