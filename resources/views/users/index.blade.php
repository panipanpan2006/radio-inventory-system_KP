@extends('app')

@section('title', session('locale') === 'en' ? 'Users Management - Radio Inventory' : 'Manajemen Pengguna - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-users mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Users Management' : 'Manajemen Pengguna' }}
            </h1>
            <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Manage users and their access' : 'Kelola pengguna dan akses mereka' }}</p>
        </div>
        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
            <i class="fas fa-plus"></i>{{ session('locale') === 'en' ? 'Add New User' : 'Tambah Pengguna' }}
        </a>
    </div>

    <div id="pending-banner" class="hidden bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-bell mr-2"></i>
        <span id="pending-text"></span>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text" id="search-input" placeholder="{{ session('locale') === 'en' ? 'Search by name or email...' : 'Cari nama atau email...' }}" class="px-4 py-2 border rounded-lg">
            <select id="role-filter" class="px-4 py-2 border rounded-lg">
                <option value="">{{ session('locale') === 'en' ? 'All Roles' : 'Semua Peran' }}</option>
                <option value="1">Admin</option>
                <option value="2">Manager</option>
                <option value="3">Petugas</option>
                <option value="4">Pekerja</option>
            </select>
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
            <button onclick="filterUsers()" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-search mr-2"></i>{{ session('locale') === 'en' ? 'Filter' : 'Saring' }}
            </button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Name' : 'Nama' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Role' : 'Peran' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Phone' : 'Telepon' }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Actions' : 'Aksi' }}</th>
                </tr>
            </thead>
            <tbody id="users-table" class="bg-white divide-y divide-gray-200">
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <div class="space-y-1">
            <div class="text-sm text-gray-600" id="pagination-info">
                {{ session('locale') === 'en' ? 'Showing 0 to 0 of 0 results' : 'Menampilkan 0 sampai 0 dari 0 data' }}
            </div>
            <div class="text-sm text-gray-700" id="displayed-users-count">
                {{ session('locale') === 'en' ? 'Data shown' : 'Data ditampilkan' }}: 0 {{ session('locale') === 'en' ? 'of' : 'dari' }} 0
            </div>
        </div>
        <div class="flex gap-2" id="pagination-controls">
            <!-- Pagination buttons will be inserted here -->
        </div>
    </div>
</div>

