<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AuthService{
    public function login(array $data): array{
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return [
                'success' => false,
                'message' => 'Email atau password salah'
            ];
        }

        if (!$user->is_active) {
            return [
                'success' => false,
                'message' => 'Akun Anda belum diaktivasi'
            ];
        }

        $token = $user->createToken('auth-token')->plainTextToken;
        return [
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => $user->load('role'),
                'token' => $token
            ]
        ];
    }

    public function register(array $data): array{
        $defaultRole = Role::where('name', 'Pekerja')->first();
        $user = User::create([
            'nik' => $data['nik'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'] ?? ($defaultRole?->id ?? 4),
            'phone' => $data['phone'] ?? null,
            'is_active' => false
        ]);

        return [
            'success' => true,
            'message' => 'Registrasi berhasil. Menunggu aktivasi admin.',
            'data' => $user
        ];
    }
}
