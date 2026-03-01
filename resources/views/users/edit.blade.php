@extends('app')

@section('title', session('locale') === 'en' ? 'Edit User' : 'Edit Pengguna')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-user-edit mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Edit User' : 'Edit Pengguna' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Update user information' : 'Perbarui informasi pengguna' }}</p>
    </div>

    <!-- Form -->
    @php
        $isSelfEdit = auth()->id() === $user->id;
    @endphp
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Full Name' : 'Nama Lengkap' }} <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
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
                <input type="text" id="nik" name="nik" value="{{ old('nik', $user->nik) }}"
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
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly disabled>
                <p class="mt-1 text-xs text-gray-500 italic">{{ session('locale') === 'en' ? 'Email cannot be changed by admin.' : 'Email tidak dapat diubah oleh admin.' }}</p>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }} <span class="text-red-500">*</span>
                </label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                    required>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ session('locale') === 'en' ? 'Role/Position' : 'Peran/Jabatan' }} <span class="text-red-500">*</span>
                </label>
                <select id="role_id" name="role_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('role_id') border-red-500 @enderror {{ $isSelfEdit ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}"
                    {{ $isSelfEdit ? 'disabled' : '' }}
                    required>
                    <option value="">{{ session('locale') === 'en' ? 'Select Role' : 'Pilih Peran' }}</option>
                    @php
                        $roleOrder = ['Petugas', 'Pekerja', 'Admin', 'Manager'];
                        $filteredRoles = $roles->whereIn('name', $roleOrder)
                            ->sortBy(fn($role) => array_search($role->name, $roleOrder));
                    @endphp
                    @foreach($filteredRoles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @if($isSelfEdit)
                    <p class="mt-1 text-xs text-gray-500 italic">{{ session('locale') === 'en' ? 'You cannot change your own role.' : 'Anda tidak dapat mengubah peran Anda sendiri.' }}</p>
                @endif
            </div>

            <!-- Active Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">{{ session('locale') === 'en' ? 'Active (user can login)' : 'Aktif (pengguna dapat login)' }}</span>
                </label>
            </div>

            @if(($user->role?->name ?? '') === 'Pekerja')
                <div class="mb-6">
                    <label for="custom_qr" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Custom QR' : 'Custom QR' }}
                    </label>
                    <label class="w-full border border-gray-300 rounded-lg overflow-hidden flex items-center bg-white">
                        <span class="px-4 py-3 bg-gray-200 text-gray-700 text-sm whitespace-nowrap">{{ session('locale') === 'en' ? 'Choose File' : 'Pilih File' }}</span>
                        <span id="custom-qr-filename" class="px-4 py-3 text-sm text-gray-500 bg-white flex-1 truncate">{{ $user->custom_qr_path ? basename($user->custom_qr_path) : (session('locale') === 'en' ? 'No file chosen' : 'Belum ada file') }}</span>
                        <input type="file" id="custom_qr" name="custom_qr" class="hidden">
                    </label>
                    <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Max 20 MB (all file formats are allowed)' : 'Maks 20 MB (semua format file diperbolehkan)' }}</p>
                    @error('custom_qr')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Buttons -->
            <div class="flex items-center justify-between pt-4 border-t">
                <a href="{{ route('users.index') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back to Users' : 'Kembali ke Daftar' }}
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>{{ session('locale') === 'en' ? 'Save Changes' : 'Simpan Perubahan' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Account Info Card -->
    <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">
            <i class="fas fa-info-circle mr-2"></i>{{ session('locale') === 'en' ? 'Account Information' : 'Informasi Akun' }}
        </h3>
        <div class="space-y-2 text-sm text-gray-700">
            <p><strong>{{ session('locale') === 'en' ? 'Account Status' : 'Status Akun' }}:</strong>
                <span class="px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $user->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Tidak Aktif') }}
                </span>
            </p>
            <p><strong>{{ session('locale') === 'en' ? 'Member Since' : 'Terdaftar Sejak' }}:</strong> {{ $user->created_at->format('d M Y') }}</p>
            <p><strong>{{ session('locale') === 'en' ? 'Last Updated' : 'Terakhir Diupdate' }}:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>
</div>

<script>
    const customQrInput = document.getElementById('custom_qr');
    const customQrFilename = document.getElementById('custom-qr-filename');
    const emptyCustomQrLabel = "{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file' }}";

    if (customQrInput && customQrFilename) {
        customQrInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            customQrFilename.textContent = file ? file.name : emptyCustomQrLabel;
        });
    }
</script>
@endsection