<!-- Activation Modal -->
<div id="activation-modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Review & Activate User' : 'Review & Aktivasi Pengguna' }}</h3>
            <button type="button" onclick="closeActivationModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="space-y-3 text-sm text-gray-700">
            <div class="grid grid-cols-3 gap-3">
                <div class="text-gray-500">{{ session('locale') === 'en' ? 'Name' : 'Nama' }}</div>
                <div class="col-span-2 font-medium" id="activation-name">-</div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="text-gray-500">NIK</div>
                <div class="col-span-2 font-medium" id="activation-nik">-</div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="text-gray-500">{{ session('locale') === 'en' ? 'Phone' : 'Nomor Telepon' }}</div>
                <div class="col-span-2 font-medium" id="activation-phone">-</div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="text-gray-500">Email</div>
                <div class="col-span-2 font-medium" id="activation-email">-</div>
            </div>
        </div>

        <div class="mt-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                {{ session('locale') === 'en' ? 'Action' : 'Aksi' }}
            </label>
            <select id="activation-action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="toggleActivationFields()">
                <option value="">{{ session('locale') === 'en' ? 'Select Action' : 'Pilih Aksi' }}</option>
                <option value="approve">{{ session('locale') === 'en' ? 'Approve & Activate' : 'Setujui & Aktifkan' }}</option>
                <option value="reject">{{ session('locale') === 'en' ? 'Reject & Keep Inactive' : 'Tidak Setuju & Tidak Aktif' }}</option>
                <option value="delete">{{ session('locale') === 'en' ? 'Delete Account' : 'Hapus Akun' }}</option>
            </select>
        </div>

        <div class="mt-4 hidden" id="activation-role-wrap">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                {{ session('locale') === 'en' ? 'Select Role' : 'Pilih Peran' }}
            </label>
            <select id="activation-role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">{{ session('locale') === 'en' ? 'Select Role' : 'Pilih Peran' }}</option>
                @php
                    $roleOrder = ['Admin', 'Manager', 'Petugas', 'Pekerja'];
                    $activationRoles = $roles->whereIn('name', $roleOrder)->sortBy(fn($role) => array_search($role->name, $roleOrder));
                @endphp
                @foreach($activationRoles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-4 hidden" id="activation-reason-wrap">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                {{ session('locale') === 'en' ? 'Reason' : 'Alasan' }}
            </label>
            <textarea id="activation-reason" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="{{ session('locale') === 'en' ? 'Write the reason...' : 'Tulis alasan...' }}"></textarea>
        </div>

        <p id="activation-error" class="mt-3 text-sm text-red-600 hidden"></p>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button" onclick="closeActivationModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                {{ session('locale') === 'en' ? 'Cancel' : 'Batal' }}
            </button>
            <button type="button" id="activation-confirm-btn" onclick="confirmActivation()" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                {{ session('locale') === 'en' ? 'Approve & Activate' : 'Setujui & Aktifkan' }}
            </button>
        </div>

        <input type="hidden" id="activation-user-id" value="">
        <input type="hidden" id="activation-user-active" value="">
    </div>
</div>

<script>
    let currentPage = 1;

    function loadUsers(page = 1) {
        const search = document.getElementById('search-input').value;
        const role = document.getElementById('role-filter').value;
        const status = document.getElementById('status-filter').value;

        const perPage = document.getElementById('per-page').value;
        axios.get('/web-api/users', {
            params: { search, role_id: role, is_active: status, page, per_page: perPage }
        })
        .then(response => {
            const data = response.data.data;
            const users = data.data || [];
            const pendingCount = response.data.pending_count || 0;

            if (pendingCount > 0) {
                document.getElementById('pending-banner').classList.remove('hidden');
                document.getElementById('pending-text').textContent =
                    `{{ session('locale') === 'en' ? 'There are' : 'Ada' }} ${pendingCount} {{ session('locale') === 'en' ? 'new registrations awaiting activation.' : 'pendaftaran baru menunggu aktivasi.' }}`;
            } else {
                document.getElementById('pending-banner').classList.add('hidden');
            }

            const html = users.map(user => {
                const initial = (user.name || 'U').charAt(0).toUpperCase();
                const avatar = user.profile_photo_url
                    ? `<img src="${user.profile_photo_url}" alt="${user.name}" class="h-10 w-10 rounded-full object-cover">`
                    : `<div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-blue-600 font-semibold">${initial}</span></div>`;
                return `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="shrink-0">${avatar}</div>
                            <div class="ml-4">
                                <a href="/users/${user.id}" class="text-sm font-medium text-blue-600 hover:text-blue-900">${user.name}</a>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${user.email}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${getRoleBadgeClass(user.role.id)}">
                            ${user.role.name}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${user.is_active ? ("{{ session('locale') === 'en' ? 'Active' : 'Aktif' }}") : ("{{ session('locale') === 'en' ? 'Inactive' : 'Nonaktif' }}")}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${user.phone || '-'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="/users/${user.id}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition mr-2">
                            <i class="fas fa-eye"></i>
                            <span>{{ session('locale') === 'en' ? 'View' : 'Lihat' }}</span>
                        </a>
                        ${user.is_active ? `
                            <a href="/users/${user.id}/edit" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 transition mr-2">
                                <i class="fas fa-edit"></i>
                                <span>{{ session('locale') === 'en' ? 'Edit' : 'Ubah' }}</span>
                            </a>
                        ` : ''}
                        ${!user.is_active ? `
                            <button onclick="openActivationModal(${user.id})" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 transition">
                                <i class="fas fa-check-circle"></i>
                                <span>{{ session('locale') === 'en' ? 'Activate' : 'Aktifkan' }}</span>
                            </button>
                        ` : ''}
                    </td>
                </tr>
            `;
            }).join('');

            document.getElementById('users-table').innerHTML = html || '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'No users found' : 'Data pengguna tidak ditemukan' }}</td></tr>';
            updateDisplayedUsersCount(users.length, Number(data.total ?? users.length));

            // Update pagination
            updatePagination(data);
        })
        .catch(error => {
            console.error('Failed to load users:', error);
            updateDisplayedUsersCount(0, 0);
            document.getElementById('users-table').innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">{{ session('locale') === 'en' ? 'Failed to load users' : 'Gagal memuat pengguna' }}</td></tr>';
        });
    }

    function updateDisplayedUsersCount(displayed, total) {
        const el = document.getElementById('displayed-users-count');
        if (!el) return;
        const label = "{{ session('locale') === 'en' ? 'Data shown' : 'Data ditampilkan' }}";
        const fromWord = "{{ session('locale') === 'en' ? 'of' : 'dari' }}";
        el.textContent = `${label}: ${displayed ?? 0} ${fromWord} ${total ?? 0}`;
    }

    function getRoleBadgeClass(roleId) {
        const colors = {
            1: 'bg-purple-100 text-purple-800',
            2: 'bg-blue-100 text-blue-800',
            3: 'bg-green-100 text-green-800',
            4: 'bg-gray-100 text-gray-800'
        };
        return colors[roleId] || 'bg-gray-100 text-gray-800';
    }

    function filterUsers() {
        currentPage = 1;
        loadUsers(currentPage);
    }

    function updatePagination(data) {
        document.getElementById('pagination-info').textContent =
            `{{ session('locale') === 'en' ? 'Showing' : 'Menampilkan' }} ${data.from || 0} {{ session('locale') === 'en' ? 'to' : 'sampai' }} ${data.to || 0} {{ session('locale') === 'en' ? 'of' : 'dari' }} ${data.total || 0} {{ session('locale') === 'en' ? 'results' : 'data' }}`;

        const controls = document.getElementById('pagination-controls');
        let html = '';

        if (data.current_page > 1) {
            html += `<button onclick="loadUsers(1)" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">«</button>`;
            html += `<button onclick="loadUsers(${data.current_page - 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">‹</button>`;
        }

        const start = Math.max(1, data.current_page - 2);
        const end = Math.min(data.last_page, data.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadUsers(${i})" class="px-4 py-2 rounded-lg transition-all duration-200 ${i === data.current_page ? 'bg-blue-600 text-white shadow-md' : 'border border-gray-300 hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600'}">${i}</button>`;
        }

        if (data.current_page < data.last_page) {
            html += `<button onclick="loadUsers(${data.current_page + 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">›</button>`;
            html += `<button onclick="loadUsers(${data.last_page})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 transition-all duration-200">»</button>`;
        }

        controls.innerHTML = html;
    }

    function openActivationModal(userId) {
        document.getElementById('activation-error').classList.add('hidden');
        document.getElementById('activation-action').value = '';
        document.getElementById('activation-role').value = '';
        document.getElementById('activation-reason').value = '';
        toggleActivationFields();
        document.getElementById('activation-user-id').value = userId;

        axios.get(`/web-api/users/${userId}`)
            .then(response => {
                const user = response.data.data;
                document.getElementById('activation-name').textContent = user.name || '-';
                document.getElementById('activation-nik').textContent = user.nik || '-';
                document.getElementById('activation-phone').textContent = user.phone || '-';
                document.getElementById('activation-email').textContent = user.email || '-';
                document.getElementById('activation-user-active').value = user.is_active ? '1' : '0';
                const deleteOption = document.querySelector('#activation-action option[value="delete"]');
                if (deleteOption) {
                    deleteOption.disabled = !!user.is_active;
                }

                const modal = document.getElementById('activation-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            })
            .catch(error => {
                console.error('Failed to load user detail:', error);
                alert("{{ session('locale') === 'en' ? 'Failed to load user detail' : 'Gagal memuat detail pengguna' }}");
            });
    }

    function toggleActivationFields() {
        const action = document.getElementById('activation-action').value;
        const roleWrap = document.getElementById('activation-role-wrap');
        const reasonWrap = document.getElementById('activation-reason-wrap');
        const confirmBtn = document.getElementById('activation-confirm-btn');
        const isEn = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';

        if (action === 'approve') {
            roleWrap.classList.remove('hidden');
            reasonWrap.classList.add('hidden');
            if (confirmBtn) {
                confirmBtn.textContent = isEn ? 'Approve & Activate' : 'Setujui & Aktifkan';
                confirmBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
                confirmBtn.classList.add('bg-green-600', 'hover:bg-green-700');
            }
        } else if (action === 'reject' || action === 'delete') {
            roleWrap.classList.add('hidden');
            reasonWrap.classList.remove('hidden');
            if (confirmBtn) {
                if (action === 'delete') {
                    confirmBtn.textContent = isEn ? 'Delete Account' : 'Hapus Akun';
                    confirmBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                    confirmBtn.classList.add('bg-red-600', 'hover:bg-red-700');
                } else {
                    confirmBtn.textContent = isEn ? 'Confirm' : 'Konfirmasi';
                    confirmBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
                    confirmBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                }
            }
        } else {
            roleWrap.classList.add('hidden');
            reasonWrap.classList.add('hidden');
            if (confirmBtn) {
                confirmBtn.textContent = isEn ? 'Approve & Activate' : 'Setujui & Aktifkan';
                confirmBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
                confirmBtn.classList.add('bg-green-600', 'hover:bg-green-700');
            }
        }
    }

    function closeActivationModal() {
        const modal = document.getElementById('activation-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmActivation() {
        const userId = document.getElementById('activation-user-id').value;
        const action = document.getElementById('activation-action').value;
        const roleId = document.getElementById('activation-role').value;
        const reason = document.getElementById('activation-reason').value.trim();
        const errorEl = document.getElementById('activation-error');
        const isActive = document.getElementById('activation-user-active').value === '1';

        if (!action) {
            errorEl.textContent = "{{ session('locale') === 'en' ? 'Please select an action.' : 'Pilih aksi terlebih dahulu.' }}";
            errorEl.classList.remove('hidden');
            return;
        }

        if (action === 'approve' && !roleId) {
            errorEl.textContent = "{{ session('locale') === 'en' ? 'Please select a role before activating.' : 'Pilih peran terlebih dahulu sebelum mengaktifkan.' }}";
            errorEl.classList.remove('hidden');
            return;
        }

        if ((action === 'reject' || action === 'delete') && !reason) {
            errorEl.textContent = "{{ session('locale') === 'en' ? 'Please provide a reason.' : 'Alasan wajib diisi.' }}";
            errorEl.classList.remove('hidden');
            return;
        }

        if (action === 'delete' && isActive) {
            errorEl.textContent = "{{ session('locale') === 'en' ? 'Active users cannot be deleted.' : 'Akun aktif tidak dapat dihapus.' }}";
            errorEl.classList.remove('hidden');
            return;
        }

        if (action === 'delete') {
            const confirmMessage = "{{ session('locale') === 'en' ? 'Are you sure you want to delete this account? This action cannot be undone.' : 'Apakah Anda yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan.' }}";
            if (!confirm(confirmMessage)) {
                return;
            }
        }

        axios.post(`/users/${userId}/activate`, { action, role_id: roleId, reason })
            .then(response => {
                if (response.data.success) {
                    alert(response.data.message || "{{ session('locale') === 'en' ? 'User activated successfully!' : 'Akun berhasil diaktifkan' }}");
                    closeActivationModal();
                    loadUsers(currentPage);
                }
            })
            .catch(error => {
                console.error('Failed to activate user:', error);
                const fallbackMessage = "{{ session('locale') === 'en' ? 'Failed to activate user' : 'Gagal mengaktifkan pengguna' }}";
                const responseMessage = error?.response?.data?.message;
                alert(responseMessage || fallbackMessage);
            });
    }

    // Load users on page load
    document.addEventListener('DOMContentLoaded', () => loadUsers());

    // Search on enter key
    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') filterUsers();
    });
    document.getElementById('per-page').addEventListener('change', () => loadUsers(1));
</script>
@endsection
