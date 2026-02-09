@extends('app')

@section('title', session('locale') === 'en' ? 'User Activity - Radio Inventory' : 'Aktivitas Pengguna - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-users mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'User Activity' : 'Aktivitas Pengguna' }}
        </h1>
        <p class="text-gray-600 mt-2">
            {{ session('locale') === 'en'
                ? 'Monitor active officers and workers in real-time borrowing transactions'
                : 'Pantau Petugas dan Pekerja yang aktif dalam transaksi peminjaman secara real-time' }}
        </p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Active Officers' : 'Petugas Aktif' }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="active-officers-count">-</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-shield text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Active Workers' : 'Pekerja Aktif' }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="active-workers-count">-</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Active Borrowings' : 'Peminjaman Aktif' }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="active-borrowings-count">-</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Last Update' : 'Pembaruan Terakhir' }}</p>
                    <p class="text-sm font-semibold text-gray-900 mt-2" id="activity-last-updated">-</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-user-shield text-blue-600"></i>{{ session('locale') === 'en' ? 'Active Officers' : 'Petugas Aktif' }}
            </h2>
            <div id="active-officers-list" class="space-y-3">
                <div class="text-center text-gray-500 py-8">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-user text-green-600"></i>{{ session('locale') === 'en' ? 'Active Workers' : 'Pekerja Aktif' }}
            </h2>
            <div id="active-workers-list" class="space-y-3">
                <div class="text-center text-gray-500 py-8">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</div>
            </div>
        </div>
    </div>

    <!-- Active Transactions -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                <i class="fas fa-bolt text-purple-600"></i>{{ session('locale') === 'en' ? 'Active Borrowing Transactions' : 'Transaksi Peminjaman Aktif' }}
            </h2>
            <div class="w-full md:w-72">
                <input id="activity-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Search name, code, equipment...' : 'Cari nama, kode, alat...' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Transaction Code' : 'Kode Transaksi' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Worker' : 'Pekerja' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Borrowed Date' : 'Tanggal Pinjam' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Expected Return' : 'Estimasi Kembali' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody id="active-transactions-body">
                    <tr class="border-b border-gray-100">
                        <td colspan="7" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- All Users (Officers & Workers) -->
    <div class="bg-white rounded-lg shadow p-6 mt-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                <i class="fas fa-users text-blue-600"></i>{{ session('locale') === 'en' ? 'All Officers & Workers' : 'Semua Petugas & Pekerja' }}
            </h2>
            <div class="flex flex-col md:flex-row gap-3 w-full lg:w-auto">
                <input id="users-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Search name, NIK, phone...' : 'Cari nama, NIK, telepon...' }}" class="w-full md:w-64 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <select id="users-role" class="w-full md:w-44 px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="">{{ session('locale') === 'en' ? 'All Roles' : 'Semua Role' }}</option>
                    <option value="Petugas">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</option>
                    <option value="Pekerja">{{ session('locale') === 'en' ? 'Worker' : 'Pekerja' }}</option>
                </select>
                <select id="users-per-page" class="w-full md:w-36 px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Name' : 'Nama' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">NIK</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Phone' : 'Telepon' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Role' : 'Role' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Last Active' : 'Terakhir Aktif' }}</th>
                    </tr>
                </thead>
                <tbody id="users-table-body">
                    <tr class="border-b border-gray-100">
                        <td colspan="6" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-sm text-gray-500" id="users-total"></div>
    </div>
</div>

