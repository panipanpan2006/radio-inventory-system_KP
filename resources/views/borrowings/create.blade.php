@extends('app')

@section('title', 'New Borrowing - Radio Inventory')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-arrow-right-arrow-left mr-3 text-blue-600"></i>Create New Borrowing
        </h1>
        <p class="text-gray-600 mt-2">Record a new equipment borrowing transaction</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-6">
            @csrf

            <!-- Equipment Selection -->
            <div>
                <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-microphone mr-2"></i>Equipment *
                </label>
                <select
                    id="equipment_id"
                    name="equipment_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('equipment_id') border-red-500 @enderror"
                >
                    <option value="">-- Select Equipment --</option>
                    @foreach($availableEquipment as $equipment)
                        <option value="{{ $equipment->id }}" {{ old('equipment_id', request('equipment_id')) == $equipment->id ? 'selected' : '' }}>
                            {{ $equipment->code }} - {{ $equipment->name }}
                        </option>
                    @endforeach
                </select>
                @error('equipment_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Borrower Selection -->
            <div>
                <label for="borrower_id" class="block text-sm font-medium text-gray-700 mb-2">
                    @extends('app')

                    @section('title', 'Peminjaman Baru - Radio Inventory')

                    @section('content')
                    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                        <div class="mb-8">
                            <h1 class="text-3xl font-bold text-gray-900">
                                <i class="fas fa-arrow-right-arrow-left mr-3 text-blue-600"></i>Peminjaman Alat
                            </h1>
                            <p class="text-gray-600 mt-2">Petugas memilih alat, lalu scan QR Pekerja untuk mencatat peminjaman</p>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div class="lg:col-span-2 space-y-6">
                                <div class="bg-white rounded-lg shadow p-6">
                                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                                        <i class="fas fa-search mr-2 text-blue-600"></i>Cari Alat
                                    </h2>
                                    <div class="flex gap-3">
                                        <input id="equipment-search" type="text" placeholder="Nama atau kode alat" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                                        <button id="search-btn" type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    <div class="mt-4" id="equipment-results"></div>
                                </div>

                                <div class="bg-white rounded-lg shadow p-6">
                                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                                        <i class="fas fa-list mr-2 text-green-600"></i>Daftar Alat Dipinjam
                                    </h2>
                                    <div id="selected-equipment" class="text-sm text-gray-600">Belum ada alat dipilih.</div>
                                </div>

                                <div class="bg-white rounded-lg shadow p-6">
                                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                                        <i class="fas fa-qrcode mr-2 text-purple-600"></i>Scan QR Pekerja
                                    </h2>
                                    <div class="flex gap-3 mb-4">
                                        <button type="button" id="start-borrow-scan" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                            <i class="fas fa-camera mr-2"></i>Mulai Scan
                                        </button>
                                        <button type="button" id="stop-borrow-scan" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                            <i class="fas fa-stop mr-2"></i>Stop
                                        </button>
                                    </div>
                                    <div id="borrow-qr-reader" class="w-full rounded-lg border border-dashed border-gray-300 p-4"></div>
                                    <div class="mt-4 text-sm text-gray-700">
                                        <div><span class="text-gray-500">Nama:</span> <span id="borrower-name" class="font-semibold">-</span></div>
                                        <div><span class="text-gray-500">NIK:</span> <span id="borrower-nik" class="font-semibold">-</span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <form id="borrow-form" method="POST" action="{{ route('borrowings.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
                                    @csrf
                                    <input type="hidden" name="borrower_id" id="borrower_id">
                                    <input type="hidden" name="officer_id" value="{{ auth()->id() }}">
                                    <div id="equipment-hidden-inputs"></div>

                                    <h2 class="text-lg font-semibold text-gray-900">Review Peminjaman</h2>
                                    <div class="text-sm text-gray-600" id="borrow-review">Lengkapi alat dan scan QR pekerja.</div>

                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                                    </div>

                                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                                        <i class="fas fa-check mr-2"></i>Konfirmasi Peminjaman
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script src="https://unpkg.com/html5-qrcode"></script>
                    <script>
                        const selectedEquipment = new Map();
                        let borrowScanner;

                        function renderEquipmentResults(items) {
                            if (!items.length) {
                                document.getElementById('equipment-results').innerHTML = '<p class="text-sm text-gray-500 mt-3">Tidak ada alat tersedia.</p>';
                                return;
                            }
                            const html = items.map(eq => `
                                <div class="flex items-center justify-between border-b py-2">
                                    <div>
                                        <div class="font-medium text-gray-900">${eq.code} - ${eq.name}</div>
                                        <div class="text-xs text-gray-500">${eq.type?.name || '-'} • ${eq.status?.status_name || '-'}</div>
                                    </div>
                                    <button type="button" class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-sm" onclick="addEquipment(${eq.id}, '${eq.code}', '${eq.name}', '${eq.type?.name || '-'}', '${eq.status?.status_name || '-'}')">+ Add</button>
                                </div>
                            `).join('');
                            document.getElementById('equipment-results').innerHTML = html;
                        }

                        function addEquipment(id, code, name, type, status) {
                            if (selectedEquipment.has(id)) return;
                            selectedEquipment.set(id, { id, code, name, type, status });
                            renderSelectedEquipment();
                        }

                        function removeEquipment(id) {
                            selectedEquipment.delete(id);
                            renderSelectedEquipment();
                        }

                        function renderSelectedEquipment() {
                            const container = document.getElementById('selected-equipment');
                            const hiddenInputs = document.getElementById('equipment-hidden-inputs');
                            hiddenInputs.innerHTML = '';

                            if (selectedEquipment.size === 0) {
                                container.textContent = 'Belum ada alat dipilih.';
                                document.getElementById('borrow-review').textContent = 'Lengkapi alat dan scan QR pekerja.';
                                return;
                            }

                            const rows = Array.from(selectedEquipment.values()).map(eq => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'equipment_ids[]';
                                input.value = eq.id;
                                hiddenInputs.appendChild(input);

                                return `
                                    <div class="flex items-center justify-between border-b py-2">
                                        <div>
                                            <div class="font-medium text-gray-900">${eq.code} - ${eq.name}</div>
                                            <div class="text-xs text-gray-500">${eq.type} • ${eq.status}</div>
                                        </div>
                                        <button type="button" class="text-red-600 text-sm" onclick="removeEquipment(${eq.id})">Hapus</button>
                                    </div>
                                `;
                            }).join('');
                            container.innerHTML = rows;

                            updateReview();
                        }

                        function updateReview() {
                            const borrowerName = document.getElementById('borrower-name').textContent;
                            if (!borrowerName || borrowerName === '-') return;
                            const items = Array.from(selectedEquipment.values()).map(eq => `${eq.code} (${eq.name})`).join(', ');
                            const now = new Date();
                            document.getElementById('borrow-review').innerHTML = `
                                <div class="text-sm text-gray-700">Peminjam: <strong>${borrowerName}</strong></div>
                                <div class="text-sm text-gray-700">Petugas: <strong>{{ auth()->user()->name }}</strong></div>
                                <div class="text-sm text-gray-700">Waktu: <strong>${now.toLocaleString()}</strong></div>
                                <div class="text-sm text-gray-700">Alat: <strong>${items}</strong></div>
                            `;
                        }

                        document.getElementById('search-btn').addEventListener('click', () => {
                            const search = document.getElementById('equipment-search').value;
                            axios.get('/web-api/equipment', {
                                params: { search, status_id: 1, per_page: 10 }
                            })
                            .then(res => {
                                const items = res.data.data?.data || [];
                                renderEquipmentResults(items);
                            })
                            .catch(() => {
                                document.getElementById('equipment-results').innerHTML = '<p class="text-sm text-red-500 mt-3">Gagal memuat alat.</p>';
                            });
                        });

                        document.getElementById('start-borrow-scan').addEventListener('click', () => {
                            if (!borrowScanner) {
                                borrowScanner = new Html5Qrcode('borrow-qr-reader');
                            }
                            borrowScanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 250 }, onBorrowScanSuccess);
                        });

                        document.getElementById('stop-borrow-scan').addEventListener('click', () => {
                            if (borrowScanner) {
                                borrowScanner.stop();
                            }
                        });

                        function onBorrowScanSuccess(decodedText) {
                            if (borrowScanner) {
                                borrowScanner.stop();
                            }
                            const nik = decodedText.trim();
                            axios.get(`/web-api/users/nik/${encodeURIComponent(nik)}`)
                                .then(res => {
                                    const user = res.data.data;
                                    if (!user.is_active || user.role.name !== 'Pekerja') {
                                        alert('QR bukan milik pekerja aktif.');
                                        return;
                                    }
                                    document.getElementById('borrower-name').textContent = user.name;
                                    document.getElementById('borrower-nik').textContent = user.nik;
                                    document.getElementById('borrower_id').value = user.id;
                                    updateReview();
                                })
                                .catch(() => alert('Gagal membaca QR pekerja.'));
                        }

                        document.getElementById('borrow-form').addEventListener('submit', (e) => {
                            if (!document.getElementById('borrower_id').value) {
                                e.preventDefault();
                                alert('Silakan scan QR pekerja terlebih dahulu.');
                                return;
                            }
                            if (selectedEquipment.size === 0) {
                                e.preventDefault();
                                alert('Pilih minimal 1 alat.');
                            }
                        });
                    </script>
                    @endsection
