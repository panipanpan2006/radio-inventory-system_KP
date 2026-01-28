@extends('app')

@section('title', 'Detail Peralatan - Radio Inventory')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-microphone mr-3 text-blue-600"></i>Detail Peralatan
            </h1>
        </div>
        @if(auth()->user()->role->name === 'Admin')
            <div class="flex gap-2">
                <a href="{{ route('equipment.edit', $equipment->id) }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('equipment.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        @else
            <a href="{{ route('equipment.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info Card -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-8">
            <!-- Equipment Header -->
            <div class="flex items-center gap-4 pb-6 border-b border-gray-200 mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-microphone text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $equipment->name }}</h2>
                    <p class="text-gray-600">{{ $equipment->code }}</p>
                </div>
            </div>

            <!-- Equipment Details -->
            <div class="space-y-6">
                <!-- Basic Info -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="border-l-4 border-blue-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Kode Alat</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $equipment->code }}</p>
                    </div>
                    <div class="border-l-4 border-green-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Nama Alat</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $equipment->name }}</p>
                    </div>
                    <div class="border-l-4 border-purple-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Tipe Alat</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $equipment->type->name }}</p>
                    </div>
                    <div class="border-l-4 border-orange-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Serial Number</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $equipment->serial_number ?? '-' }}</p>
                    </div>
                    <div class="border-l-4 border-red-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Kondisi Alat</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                {{ $equipment->status_id == 1 ? 'bg-green-100 text-green-800' : '' }}
                                {{ $equipment->status_id == 2 ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $equipment->status_id == 3 ? 'bg-red-100 text-red-800' : '' }}
                                {{ $equipment->status_id == 4 ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $equipment->status_id == 5 ? 'bg-orange-100 text-orange-800' : '' }}">
                                {{ $equipment->status->status_name }}
                            </span>
                        </p>
                    </div>
                    <div class="border-l-4 border-indigo-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Lokasi</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $equipment->location ?? '-' }}</p>
                    </div>
                    <div class="border-l-4 border-pink-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Tanggal Pembelian</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">
                            {{ $equipment->purchase_date ? $equipment->purchase_date->format('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="border-l-4 border-teal-600 pl-4">
                        <label class="text-sm font-medium text-gray-500 uppercase">Garansi Berakhir</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">
                            {{ $equipment->warranty_end ? $equipment->warranty_end->format('d M Y') : '-' }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                @if($equipment->description)
                <div class="pt-4 border-t">
                    <label class="text-sm font-medium text-gray-500 uppercase">Deskripsi</label>
                    <p class="text-gray-900 mt-2">{{ $equipment->description }}</p>
                </div>
                @endif

                @if($equipment->condition_notes)
                <div class="pt-4 border-t">
                    <label class="text-sm font-medium text-gray-500 uppercase">Catatan Kondisi</label>
                    <p class="text-gray-900 mt-2">{{ $equipment->condition_notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- QR Code & Actions Card -->
        <div class="bg-white rounded-lg shadow p-8">
            <!-- QR Code -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-qrcode mr-2"></i>QR Code
                </h3>
                <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-center" id="qr-code">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin text-blue-600 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-600">Membuat QR code...</p>
                    </div>
                </div>
                <button id="download-qr" class="w-full mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                    <i class="fas fa-download mr-2"></i>Download QR
                </button>
            </div>

            <!-- Quick Info -->
            <div class="pt-6 border-t space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600 text-sm">ID Alat:</span>
                    <span class="font-semibold text-gray-900 text-sm">#{{ $equipment->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 text-sm">Kode:</span>
                    <span class="font-semibold text-gray-900 text-sm">{{ $equipment->code }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            @if(auth()->user()->role->name !== 'Pekerja' || $equipment->status_id === 1)
                <div class="mt-6 pt-6 border-t space-y-2">
                    @if($equipment->status_id === 1 && auth()->user()->role->name !== 'Admin')
                        <a href="{{ route('borrowings.create', ['equipment_id' => $equipment->id]) }}" class="block w-full bg-green-600 text-white text-center px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium text-sm">
                            <i class="fas fa-arrow-right-arrow-left mr-2"></i>Pinjam
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="bg-white rounded-lg shadow p-8 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-history mr-2"></i>Riwayat Peminjaman
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Peminjam</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Petugas</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Tanggal Pinjam</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Tanggal Kembali</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody id="borrowing-history" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="py-4 px-3 text-center text-gray-500">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Memuat...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode.js/1.5.3/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate QR Code
        const equipmentCode = "{{ $equipment->code }}";
        const qrContainer = document.getElementById('qr-code');
        qrContainer.innerHTML = '';

        new QRCode(qrContainer, {
            text: equipmentCode,
            width: 200,
            height: 200,
            colorDark: "#1e3a8a",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        // Download QR Code
        document.getElementById('download-qr').addEventListener('click', function() {
            const qrImage = qrContainer.querySelector('img');
            if (qrImage) {
                const link = document.createElement('a');
                link.href = qrImage.src;
                link.download = 'equipment-{{ $equipment->code }}-qr.png';
                link.click();
            }
        });

        // Load borrowing history
        axios.get(`{{ route('api.equipment.borrowing-history', $equipment->id) }}`)
            .then(response => {
                const history = response.data.data;
                const html = history.map(h => `
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900">${h.borrower_name}</td>
                        <td class="py-2 px-3 text-gray-600">${h.officer_name}</td>
                        <td class="py-2 px-3 text-gray-600">${h.borrowed_date}</td>
                        <td class="py-2 px-3 text-gray-600">${h.expected_return_date}</td>
                        <td class="py-2 px-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                ${h.status === 'returned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                                ${h.status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan'}
                            </span>
                        </td>
                    </tr>
                `).join('');
                document.getElementById('borrowing-history').innerHTML = html ||
                    '<tr><td colspan="5" class="py-4 px-3 text-center text-gray-500">Belum ada riwayat peminjaman</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load history:', error);
                document.getElementById('borrowing-history').innerHTML =
                    '<tr><td colspan="5" class="py-4 px-3 text-center text-red-500">Gagal memuat riwayat peminjaman</td></tr>';
            });
    });
</script>
@endsection