<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    let activityData = {
        active_transactions: [],
        active_workers: [],
        active_officers: [],
        updated_at: null
    };
    let usersList = [];
    let usersMeta = { total: 0 };

    function formatDate(value) {
        if (!value || value === 0 || value === '0') return '-';
        const date = new Date(value);
        return isNaN(date.getTime()) ? '-' : date.toLocaleString();
    }

    function renderUserList(targetId, users, emptyText) {
        const target = document.getElementById(targetId);
        if (!target) return;

        if (!users.length) {
            target.innerHTML = `<div class="text-center text-gray-500 py-8">${emptyText}</div>`;
            return;
        }

        target.innerHTML = users.map(user => {
            const lastActivity = formatDate(user.last_activity);
            const phone = user.phone ? `<span class="text-xs text-gray-500">${user.phone}</span>` : '';
            return `
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <div>
                        <p class="font-semibold text-gray-900">${user.name || '-'}</p>
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                            <span>${user.role || '-'}</span>
                            ${phone}
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">${isEnglish ? 'Last active' : 'Terakhir aktif'}</p>
                        <p class="text-xs font-medium text-gray-700">${lastActivity}</p>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderTransactions() {
        const tbody = document.getElementById('active-transactions-body');
        if (!tbody) return;

        const search = (document.getElementById('activity-search')?.value || '').toLowerCase();
        const filtered = (activityData.active_transactions || []).filter(tx => {
            const code = String(tx.transaction_code || '').toLowerCase();
            const officer = String(tx.officer?.name || '').toLowerCase();
            const worker = String(tx.borrower?.name || '').toLowerCase();
            const equipment = String(tx.equipment_codes || tx.equipment_names || '').toLowerCase();
            return code.includes(search) || officer.includes(search) || worker.includes(search) || equipment.includes(search);
        });

        if (!filtered.length) {
            tbody.innerHTML = `
                <tr class="border-b border-gray-100">
                    <td colspan="7" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No active transactions' : 'Belum ada transaksi aktif'}</td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = filtered.map(tx => {
            const borrowedDate = formatDate(tx.borrow_date);
            const expectedDate = formatDate(tx.expected_return_date);
            const equipmentText = tx.equipment_codes || tx.equipment_names || '-';
            const statusLabel = isEnglish ? 'Borrowed' : 'Dipinjam';
            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-2 px-3 text-gray-900 font-medium">${tx.transaction_code || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${tx.officer?.name || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${tx.borrower?.name || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${equipmentText}</td>
                    <td class="py-2 px-3 text-gray-600">${borrowedDate}</td>
                    <td class="py-2 px-3 text-gray-600">${expectedDate}</td>
                    <td class="py-2 px-3 text-gray-600">
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">${statusLabel}</span>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderUsersTable() {
        const tbody = document.getElementById('users-table-body');
        const totalEl = document.getElementById('users-total');
        if (!tbody) return;

        if (!usersList.length) {
            tbody.innerHTML = `
                <tr class="border-b border-gray-100">
                    <td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No users found' : 'Tidak ada data pengguna'}</td>
                </tr>
            `;
            if (totalEl) totalEl.textContent = '';
            return;
        }

        tbody.innerHTML = usersList.map(user => {
            const statusLabel = user.is_active
                ? (isEnglish ? 'Active' : 'Aktif')
                : (isEnglish ? 'Inactive' : 'Nonaktif');
            const statusClass = user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-2 px-3 text-gray-900 font-medium">${user.name || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${user.nik || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${user.phone || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${user.role?.name || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">
                        <span class="px-2 py-1 text-xs rounded-full ${statusClass}">${statusLabel}</span>
                    </td>
                    <td class="py-2 px-3 text-gray-600">${formatDate(user.last_activity ? new Date(user.last_activity * 1000).toISOString() : null)}</td>
                </tr>
            `;
        }).join('');

        if (totalEl) {
            totalEl.textContent = usersMeta.total
                ? (isEnglish ? `Total: ${usersMeta.total} users` : `Total: ${usersMeta.total} pengguna`)
                : '';
        }
    }

    function renderActivity() {
        const officers = activityData.active_officers || [];
        const workers = activityData.active_workers || [];
        const transactions = activityData.active_transactions || [];

        document.getElementById('active-officers-count').textContent = officers.length || 0;
        document.getElementById('active-workers-count').textContent = workers.length || 0;
        document.getElementById('active-borrowings-count').textContent = transactions.length || 0;
        document.getElementById('activity-last-updated').textContent = formatDate(activityData.updated_at);

        renderUserList('active-officers-list', officers, isEnglish ? 'No active officers' : 'Tidak ada petugas aktif');
        renderUserList('active-workers-list', workers, isEnglish ? 'No active workers' : 'Tidak ada pekerja aktif');
        renderTransactions();
    }

    function loadActivity() {
        axios.get('/web-api/users/activity')
            .then(response => {
                activityData = response.data.data || activityData;
                renderActivity();
            })
            .catch(error => {
                console.error('Failed to load user activity:', error);
            });
    }

    function loadUsersList() {
        const search = document.getElementById('users-search')?.value || '';
        const role = document.getElementById('users-role')?.value || '';
        const perPage = document.getElementById('users-per-page')?.value || '10';

        axios.get('/web-api/users/activity-list', {
            params: { search, role, per_page: perPage }
        })
            .then(response => {
                const payload = response.data.data || [];
                usersList = payload.data || payload || [];
                usersMeta = payload.total ? payload : { total: usersList.length };
                renderUsersTable();
            })
            .catch(error => {
                console.error('Failed to load users list:', error);
            });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadActivity();
        loadUsersList();
        const searchInput = document.getElementById('activity-search');
        if (searchInput) {
            searchInput.addEventListener('input', renderTransactions);
        }
        const usersSearch = document.getElementById('users-search');
        const usersRole = document.getElementById('users-role');
        const usersPerPage = document.getElementById('users-per-page');
        if (usersSearch) usersSearch.addEventListener('input', loadUsersList);
        if (usersRole) usersRole.addEventListener('change', loadUsersList);
        if (usersPerPage) usersPerPage.addEventListener('change', loadUsersList);
        setInterval(loadActivity, 10000);
    });
</script>
@endsection
