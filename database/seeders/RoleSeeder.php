<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing roles (respecting foreign key constraints)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        DB::table('roles')->insert([
            ['name' => 'Admin', 'description' => 'Mengelola data alat dan pengguna sistem', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manager', 'description' => 'Memantau inventaris dan membuat laporan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Petugas', 'description' => 'Melayani dan memverifikasi transaksi peminjaman alat', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pekerja', 'description' => 'Meminjam dan mengembalikan alat komunikasi', 'created_at' => now(), 'updated_at' => now()],
        ]);

        echo "✅ Roles seeded (4 roles)\n";
    }
}
