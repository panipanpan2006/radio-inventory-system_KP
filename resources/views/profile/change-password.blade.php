@extends('app')

@section('title', session('locale') === 'en' ? 'Change Password' : 'Ganti Password')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-key mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Change Password' : 'Ganti Password' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Update your password securely' : 'Perbarui password Anda dengan aman' }}</p>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-8">
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Current Password' : 'Masukkan password lama' }}
                </label>
                <input type="password" id="current_password" name="current_password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('current_password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'New Password' : 'Password Baru' }}
                </label>
                <input type="password" id="new_password" name="new_password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('new_password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Confirm New Password' : 'Konfirmasi password baru' }}
                </label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="flex items-center justify-between pt-4 border-t">
                <a href="{{ route('profile.edit') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back to Profile' : 'Kembali ke Profil' }}
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>{{ session('locale') === 'en' ? 'Update Password' : 'Simpan Password' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
