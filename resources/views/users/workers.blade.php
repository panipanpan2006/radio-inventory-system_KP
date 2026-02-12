@extends('app')

@section('title', session('locale') === 'en' ? 'Workers Data - Radio Inventory' : 'Data Pekerja - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-users mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Workers Data' : 'Data Pekerja' }}
            </h1>
            <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Shows all workers in the system' : 'Menunjukkan semua data pekerja pada sistem' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" id="search-input" placeholder="{{ session('locale') === 'en' ? 'Search by name or email...' : 'Cari nama atau email...' }}" class="px-4 py-2 border rounded-lg">
            <select id="status-filter" class="px-4 py-2 border rounded-lg">
                <option value="">{{ session('locale') === 'en' ? 'All Status' : 'Semua Status' }}</option>
                <option value="1">{{ session('locale') === 'en' ? 'Active' : 'Aktif' }}</option>
                <option value="0">{{ session('locale') === 'en' ? 'Inactive' : 'Nonaktif' }}</option>
            </select>
            <select id="per-page" class="px-4 py-2 border rounded-lg">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
            </select>
            <button onclick="filterWorkers()" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-search mr-2"></i>{{ session('locale') === 'en' ? 'Filter' : 'Saring' }}
            </button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Name' : 'Nama' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Phone' : 'Telepon' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Actions' : 'Aksi' }}</th>
                </tr>
            </thead>
            <tbody id="workers-table" class="bg-white divide-y divide-gray-200">
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-between items-center">
        <div class="text-sm text-gray-600" id="workers-count">{{ session('locale') === 'en' ? 'Total workers:' : 'Total pekerja:' }} 0</div>
        <div class="flex gap-2" id="pagination-controls"></div>
    </div>
</div>

<script>
    let currentPage = 1;

    function loadWorkers(page = 1) {
        const search = document.getElementById('search-input').value;
        const status = document.getElementById('status-filter').value;
        const perPage = document.getElementById('per-page').value;

        axios.get('/web-api/users', {
            params: { search, role_id: 4, is_active: status, page, per_page: perPage }
        })
        .then(response => {
            const data = response.data.data || {};
            const workers = data.data || [];

            const html = workers.map(user => {
                const initial = (user.name || 'U').charAt(0).toUpperCase();
                const avatar = user.profile_photo_url
                    ? `<img src="${user.profile_photo_url}" alt="${user.name}" class="h-10 w-10 rounded-full object-cover">`
                    : `<div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-blue-600 font-semibold">${initial}</span></div>`;
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">${avatar}</div>
                                <div class="ml-4">
                                    <a href="/workers/${user.id}" class="text-sm font-medium text-blue-600 hover:text-blue-900">${user.name}</a>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${user.email}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full ${user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${user.is_active ? ("{{ session('locale') === 'en' ? 'Active' : 'Aktif' }}") : ("{{ session('locale') === 'en' ? 'Inactive' : 'Nonaktif' }}")}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${user.phone || '-'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/workers/${user.id}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                <i class="fas fa-eye"></i>
                                <span>{{ session('locale') === 'en' ? 'View' : 'Lihat' }}</span>
                            </a>
                        </td>
                    </tr>
                `;
            }).join('');

            document.getElementById('workers-table').innerHTML = html || '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'No workers found' : 'Data pekerja tidak ditemukan' }}</td></tr>';
            document.getElementById('workers-count').textContent = `{{ session('locale') === 'en' ? 'Total workers:' : 'Total pekerja:' }} ${data.total ?? workers.length}`;

            updatePagination(data);
        })
        .catch(() => {
            document.getElementById('workers-table').innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">{{ session('locale') === 'en' ? 'Failed to load workers' : 'Gagal memuat pekerja' }}</td></tr>';
        });
    }

    function updatePagination(data) {
        const container = document.getElementById('pagination-controls');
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
            html += `<button onclick="loadWorkers(1)" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">«</button>`;
            html += `<button onclick="loadWorkers(${meta.current_page - 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">‹</button>`;
        }

        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadWorkers(${i})" class="px-4 py-2 rounded-lg transition-all duration-200 ${i === meta.current_page ? 'bg-blue-600 text-white shadow-md' : 'border border-gray-300 hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadWorkers(${meta.current_page + 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">›</button>`;
            html += `<button onclick="loadWorkers(${meta.last_page})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">»</button>`;
        }

        container.innerHTML = html;
    }

    function filterWorkers() {
        loadWorkers(1);
    }

    document.getElementById('search-input').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') loadWorkers(1);
    });
    document.getElementById('per-page').addEventListener('change', () => loadWorkers(1));

    document.addEventListener('DOMContentLoaded', () => loadWorkers(1));
</script>
@endsection
