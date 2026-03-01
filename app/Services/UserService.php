<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService{
    public function getAllUsers(array $filters = []){
        $query = User::with('role');
        if (!empty($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        if (!empty($filters['role_name'])) {
            $roleName = trim((string) $filters['role_name']);
            $query->whereHas('role', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        if (!empty($filters['role'])) {
            $roleName = trim((string) $filters['role']);
            $query->whereHas('role', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        if (array_key_exists('is_active', $filters) && $filters['is_active'] !== null && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('nik', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        $perPage = $filters['per_page'] ?? 15;
        if ($perPage === 'all') {
            $perPage = max($query->count(), 1);
        }
        return $query->latest('created_at')->paginate((int) $perPage);
    }

    public function getUserById($id){
        return User::with('role')->find($id);
    }

    public function createUser(array $data): array{
        try {
            $user = User::create([
                'nik' => $data['nik'],
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => $data['role_id'] ?? 4, // Default: Pekerja
                'phone' => $data['phone'] ?? null,
                'is_active' => isset($data['is_active']) ? (bool)$data['is_active'] : false
            ]);

            return [
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data' => $user->load('role')
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function updateUser($id, array $data): array{
        try {
            $user = User::find($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ];
            }

            $updateData = [
                'nik' => $data['nik'] ?? $user->nik,
                'name' => $data['name'] ?? $user->name,
                'email' => $data['email'] ?? $user->email,
                'role_id' => $data['role_id'] ?? $user->role_id,
                'phone' => $data['phone'] ?? $user->phone,
                'profile_photo_path' => $data['profile_photo_path'] ?? $user->profile_photo_path,
                'custom_qr_path' => $data['custom_qr_path'] ?? $user->custom_qr_path
            ];

            // Update is_active if provided
            if (isset($data['is_active'])) {
                $updateData['is_active'] = (bool)$data['is_active'];
            }

            // Update password if provided
            if (isset($data['password']) && !empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }

            $user->update($updateData);

            return [
                'success' => true,
                'message' => 'User berhasil diperbarui',
                'data' => $user->load('role')
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function deleteUser($id): array{
        try {
            $user = User::find($id);
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ];
            }

            $user->delete();
            return [
                'success' => true,
                'message' => 'User berhasil dihapus'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function activateUser($id): array{
        try {
            $user = User::find($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ];
            }

            $user->update(['is_active' => true]);

            return [
                'success' => true,
                'message' => 'User berhasil diaktifkan'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
}
