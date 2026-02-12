@extends('app')

@section('title', session('locale') === 'en' ? 'Create Equipment - Radio Inventory' : 'Tambah Alat - Radio Inventory')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-plus-circle mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Add New Equipment' : 'Tambah Alat Baru' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Add new radio equipment to inventory' : 'Tambahkan alat radio baru ke inventori' }}</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="{{ route('equipment.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Equipment Code -->
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-barcode mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }} *
                </label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('code') border-red-500 @enderror"
                    placeholder="{{ session('locale') === 'en' ? 'Example: RD-001' : 'Contoh: RD-001' }}"
                >
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Equipment Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-microphone mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Name' : 'Nama Alat' }} *
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    placeholder="{{ session('locale') === 'en' ? 'Example: Motorola GM340' : 'Contoh: Motorola GM340' }}"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Equipment Type -->
            <div>
                <label for="type_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tag mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }} *
                </label>
                <select
                    id="type_id"
                    name="type_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('type_id') border-red-500 @enderror"
                >
                    <option value="">{{ session('locale') === 'en' ? 'Select Equipment Type' : 'Pilih Tipe Alat' }}</option>
                    @foreach($equipmentTypes as $type)
                        <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('type_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Serial Number -->
            <div>
                <label for="serial_number" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-hashtag mr-2"></i>{{ session('locale') === 'en' ? 'Serial Number' : 'Serial Number' }}
                </label>
                <input
                    type="text"
                    id="serial_number"
                    name="serial_number"
                    value="{{ old('serial_number') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="{{ session('locale') === 'en' ? 'Example: SN-HT-001' : 'Contoh: SN-HT-001' }}"
                >
            </div>

            <!-- Status Alat -->
            <div>
                <label for="status_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-circle mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Status' : 'Status Alat' }} <span class="text-red-500">*</span>
                </label>
                <select
                    id="status_id"
                    name="status_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('status_id') border-red-500 @enderror"
                >
                    <option value="">{{ session('locale') === 'en' ? 'Select Condition' : 'Pilih Kondisi' }}</option>
                    @foreach($equipmentStatuses as $status)
                        <option value="{{ $status->id }}" {{ old('status_id') == $status->id ? 'selected' : '' }}>
                            {{ $status->status_name }}
                        </option>
                    @endforeach
                </select>
                @error('status_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Purchase Date -->
                <div>
                    <label for="purchase_date" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-2"></i>{{ session('locale') === 'en' ? 'Purchase Date' : 'Tanggal Pembelian' }}
                    </label>
                    <input
                        type="date"
                        id="purchase_date"
                        name="purchase_date"
                        value="{{ old('purchase_date') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <!-- Warranty End -->
                <div>
                    <label for="warranty_end" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-shield-alt mr-2"></i>{{ session('locale') === 'en' ? 'Warranty End' : 'Garansi Berakhir' }}
                    </label>
                    <input
                        type="date"
                        id="warranty_end"
                        name="warranty_end"
                        value="{{ old('warranty_end') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-2"></i>{{ session('locale') === 'en' ? 'Location' : 'Lokasi' }}
                </label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="{{ session('locale') === 'en' ? 'Example: Warehouse A' : 'Contoh: Gudang A' }}"
                >
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-2"></i>{{ session('locale') === 'en' ? 'Description' : 'Deskripsi' }}
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="{{ session('locale') === 'en' ? 'Equipment description and notes' : 'Deskripsi alat dan catatan tambahan' }}"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Equipment Image -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-image mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Photo' : 'Foto Alat' }}
                </label>
                <label class="w-full border border-gray-300 rounded-lg overflow-hidden flex items-center bg-white @error('image') border-red-500 @enderror">
                    <span class="px-4 py-3 bg-gray-200 text-gray-700 text-sm whitespace-nowrap">{{ session('locale') === 'en' ? 'Choose File' : 'Pilih File' }}</span>
                    <span id="equipment-image-filename" class="px-4 py-3 text-sm text-gray-500 bg-white flex-1 truncate">{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file dipilih' }}</span>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="hidden"
                    >
                </label>
                <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Max size 1 MB (Supported: .jpg/.jpeg, .png)' : 'Maksimal 1 MB (File yang didukung .jpg/.jpeg, .png)' }}</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4 border-t">
                <button
                    type="submit"
                    class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium flex items-center justify-center gap-2"
                >
                    <i class="fas fa-save"></i>{{ session('locale') === 'en' ? 'Save Equipment' : 'Simpan Alat' }}
                </button>
                <a href="{{ route('equipment.index') }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>{{ session('locale') === 'en' ? 'Cancel' : 'Batal' }}
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const equipmentImageInput = document.getElementById('image');
    const equipmentImageFilename = document.getElementById('equipment-image-filename');
    const equipmentDefaultFilename = "{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file dipilih' }}";
    if (equipmentImageInput && equipmentImageFilename) {
        equipmentImageInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            equipmentImageFilename.textContent = file ? file.name : equipmentDefaultFilename;
        });
    }
</script>
@endsection
