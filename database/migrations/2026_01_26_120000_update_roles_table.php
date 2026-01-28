<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roles = [
            1 => ['name' => 'Admin', 'description' => 'Mengelola data alat dan pengguna sistem'],
            2 => ['name' => 'Manager', 'description' => 'Memantau inventaris dan membuat laporan'],
            3 => ['name' => 'Petugas', 'description' => 'Melayani dan memverifikasi peminjaman alat'],
            4 => ['name' => 'Pekerja', 'description' => 'Pekerja lapangan yang meminjam dan mengembalikan alat'],
        ];

        foreach ($roles as $id => $data) {
            DB::table('roles')->updateOrInsert(
                ['id' => $id],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        // No-op: keep role data intact
    }
};
