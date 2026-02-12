@extends('app')

@section('title', session('locale') === 'en' ? 'Edit Profile' : 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-user-edit mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Edit Profile' : 'Edit Profil' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Update your personal information' : 'Perbarui informasi pribadi Anda' }}</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Full Name (as per ID)' : 'Nama (sesuai KTP)' }}
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly disabled>
                <p class="mt-1 text-xs text-gray-500 italic">
                    {{ session('locale') === 'en' ? 'Locked. Contact admin to update this field.' : 'Terkunci. Hubungi admin untuk mengubah data ini.' }}
                </p>
            </div>

            <!-- NIK -->
            <div class="mb-6">
                <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'National ID (NIK)' : 'NIK' }}
                </label>
                <input type="text" id="nik" name="nik" value="{{ old('nik', $user->nik) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly disabled>
                <p class="mt-1 text-xs text-gray-500 italic">
                    {{ session('locale') === 'en' ? 'Locked. Contact admin to update this field.' : 'Terkunci. Hubungi admin untuk mengubah data ini.' }}
                </p>
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Email Address' : 'Alamat Email' }}
                </label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly disabled>
                <p class="mt-1 text-xs text-gray-500 italic">
                    {{ session('locale') === 'en' ? 'Locked. Contact admin to update this field.' : 'Terkunci. Hubungi admin untuk mengubah data ini.' }}
                </p>
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }}
                </label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Profile Photo -->
            <div class="mb-6">
                <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Profile Photo' : 'Foto Profil' }}
                </label>
                <label class="w-full border border-gray-300 rounded-lg overflow-hidden flex items-center bg-white">
                    <span class="px-4 py-3 bg-gray-200 text-gray-700 text-sm whitespace-nowrap">{{ session('locale') === 'en' ? 'Choose File' : 'Pilih File' }}</span>
                    <span id="profile-photo-filename" class="px-4 py-3 text-sm text-gray-500 bg-white flex-1 truncate">{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file' }}</span>
                    <input type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="hidden">
                </label>
                <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Max 5 MB (.jpg, .jpeg, .png)' : 'Maks 5 MB (.jpg, .jpeg, .png)' }}</p>
                @error('profile_photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Info (Read-only) -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Your Role (current)' : 'Peran anda (saat ini)' }}
                </label>
                <input type="text" value="{{ $user->role->name }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly disabled>
                <p class="mt-1 text-xs text-gray-500 italic">
                    {{ session('locale') === 'en' ? 'Locked. Contact admin to update this field.' : 'Terkunci. Hubungi admin untuk mengubah data ini.' }}
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between pt-4 border-t">
                <a href="{{ route('dashboard') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back to Dashboard' : 'Kembali ke Dasbor' }}
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>{{ session('locale') === 'en' ? 'Save Changes' : 'Simpan Perubahan' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Account Info Card -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-blue-900 mb-2">
            <i class="fas fa-info-circle mr-2"></i>{{ session('locale') === 'en' ? 'Account Information' : 'Informasi Akun' }}
        </h3>
        <div class="space-y-2 text-sm text-blue-800">
            <p><strong>{{ session('locale') === 'en' ? 'Account Status' : 'Status Akun' }}:</strong>
                <span class="px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $user->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Nonaktif') }}
                </span>
            </p>
            <p><strong>{{ session('locale') === 'en' ? 'Member Since' : 'Terdaftar Sejak' }}:</strong> {{ $user->created_at->format('d M Y') }}</p>
            <p><strong>{{ session('locale') === 'en' ? 'Last Updated' : 'Terakhir Diubah' }}:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>
</div>

<script>
    const profilePhotoInput = document.getElementById('profile_photo');
    const profilePhotoFilename = document.getElementById('profile-photo-filename');
    const emptyFileLabel = "{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file' }}";
    if (profilePhotoInput && profilePhotoFilename) {
        profilePhotoInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            profilePhotoFilename.textContent = file ? file.name : emptyFileLabel;
        });
    }
</script>
@endsection
