@extends('app')

@section('title', session('locale') === 'en' ? 'Equipment Management - Radio Inventory' : 'Manajemen Alat - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-microphone mr-3 text-blue-600"></i>
                @if(auth()->user()->role->name === 'Petugas')
                    {{ session('locale') === 'en' ? 'Equipment Data' : 'Data Alat' }}
                @else
                    {{ session('locale') === 'en' ? 'Equipment Management' : 'Manajemen Alat' }}
                @endif
            </h1>
            <p class="text-gray-600 mt-2">
                @if(auth()->user()->role->name === 'Petugas')
                    {{ session('locale') === 'en' ? 'Showing all equipment in storage' : 'Menunjukkan semua data alat pada penyimpanan' }}
                @else
                    {{ session('locale') === 'en' ? 'Manage all radio equipment inventory' : 'Kelola semua inventori alat radio' }}
                @endif
            </p>
        </div>
        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
            <a href="{{ route('equipment.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
                <i class="fas fa-plus"></i>{{ session('locale') === 'en' ? 'Add Equipment' : 'Tambah Alat' }}
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-2"></i>{{ session('locale') === 'en' ? 'Search' : 'Cari' }}
                </label>
                <input
                    type="text"
                    id="search"
                    placeholder="{{ session('locale') === 'en' ? 'Equipment name or code' : 'Nama alat atau kode' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tag mr-2"></i>{{ session('locale') === 'en' ? 'Type' : 'Tipe' }}
                </label>
                <select id="type-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ session('locale') === 'en' ? 'All Types' : 'Semua Tipe' }}</option>
                    @foreach($equipmentTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-circle mr-2"></i>{{ session('locale') === 'en' ? 'Status' : 'Status Alat' }}
                </label>
                <select id="status-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ session('locale') === 'en' ? 'All Status' : 'Semua Status' }}</option>
                    @foreach($equipmentStatuses as $status)
                        <option value="{{ $status->id }}">{{ $status->status_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-list mr-2"></i>{{ session('locale') === 'en' ? 'Show' : 'Tampilkan' }}
                </label>
                <select id="per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
                </select>
            </div>
            <div class="flex items-end">
                <button id="filter-btn" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium">
                    <i class="fas fa-filter mr-2"></i>{{ session('locale') === 'en' ? 'Filter' : 'Filter' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Equipment Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Photo' : 'Foto' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Equipment Name' : 'Nama Alat' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Location' : 'Lokasi' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Equipment Status' : 'Status Alat' }}</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Actions' : 'Aksi' }}</th>
                </tr>
            </thead>
            <tbody id="equipment-table" class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-2"></i>{{ session('locale') === 'en' ? 'Loading equipment...' : 'Memuat data alat...' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination & Counts -->
    <div class="mt-6 flex flex-col gap-4">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1 text-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex w-fit px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">{{ session('locale') === 'en' ? 'Total Equipment' : 'Jumlah Alat' }}: {{ $equipmentCounts['total'] ?? 0 }}</span>
                    <span class="inline-flex w-fit px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-medium">{{ session('locale') === 'en' ? 'Total HT' : 'Jumlah HT' }}: {{ $equipmentCounts['handy_talky'] ?? 0 }}</span>
                </div>
                <span id="displayed-equipment-count" class="pl-3 text-gray-700">{{ session('locale') === 'en' ? 'Data shown' : 'Data ditampilkan' }}: 0 {{ session('locale') === 'en' ? 'of' : 'dari' }} 0</span>
            </div>
            <div id="pagination" class="flex justify-center gap-2"></div>
            <div class="flex flex-wrap items-center gap-2 text-sm md:justify-end">
                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 font-medium">{{ session('locale') === 'en' ? 'Total Batteries' : 'Jumlah Baterai' }}: {{ $equipmentCounts['baterai'] ?? 0 }}</span>
                <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">{{ session('locale') === 'en' ? 'Total Tablets' : 'Jumlah Tablet' }}: {{ $equipmentCounts['tablet'] ?? 0 }}</span>
            </div>
        </div>
    </div>
</div>

<script>
    let currentPage = 1;
    const storageBaseUrl = "{{ asset('storage') }}";
    let pendingDeleteId = null;

    function loadEquipment(page = 1) {
        const search = document.getElementById('search').value;
        const type = document.getElementById('type-filter').value;
        const status = document.getElementById('status-filter').value;
        const perPage = document.getElementById('per-page').value;

        axios.get('/web-api/equipment', {
            params: {
                page,
                search,
                type_id: type,
                status_id: status,
                per_page: perPage
            }
        })
        .then(response => {
            const paginator = response.data.data || {};
            const data = Array.isArray(paginator.data) ? paginator.data : [];
            renderEquipmentTable(data);
            updateDisplayedEquipmentCount(data.length, Number(paginator.total ?? data.length));
            renderPagination(paginator);
        })
        .catch(error => {
            console.error('Failed to load equipment:', error);
            updateDisplayedEquipmentCount(0, 0);
            document.getElementById('equipment-table').innerHTML =
                '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">{{ session('locale') === 'en' ? 'Failed to load equipment' : 'Gagal memuat data alat' }}</td></tr>';
        });
    }

    function updateDisplayedEquipmentCount(displayed, total) {
        const el = document.getElementById('displayed-equipment-count');
        if (!el) return;
        const label = "{{ session('locale') === 'en' ? 'Data shown' : 'Data ditampilkan' }}";
        const fromWord = "{{ session('locale') === 'en' ? 'of' : 'dari' }}";
        el.textContent = `${label}: ${displayed ?? 0} ${fromWord} ${total ?? 0}`;
    }

    const csrfToken = '{{ csrf_token() }}';

    function renderEquipmentTable(equipment) {
        const html = equipment.map(eq => {
            const imageUrl = eq.image_path ? `${storageBaseUrl}/${eq.image_path}` : '';
            const rawName = String(eq.name || '');
            const safeNameAttr = rawName.replace(/"/g, '&quot;');
            const safeNameJs = rawName.replace(/'/g, "\\'");
            return `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    ${imageUrl ? `
                        <button type="button" class="w-12 h-12 rounded-md overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center" onclick="openEquipmentImageLightbox('${imageUrl}', '${safeNameJs}')">
                            <img src="${imageUrl}" alt="${safeNameAttr}" class="w-full h-full object-cover">
                        </button>
                    ` : `
                        <div class="w-12 h-12 rounded-md border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300">
                            <i class="fas fa-image"></i>
                        </div>
                    `}
                </td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">${eq.code}</td>
                <td class="px-6 py-4">
                    <a href="{{ url('equipment') }}/${eq.id}" class="text-blue-600 hover:text-blue-900 font-semibold">${eq.name}</a>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">${eq.type ? eq.type.name : '-'}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${eq.location || '-'}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        ${eq.status_id === 1 ? 'bg-green-100 text-green-800' : ''}
                        ${eq.status_id === 2 ? 'bg-yellow-100 text-yellow-800' : ''}
                        ${eq.status_id === 3 ? 'bg-red-100 text-red-800' : ''}
                        ${eq.status_id === 4 ? 'bg-gray-100 text-gray-800' : ''}
                        ${eq.status_id === 5 ? 'bg-orange-100 text-orange-800' : ''}">
                        ${eq.status ? eq.status.status_name : '-'}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2">
                        <a href="{{ url('equipment') }}/${eq.id}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm font-medium transition">
                            <i class="fas fa-eye"></i>{{ session('locale') === 'en' ? 'View' : 'Lihat' }}
                        </a>
                        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                            <a href="{{ url('equipment') }}/${eq.id}/edit" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 text-sm font-medium transition">
                                <i class="fas fa-edit"></i>{{ session('locale') === 'en' ? 'Edit' : 'Ubah' }}
                            </a>
                        @endif
                        @if(auth()->user()->role->name === 'Manager')
                            <form id="delete-equipment-${eq.id}" method="POST" action="{{ url('equipment') }}/${eq.id}">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="button" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-red-50 text-red-700 hover:bg-red-100 text-sm font-medium transition" onclick="openDeleteEquipmentModal(${eq.id}, '${safeNameJs}')">
                                    <i class="fas fa-trash"></i>{{ session('locale') === 'en' ? 'Delete' : 'Hapus' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        `;
        }).join('');

                document.getElementById('equipment-table').innerHTML = html ||
                '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">{{ session('locale') === 'en' ? 'No equipment found' : 'Data alat tidak ditemukan' }}</td></tr>';
    }

    function openEquipmentImageLightbox(url, name) {
        const lightbox = document.getElementById('equipment-image-lightbox');
        const image = document.getElementById('equipment-lightbox-image');
        const title = document.getElementById('equipment-lightbox-title');
        if (!lightbox || !image) return;
        image.src = url || '';
        if (title) title.textContent = name || '';
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
    }

    function closeEquipmentImageLightbox() {
        const lightbox = document.getElementById('equipment-image-lightbox');
        const image = document.getElementById('equipment-lightbox-image');
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        if (image) image.src = '';
    }

    function openDeleteEquipmentModal(id, name) {
        pendingDeleteId = id;
        const modal = document.getElementById('delete-equipment-modal');
        const nameEl = document.getElementById('delete-equipment-name');
        if (nameEl) nameEl.textContent = name || '-';
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeDeleteEquipmentModal() {
        pendingDeleteId = null;
        const modal = document.getElementById('delete-equipment-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmDeleteEquipment() {
        if (!pendingDeleteId) return;
        const form = document.getElementById(`delete-equipment-${pendingDeleteId}`);
        if (form) form.submit();
    }

    function handleEquipmentLightboxClick(event) {
        if (event.target && event.target.id === 'equipment-image-lightbox') {
            closeEquipmentImageLightbox();
        }
    }

    function renderPagination(data) {
        const container = document.getElementById('pagination');
        const meta = data.meta || {
            current_page: data.current_page || 1,
            last_page: data.last_page || 1
        };

        if (meta.last_page <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '';
        if (meta.current_page > 1) {
            html += `<button onclick="loadEquipment(1)" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">«</button>`;
            html += `<button onclick="loadEquipment(${meta.current_page - 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">‹</button>`;
        }

        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadEquipment(${i})" class="px-4 py-2 rounded-lg transition-all duration-200 ${i === meta.current_page ? 'bg-blue-600 text-white shadow-md' : 'border border-gray-300 hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadEquipment(${meta.current_page + 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">›</button>`;
            html += `<button onclick="loadEquipment(${meta.last_page})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">»</button>`;
        }

        container.innerHTML = html;
    }

    document.getElementById('filter-btn').addEventListener('click', () => loadEquipment(1));
    document.getElementById('search').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') loadEquipment(1);
    });
    document.getElementById('per-page').addEventListener('change', () => loadEquipment(1));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeEquipmentImageLightbox();
        }
    });

    document.addEventListener('DOMContentLoaded', loadEquipment);
</script>

<div id="equipment-image-lightbox" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50" onclick="handleEquipmentLightboxClick(event)">
    <button type="button" class="absolute top-4 right-4 text-white/80 hover:text-white" onclick="closeEquipmentImageLightbox()">
        <i class="fas fa-times text-xl"></i>
    </button>
    <div class="max-w-5xl w-full px-4">
        <p id="equipment-lightbox-title" class="text-white text-sm mb-3"></p>
        <img id="equipment-lightbox-image" src="" alt="" class="w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">
    </div>
</div>

<div id="delete-equipment-modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ session('locale') === 'en' ? 'Delete Equipment' : 'Hapus Alat' }}</h3>
        <p class="text-sm text-gray-600">
            {{ session('locale') === 'en' ? 'Are you sure you want to delete this equipment?' : 'Apakah Anda yakin ingin menghapus alat ini?' }}
        </p>
        <p class="text-sm text-gray-900 font-semibold mt-2" id="delete-equipment-name">-</p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50" onclick="closeDeleteEquipmentModal()">
                {{ session('locale') === 'en' ? 'Cancel' : 'Batal' }}
            </button>
            <button type="button" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700" onclick="confirmDeleteEquipment()">
                {{ session('locale') === 'en' ? 'Delete' : 'Hapus' }}
            </button>
        </div>
    </div>
</div>
@endsection
