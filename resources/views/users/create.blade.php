@extends('app')

@section('title', session('locale') === 'en' ? 'Add New User' : 'Tambah Pengguna')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-user-plus mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Add New User' : 'Tambah Pengguna' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Create a new user account' : 'Buat akun pengguna baru' }}</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Full Name' : 'Nama Lengkap' }} <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- NIK -->
            <div class="mb-6">
                <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'NIK (ID Number)' : 'NIK' }} <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nik" name="nik" value="{{ old('nik') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nik') border-red-500 @enderror"
                    required>
                @error('nik')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Email Address' : 'Alamat Email' }} <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                    required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }} <span class="text-red-500">*</span>
                </label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                    required>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'User Role' : 'Peran Pengguna' }} <span class="text-red-500">*</span>
                </label>
                <select id="role_id" name="role_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('role_id') border-red-500 @enderror"
                    required>
                    <option value="">{{ session('locale') === 'en' ? 'Select Role' : 'Pilih Peran' }}</option>
                    @php
                        $roleOrder = ['Petugas', 'Pekerja', 'Admin', 'Manager'];
                        $filteredRoles = $roles->whereIn('name', $roleOrder)
                            ->sortBy(fn($role) => array_search($role->name, $roleOrder));
                    @endphp
                    @foreach($filteredRoles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Password' : 'Kata Sandi' }} <span class="text-red-500">*</span>
                </label>
                <input type="password" id="password" name="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                    required>
                <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Minimum 8 characters' : 'Minimal 8 karakter' }}</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">{{ session('locale') === 'en' ? 'Active (user can login immediately)' : 'Aktif (pengguna bisa login langsung)' }}</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between pt-4 border-t">
                <a href="{{ route('users.index') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back to Users' : 'Kembali ke Pengguna' }}
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>{{ session('locale') === 'en' ? 'Create User' : 'Simpan Pengguna' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
