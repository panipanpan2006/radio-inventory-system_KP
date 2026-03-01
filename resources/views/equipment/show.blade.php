@extends('app')

@section('title', 'Detail Peralatan - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-microphone mr-3 text-blue-600"></i>Detail Peralatan
            </h1>
        </div>
        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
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

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <!-- Main Info Card -->
        <div class="lg:col-span-3 bg-white rounded-lg shadow p-10">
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
                        <label class="text-sm font-medium text-gray-500 uppercase">Status Alat</label>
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

        <!-- Info & Actions Card -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-10">
            @php
                $equipmentImageUrl = $equipment->image_path ? \Illuminate\Support\Facades\Storage::url($equipment->image_path) : null;
            @endphp
            <div class="mb-4">
                <div class="w-full h-56 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden flex items-center justify-center">
                    @if($equipmentImageUrl)
                        <a
                            href="{{ $equipmentImageUrl }}"
                            id="equipment-image-trigger"
                            class="w-full h-full group relative cursor-zoom-in focus:outline-none focus:ring-2 focus:ring-blue-500"
                            data-image-src="{{ $equipmentImageUrl }}"
                            data-image-name="{{ e($equipment->name) }}"
                            aria-label="Lihat foto {{ $equipment->name }}"
                        >
                            <img src="{{ $equipmentImageUrl }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center">
                                <span class="opacity-0 group-hover:opacity-100 text-white text-xs font-medium bg-black/60 px-3 py-1 rounded">Klik untuk memperbesar</span>
                            </div>
                        </a>
                    @else
                        <div class="text-center text-gray-400">
                            <i class="fas fa-image text-3xl mb-2"></i>
                            <p class="text-xs">Tidak ada gambar</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="border-t border-gray-200 mb-4"></div>
            <div class="space-y-3">
                <div class="grid grid-cols-[140px_1fr] gap-2">
                    <span class="text-gray-600 text-sm">ID Alat:</span>
                    <span class="font-semibold text-gray-900 text-sm">#{{ $equipment->id }}</span>
                </div>
                <div class="grid grid-cols-[140px_1fr] gap-2">
                    <span class="text-gray-600 text-sm">Kode:</span>
                    <span class="font-semibold text-gray-900 text-sm">{{ $equipment->code }}</span>
                </div>
                <div class="grid grid-cols-[140px_1fr] gap-2">
                    <span class="text-gray-600 text-sm">Pengunggah Foto:</span>
                    <span class="font-semibold text-gray-900 text-sm">
                        {{ $equipment->imageUploader?->name ?? '-' }}
                    </span>
                </div>
                <div class="grid grid-cols-[140px_1fr] gap-2">
                    <span class="text-gray-600 text-sm">Upload Terakhir:</span>
                    <span class="font-semibold text-gray-900 text-sm">
                        {{ $equipment->image_uploaded_at?->format('d M Y H:i') ?? '-' }}
                    </span>
                </div>
                <div class="grid grid-cols-[140px_1fr] gap-2">
                    <span class="text-gray-600 text-sm">Penghapus Foto:</span>
                    <span class="font-semibold text-gray-900 text-sm">
                        {{ $equipment->imageDeleter?->name ?? '-' }}
                    </span>
                </div>
            </div>

            <!-- Action Buttons (Petugas only) -->
            @if(auth()->user()->role->name === 'Petugas' && $equipment->status_id === 1)
                <div class="mt-6 pt-6 border-t space-y-2">
                    <a href="{{ route('borrowings.create', ['equipment_id' => $equipment->id]) }}" class="block w-full bg-green-600 text-white text-center px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium text-sm">
                        <i class="fas fa-arrow-right-arrow-left mr-2"></i>Pinjam
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if($equipmentImageUrl)
        <div id="image-modal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
            <div class="relative max-w-3xl w-full mx-4">
                <button type="button" id="image-modal-close" class="absolute -top-10 right-0 text-white text-2xl" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
                <img id="image-modal-src" src="" alt="" class="w-full max-h-[80vh] object-contain rounded-lg shadow-lg bg-white">
            </div>
        </div>
    @endif

    <!-- Riwayat Peminjaman -->
    <div class="bg-white rounded-lg shadow p-8 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-history mr-2"></i>Riwayat Peminjaman
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Nama Peminjam</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Nama Petugas</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Peminjaman</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Pengembalian</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">Status Alat</th>
                    </tr>
                </thead>
                <tbody id="borrowing-history" class="divide-y divide-gray-200">
                    @php
                        $initialHistory = $initialHistory ?? [];
                        $conditionMap = [
                            'good' => 'Dikembalikan',
                            'other' => 'Belum Dikembalikan',
                            'returned' => 'Dikembalikan',
                            'damaged' => 'Rusak',
                            'lost' => 'Hilang',
                            'not_returned' => 'Belum Dikembalikan',
                        ];
                    @endphp
                    @if(!empty($initialHistory))
                        @foreach($initialHistory as $h)
                            @php
                                $conditionLabel = $conditionMap[$h['returned_condition'] ?? ''] ?? ($h['returned_condition'] ?? '-');
                                if (($h['returned_condition'] ?? null) === 'not_returned') {
                                    $transferWorker = $h['transfer_user_name'] ?? '-';
                                    $transferLocation = $h['transfer_location'] ?? '-';
                                    $conditionLabel .= ' (Pindah: ' . $transferWorker . ', Lokasi: ' . $transferLocation . ')';
                                }
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-3 text-gray-900">{{ $h['borrower_name'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $h['officer_name'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $h['borrowed_date'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $h['returned_date'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $conditionLabel }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="py-4 px-3 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Memuat...
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div id="borrowing-pagination" class="flex items-center justify-between mt-4 text-sm text-gray-600"></div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const historyUrl = `{{ route('api.equipment.borrowing-history', $equipment->id) }}`;
            const historyBody = document.getElementById('borrowing-history');
            const paginationContainer = document.getElementById('borrowing-pagination');
            const imageTrigger = document.getElementById('equipment-image-trigger');
            const imageModal = document.getElementById('image-modal');
            const imageModalClose = document.getElementById('image-modal-close');
            const labels = {
                previous: {{ session('locale') === 'en' ? "'Previous'" : "'Sebelumnya'" }},
                next: {{ session('locale') === 'en' ? "'Next'" : "'Berikutnya'" }},
                page: {{ session('locale') === 'en' ? "'Page'" : "'Halaman'" }},
                of: {{ session('locale') === 'en' ? "'of'" : "'dari'" }},
                showing: {{ session('locale') === 'en' ? "'Showing'" : "'Menampilkan'" }},
                data: {{ session('locale') === 'en' ? "'data'" : "'data'" }}
            };

            const mapConditionLabel = (historyRow) => {
                const condition = historyRow.returned_condition;
                const labelsMap = {
                    good: 'Dikembalikan',
                    other: 'Belum Dikembalikan',
                    returned: 'Dikembalikan',
                    damaged: 'Rusak',
                    lost: 'Hilang',
                    not_returned: 'Belum Dikembalikan',
                };

                let label = labelsMap[condition] || condition || '-';
                if (condition === 'not_returned') {
                    const transferWorker = historyRow.transfer_user_name || '-';
                    const transferLocation = historyRow.transfer_location || '-';
                    label += ` (Pindah: ${transferWorker}, Lokasi: ${transferLocation})`;
                }

                return label;
            };

            const renderRows = (history) => {
                const html = history.map(h => `
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900">${h.borrower_name ?? '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${h.officer_name ?? '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${h.borrowed_date ?? '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${h.returned_date ?? '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${mapConditionLabel(h)}</td>
                    </tr>
                `).join('');
                historyBody.innerHTML = html ||
                    '<tr><td colspan="5" class="py-4 px-3 text-center text-gray-500">Belum ada riwayat peminjaman</td></tr>';
            };

            const renderPagination = (pagination) => {
                if (!pagination || pagination.last_page <= 1) {
                    paginationContainer.innerHTML = '';
                    return;
                }

                const prevDisabled = pagination.current_page <= 1;
                const nextDisabled = pagination.current_page >= pagination.last_page;

                paginationContainer.innerHTML = `
                    <div>${labels.showing} ${pagination.from ?? 0} - ${pagination.to ?? 0} ${labels.of} ${pagination.total ?? 0} ${labels.data}</div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="px-3 py-1 rounded border ${prevDisabled ? 'text-gray-400 border-gray-200' : 'text-gray-700 border-gray-300 hover:bg-gray-50'}" data-page="${pagination.current_page - 1}" ${prevDisabled ? 'disabled' : ''}>
                            ${labels.previous}
                        </button>
                        <span>${labels.page} ${pagination.current_page} / ${pagination.last_page}</span>
                        <button type="button" class="px-3 py-1 rounded border ${nextDisabled ? 'text-gray-400 border-gray-200' : 'text-gray-700 border-gray-300 hover:bg-gray-50'}" data-page="${pagination.current_page + 1}" ${nextDisabled ? 'disabled' : ''}>
                            ${labels.next}
                        </button>
                    </div>
                `;

                paginationContainer.querySelectorAll('button[data-page]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const nextPage = Number(button.dataset.page);
                        if (!Number.isNaN(nextPage)) {
                            loadHistory(nextPage);
                        }
                    });
                });
            };

            const loadHistory = (page = 1) => {
                historyBody.innerHTML = '<tr><td colspan="5" class="py-4 px-3 text-center text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat...</td></tr>';
                httpGetJson(historyUrl, { page }, 15000)
                    .then((response) => {
                        const history = response?.data || [];
                        renderRows(history);
                        renderPagination(response?.pagination);
                    })
                    .catch((error) => {
                        console.error('Failed to load history:', error);
                        historyBody.innerHTML =
                            '<tr><td colspan="5" class="py-4 px-3 text-center text-red-500">Gagal memuat riwayat peminjaman</td></tr>';
                        paginationContainer.innerHTML = '';
                    });
            };

            function httpGetJson(url, params = {}, timeoutMs = 15000) {
                const query = new URLSearchParams();
                Object.entries(params || {}).forEach(([key, value]) => {
                    if (value !== undefined && value !== null && value !== '') {
                        query.set(key, String(value));
                    }
                });
                const fullUrl = query.toString() ? `${url}?${query.toString()}` : url;

                if (window.axios) {
                    return axios.get(url, { params }).then((res) => res.data);
                }

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), timeoutMs);

                return fetch(fullUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal,
                })
                    .then(async (res) => {
                        if (!res.ok) {
                            const bodyText = await res.text().catch(() => '');
                            throw new Error(`HTTP ${res.status} ${res.statusText} ${bodyText}`);
                        }
                        return res.json();
                    })
                    .finally(() => clearTimeout(timeoutId));
            }

            if (imageTrigger) {
                imageTrigger.addEventListener('click', (event) => {
                    event.preventDefault();
                    const src = imageTrigger.dataset.imageSrc || '';
                    const name = imageTrigger.dataset.imageName || '';
                    openImageModal(src, name);
                });

                imageTrigger.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        const src = imageTrigger.dataset.imageSrc || '';
                        const name = imageTrigger.dataset.imageName || '';
                        openImageModal(src, name);
                    }
                });
            }

            if (imageModalClose) {
                imageModalClose.addEventListener('click', closeImageModal);
            }

            if (imageModal) {
                imageModal.addEventListener('click', (event) => {
                    if (event.target === imageModal) {
                        closeImageModal();
                    }
                });
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeImageModal();
                }
            });

            const initialHistory = @json($initialHistory ?? []);
            const initialPagination = @json($initialPagination ?? null);

            if (Array.isArray(initialHistory) && initialHistory.length) {
                renderRows(initialHistory);
                renderPagination(initialPagination);
            } else {
                loadHistory();
            }
        });

        function openImageModal(src, alt) {
            const modal = document.getElementById('image-modal');
            const modalImg = document.getElementById('image-modal-src');
            if (!modal || !modalImg) return;
            modalImg.src = src;
            modalImg.alt = alt || 'Foto Alat';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImageModal() {
            const modal = document.getElementById('image-modal');
            const modalImg = document.getElementById('image-modal-src');
            if (!modal || !modalImg) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalImg.src = '';
        }
    </script>
@endsection
