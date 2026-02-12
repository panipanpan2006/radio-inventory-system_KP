@extends('app')

@section('title', session('locale') === 'en' ? 'User Details' : 'Detail Pengguna')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-user mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'User Details' : 'Detail Pengguna' }}
            </h1>
            <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Complete user information' : 'Informasi lengkap pengguna' }}</p>
        </div>
        @php
            $backRouteName = $backRoute ?? 'users.index';
        @endphp
        <a href="{{ route($backRouteName) }}" class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back' : 'Kembali' }}
        </a>
    </div>

    <!-- User Info Card -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Profile Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8 text-white">
            <div class="flex items-center gap-6">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-blue-600 text-4xl font-bold overflow-hidden">
                    @if($user->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h2 class="text-3xl font-bold">{{ $user->name }}</h2>
                    <p class="mt-2 flex items-center gap-2">
                        <span class="px-3 py-1 bg-white text-blue-700 rounded-full text-sm font-semibold">
                            {{ $user->role->name }}
                        </span>
                        <span class="px-3 py-1 {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full text-sm font-semibold">
                            {{ $user->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Tidak Aktif') }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- User Details -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div class="border-l-4 border-blue-600 pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Full Name' : 'Nama Lengkap' }}</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $user->name }}</p>
                </div>

                <!-- NIK -->
                <div class="border-l-4 border-green-600 pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">NIK</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $user->nik }}</p>
                </div>

                <!-- Email -->
                <div class="border-l-4 border-purple-600 pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Email Address' : 'Email' }}</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">
                        <a href="mailto:{{ $user->email }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-envelope mr-2"></i>{{ $user->email }}
                        </a>
                    </p>
                </div>

                <!-- Phone -->
                <div class="border-l-4 border-orange-600 pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }}</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">
                        <a href="tel:{{ $user->phone }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-phone mr-2"></i>{{ $user->phone }}
                        </a>
                    </p>
                </div>

                <!-- Role -->
                <div class="border-l-4 border-indigo-600 pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Role/Position' : 'Peran/Jabatan' }}</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">
                            {{ $user->role->name }}
                        </span>
                    </p>
                </div>

                <!-- Status -->
                <div class="border-l-4 {{ $user->is_active ? 'border-green-600' : 'border-red-600' }} pl-4">
                    <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Account Status' : 'Status Akun' }}</label>
                    <p class="text-lg font-semibold text-gray-900 mt-1">
                        <span class="px-3 py-1 {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full text-sm">
                            {{ $user->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Tidak Aktif') }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Timestamps -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">{{ session('locale') === 'en' ? 'Member Since' : 'Terdaftar Sejak' }}</label>
                        <p class="text-gray-900 mt-1">
                            <i class="fas fa-calendar-plus mr-2 text-blue-600"></i>
                            {{ $user->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">{{ session('locale') === 'en' ? 'Last Updated' : 'Terakhir Diupdate' }}</label>
                        <p class="text-gray-900 mt-1">
                            <i class="fas fa-calendar-edit mr-2 text-green-600"></i>
                            {{ $user->updated_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            @if(auth()->user()->role->name === 'Admin')
            <div class="mt-8 pt-6 border-t border-gray-200 flex gap-4">
                <a href="{{ route('users.edit', $user->id) }}" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center">
                    <i class="fas fa-edit mr-2"></i>{{ session('locale') === 'en' ? 'Edit User' : 'Edit Pengguna' }}
                </a>
                @if(!$user->is_active)
                <a href="{{ route($backRouteName) }}" class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-center">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('locale') === 'en' ? 'Review & Activate' : 'Review & Aktivasi' }}
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
