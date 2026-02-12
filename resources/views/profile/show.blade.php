@extends('app')

@section('title', session('locale') === 'en' ? 'My Profile - Radio Inventory' : 'Profil Saya - Radio Inventory')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-user mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'My Profile' : 'Profil Saya' }}
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex flex-col items-center text-center">
            @php
                $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
            @endphp
            <div class="w-28 h-28 rounded-full bg-blue-100 overflow-hidden flex items-center justify-center">
                @if($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <span class="text-4xl font-bold text-blue-600">{{ $initial }}</span>
                @endif
            </div>
            <div class="mt-4 text-2xl font-bold text-gray-900">{{ $user->name }}</div>
            <div class="text-sm text-gray-600">{{ $user->nik }}</div>
        </div>

        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ session('locale') === 'en' ? 'Personal Information' : 'Informasi Pribadi' }}</h3>
            <div class="space-y-3 text-sm text-gray-700">
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">NIK</span>
                    <span class="font-medium text-gray-900">{{ $user->nik }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">{{ session('locale') === 'en' ? 'Email Address' : 'Alamat Email' }}</span>
                    <span class="font-medium text-gray-900">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">{{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }}</span>
                    <span class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">{{ session('locale') === 'en' ? 'Account Status' : 'Status Akun' }}</span>
                    <span class="font-medium {{ $user->is_active ? 'text-green-600' : 'text-red-600' }}">
                        {{ $user->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Nonaktif') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">{{ session('locale') === 'en' ? 'Member Since' : 'Bergabung Sejak' }}</span>
                    <span class="font-medium text-gray-900">{{ $user->created_at?->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex flex-col sm:flex-row gap-3">
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-edit mr-2"></i>{{ session('locale') === 'en' ? 'Edit Profile' : 'Edit Profil' }}
            </a>
            <a href="{{ route('profile.password') }}" class="inline-flex items-center justify-center bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition font-medium">
                <i class="fas fa-key mr-2"></i>{{ session('locale') === 'en' ? 'Change Password' : 'Ganti Password' }}
            </a>
        </div>
    </div>
</div>
@endsection
