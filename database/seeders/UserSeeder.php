<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // 1 Admin
            ['name' => 'Admin System', 'nik' => '1001', 'email' => 'admin@radio.com', 'password' => Hash::make('password'), 'role_id' => 1, 'is_active' => true, 'phone' => '081234567801'],

            // 1 Manager
            ['name' => 'Manager System', 'nik' => '2001', 'email' => 'manager@radio.com', 'password' => Hash::make('password'), 'role_id' => 2, 'is_active' => true, 'phone' => '081234567802'],

            // 1 Petugas
            ['name' => 'Petugas System', 'nik' => '3001', 'email' => 'petugas@radio.com', 'password' => Hash::make('password'), 'role_id' => 3, 'is_active' => true, 'phone' => '081234567803'],

            // 1 Pekerja
            ['name' => 'Pekerja System', 'nik' => '4001', 'email' => 'pekerja@radio.com', 'password' => Hash::make('password'), 'role_id' => 4, 'is_active' => true, 'phone' => '081234567804'],
        ];

        foreach ($users as $userData) {
            $user = \App\Models\User::create(array_merge($userData, [
                'created_at' => now(),
                'updated_at' => now()
            ]));

            // Generate QR Code for each user
            $result = $user->generateQRCode();
            if ($result['success']) {
                echo "✅ QR Code generated for {$user->name}\n";
            } else {
                echo "❌ Failed to generate QR for {$user->name}: {$result['message']}\n";
            }
        }

        echo "✅ Users seeded (4 demo users with QR codes)\n";
    }
}
