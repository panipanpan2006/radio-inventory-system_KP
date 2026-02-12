@extends('app')

@section('title', session('locale') === 'en' ? 'History & Reports - Radio Inventory' : 'Riwayat & Laporan - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-file-alt mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'History & Reports' : 'Riwayat & Laporan' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Create and view system history and reports' : 'Buat dan lihat riwayat serta laporan sistem' }}</p>
    </div>

    <!-- Report Types Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Borrowing Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-blue-50 px-6 py-4 border-b border-blue-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-arrow-right-arrow-left text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Borrowing Report' : 'Laporan Peminjaman' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'View all borrowing transactions with details and status' : 'Lihat semua transaksi peminjaman beserta detail dan status' }}</p>
                <button
                    onclick="loadReportForm('borrowing')"
                    class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium text-sm"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                </button>
            </div>
        </div>

        <!-- Return Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-green-50 px-6 py-4 border-b border-green-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-undo text-green-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Return Report' : 'Laporan Pengembalian' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Track all equipment returns and their conditions' : 'Lacak semua pengembalian alat dan kondisinya' }}</p>
                <button
                    onclick="loadReportForm('return')"
                    class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium text-sm"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                </button>
            </div>
        </div>

        <!-- Inventory Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-purple-50 px-6 py-4 border-b border-purple-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-boxes text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Inventory Report' : 'Laporan Inventaris' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Current equipment inventory status and availability' : 'Status dan ketersediaan inventaris alat saat ini' }}</p>
                <button
                    onclick="loadReportForm('inventory')"
                    class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium text-sm"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                </button>
            </div>
        </div>

        <!-- Worker Activity Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-orange-50 px-6 py-4 border-b border-orange-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-orange-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Worker Activity' : 'Aktivitas Pekerja' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Track worker borrowing and return activities' : 'Lacak aktivitas peminjaman dan pengembalian pekerja' }}</p>
                <button
                    onclick="loadReportForm('user_activity')"
                    class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition font-medium text-sm"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                </button>
            </div>
        </div>

        <!-- Damage Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-red-50 px-6 py-4 border-b border-red-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Damage Report' : 'Laporan Kerusakan' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Equipment damage and loss records' : 'Catatan kerusakan dan kehilangan alat' }}</p>
                <button
                    onclick="loadReportForm('damage')"
                    class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium text-sm"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                </button>
            </div>
        </div>

        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
            <!-- Loss Report -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-200 flex items-center gap-3">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-circle-xmark text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Loss Report' : 'Laporan Kehilangan' }}</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Uploaded loss forms and loss timestamps' : 'Formulir kehilangan yang diunggah dan waktu kehilangannya' }}</p>
                    <button
                        onclick="loadReportForm('lost')"
                        class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition font-medium text-sm"
                    >
                        <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                    </button>
                </div>
            </div>
        @endif

        @if(auth()->user()->role->name === 'Admin')
            <!-- Audit Log -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-history text-gray-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Audit Logs' : 'Log Audit' }}</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'System activity and audit trail' : 'Aktivitas sistem dan jejak audit' }}</p>
                    <button
                        onclick="loadReportForm('audit')"
                        class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition font-medium text-sm"
                    >
                        <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'View Report' : 'Lihat Laporan' }}
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Report Display Area -->
    <div id="report-container"></div>
</div>

<script>
    const isAdmin = "{{ auth()->user()->role->name === 'Admin' ? '1' : '0' }}" === '1';
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const equipmentTypes = @json($equipmentTypes ?? []);
    const equipmentStatuses = @json($equipmentStatuses ?? []);
    let selectedUserActivityId = null;
    let selectedUserActivityName = '';
    const reportCache = {};
    const reportPagination = {};

    function loadReportForm(reportType) {
        const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
        const reportLabels = isEnglish
            ? {
                borrowing: 'Borrowing',
                return: 'Return',
                inventory: 'Inventory',
                user_activity: 'Worker Activity',
                damage: 'Damage',
                lost: 'Loss',
                audit: 'Audit Logs'
            }
            : {
                borrowing: 'Peminjaman',
                return: 'Pengembalian',
                inventory: 'Inventaris',
                user_activity: 'Aktivitas Pekerja',
                damage: 'Kerusakan',
                lost: 'Kehilangan',
                audit: 'Log Audit'
            };

        if (reportType === 'audit' && !isAdmin) {
            showNotification('{{ session('locale') === 'en' ? 'Access denied' : 'Akses ditolak' }}', 'error');
            return;
        }

        if (reportType === 'user_activity') {
            renderUserActivitySection();
            return;
        }

        if (reportType === 'inventory') {
            renderInventorySection();
            return;
        }

        if (reportType === 'lost') {
            renderLostSection();
            return;
        }
        const selectedLabel = reportLabels[reportType] ?? reportType;
        const headingText = isEnglish
            ? `${selectedLabel} Report Filters`
            : `Filter Laporan ${selectedLabel}`;
        let form = `
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-filter text-blue-600"></i>${headingText}
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date From' : 'Tanggal Mulai' }}</label>
                        <input type="date" id="date-from" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date To' : 'Tanggal Akhir' }}</label>
                        <input type="date" id="date-to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Format' : 'Format' }}</label>
                        <select id="format" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="view">{{ session('locale') === 'en' ? 'View Online' : 'Lihat Online' }}</option>
                            <option value="pdf">{{ session('locale') === 'en' ? 'Download PDF' : 'Unduh PDF' }}</option>
                            <option value="excel">{{ session('locale') === 'en' ? 'Download Excel' : 'Unduh Excel' }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Show' : 'Tampilkan' }}</label>
                        <select id="report-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="generateReport('${reportType}')" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium">
                            <i class="fas fa-download mr-2"></i>{{ session('locale') === 'en' ? 'Generate' : 'Buat Laporan' }}
                        </button>
                    </div>
                </div>
                <div id="report-result" class="mt-8"></div>
            </div>
        `;
        document.getElementById('report-container').innerHTML = form;
        const perPage = document.getElementById('report-per-page');
        if (perPage) {
            perPage.addEventListener('change', () => {
                reportPagination['report-result'] = 1;
                if (reportCache['report-result']) {
                    renderReportTable('report-result');
                }
            });
        }
    }

    function generateReport(reportType) {
        const dateFrom = document.getElementById('date-from').value;
        const dateTo = document.getElementById('date-to').value;
        const format = document.getElementById('format').value;

        const params = {
            type: reportType,
            start_date: dateFrom,
            end_date: dateTo,
            format: format
        };

        if (format === 'view') {
            // Show loading
            const reportDisplay = document.getElementById('report-result');
            reportDisplay.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i><p class="mt-4 text-gray-600">{{ session('locale') === 'en' ? 'Generating report...' : 'Membuat laporan...' }}</p></div>';

            // Smooth scroll to report display with animation
            setTimeout(() => {
                reportDisplay.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);

            axios.get('/reports/generate', { params })
                .then(response => {
                    displayReport(response.data.data, reportType, 'report-result');
                })
                .catch(error => {
                    console.error('Failed to generate report:', error);
                    reportDisplay.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-circle text-4xl"></i><p class="mt-4">{{ session('locale') === 'en' ? 'Failed to generate report' : 'Gagal membuat laporan' }}</p></div>';
                });
        } else {
            const queryString = Object.keys(params)
                .map(key => encodeURIComponent(key) + '=' + encodeURIComponent(params[key]))
                .join('&');

            if (format === 'pdf') {
                showNotification('{{ session('locale') === 'en' ? 'Opening PDF preview...' : 'Membuka pratinjau PDF...' }}', 'info');
                window.open(`/reports/export?${queryString}`, '_blank');
                return;
            }

            showNotification('{{ session('locale') === 'en' ? 'Downloading report...' : 'Mengunduh laporan...' }}', 'info');
            window.location.href = `/reports/export?${queryString}`;
        }
    }

    function renderUserActivitySection() {
        const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
        const title = isEnglish ? 'Worker Activity' : 'Aktivitas Pekerja';
        const subtitle = isEnglish
            ? 'Select a worker to view borrowing and return activities'
            : 'Pilih pekerja untuk melihat aktivitas peminjaman dan pengembalian';

        const html = `
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fas fa-users text-orange-600"></i>${title}
                </h2>
                <p class="text-gray-600 mb-6">${subtitle}</p>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <div class="lg:col-span-1">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">${isEnglish ? 'Workers' : 'Daftar Pekerja'}</h3>
                                <span class="text-xs text-gray-500" id="user-activity-count">-</span>
                            </div>
                            <input id="user-activity-search" type="text" placeholder="${isEnglish ? 'Search name...' : 'Cari nama...'}" class="mt-3 w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <div id="user-activity-list" class="mt-4 space-y-2 max-h-96 overflow-y-auto"></div>
                        </div>
                    </div>
                    <div class="lg:col-span-3">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="font-semibold text-gray-900" id="user-activity-selected">${isEnglish ? 'Select a worker' : 'Pilih pekerja'}</h3>
                                    <p class="text-xs text-gray-500" id="user-activity-selected-desc">${isEnglish ? 'Activity data will appear here' : 'Data aktivitas akan tampil di sini'}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Date From' : 'Tanggal Mulai'}</label>
                                    <input type="date" id="ua-date-from" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Date To' : 'Tanggal Akhir'}</label>
                                    <input type="date" id="ua-date-to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Format' : 'Format'}</label>
                                    <select id="ua-format" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="view">${isEnglish ? 'View Online' : 'Lihat Online'}</option>
                                        <option value="pdf">${isEnglish ? 'Download PDF' : 'Unduh PDF'}</option>
                                        <option value="excel">${isEnglish ? 'Download Excel' : 'Unduh Excel'}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Show' : 'Tampilkan'}</label>
                                    <select id="ua-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="all">${isEnglish ? 'All' : 'Semua'}</option>
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="flex items-end md:col-span-4">
                                    <button onclick="generateUserActivity()" class="inline-flex items-center justify-center bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700 transition font-medium whitespace-nowrap h-11 w-full">
                                        <i class="fas fa-download mr-2"></i>${isEnglish ? 'Generate' : 'Buat Laporan'}
                                    </button>
                                </div>
                            </div>
                            <div id="user-activity-result" class="mt-6"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('report-container').innerHTML = html;
        loadUserActivityUsers();
        const searchInput = document.getElementById('user-activity-search');
        if (searchInput) {
            searchInput.addEventListener('input', () => renderUserActivityList());
        }
        const perPage = document.getElementById('ua-per-page');
        if (perPage) {
            perPage.addEventListener('change', () => {
                reportPagination['user-activity-result'] = 1;
                if (reportCache['user-activity-result']) {
                    renderReportTable('user-activity-result');
                }
            });
        }
    }

    let userActivityUsers = [];

    function loadUserActivityUsers() {
        axios.get('/web-api/users', { params: { per_page: 'all' } })
            .then(response => {
                const users = response.data.data?.data || response.data.data || [];
                userActivityUsers = users.filter(u => String(u.role?.name || '').toLowerCase() === 'pekerja');
                renderUserActivityList();
                const counter = document.getElementById('user-activity-count');
                if (counter) {
                    const label = isEnglish
                        ? (userActivityUsers.length === 1 ? 'worker' : 'workers')
                        : 'pekerja';
                    counter.textContent = `${userActivityUsers.length} ${label}`;
                }
            })
            .catch(error => {
                console.error('Failed to load users:', error);
                const list = document.getElementById('user-activity-list');
                if (list) {
                    list.innerHTML = `<div class="text-sm text-red-600">{{ session('locale') === 'en' ? 'Failed to load users' : 'Gagal memuat pengguna' }}</div>`;
                }
            });
    }

    function renderUserActivityList() {
        const list = document.getElementById('user-activity-list');
        const search = (document.getElementById('user-activity-search')?.value || '').toLowerCase();
        if (!list) return;
        const filtered = userActivityUsers.filter(u => String(u.name || '').toLowerCase().includes(search));
        if (!filtered.length) {
            list.innerHTML = `<div class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'No workers found' : 'Tidak ada pekerja' }}</div>`;
            return;
        }

        list.innerHTML = filtered.map(u => `
            <button type="button" class="w-full text-left px-3 py-2 rounded-lg border border-gray-200 hover:bg-orange-50 hover:border-orange-200 transition" onclick="selectUserActivity(${u.id}, '${String(u.name || '').replace(/'/g, "\\'")}')">
                <div class="font-medium text-gray-900">${u.name}</div>
                <div class="text-xs text-gray-500">${u.nik || '-'}</div>
            </button>
        `).join('');
    }

    function selectUserActivity(userId, userName) {
        selectedUserActivityId = userId;
        selectedUserActivityName = userName;
        const title = document.getElementById('user-activity-selected');
        const desc = document.getElementById('user-activity-selected-desc');
        if (title) title.textContent = userName;
        if (desc) desc.textContent = '{{ session('locale') === 'en' ? 'Set filters and generate activity report' : 'Atur filter dan buat laporan aktivitas' }}';
    }

    function generateUserActivity() {
        if (!selectedUserActivityId) {
            showNotification('{{ session('locale') === 'en' ? 'Select a worker first' : 'Pilih pekerja terlebih dahulu' }}', 'error');
            return;
        }

        const dateFrom = document.getElementById('ua-date-from')?.value || '';
        const dateTo = document.getElementById('ua-date-to')?.value || '';
        const format = document.getElementById('ua-format')?.value || 'view';

        const params = {
            user_id: selectedUserActivityId,
            start_date: dateFrom,
            end_date: dateTo,
            format: format
        };

        if (format === 'view') {
            const reportDisplay = document.getElementById('user-activity-result');
            if (reportDisplay) {
                reportDisplay.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-4xl text-orange-600"></i><p class="mt-4 text-gray-600">{{ session('locale') === 'en' ? 'Loading activity...' : 'Memuat aktivitas...' }}</p></div>';
            }

            axios.get('/reports/user-activity', { params })
                .then(response => {
                    displayReport(response.data.data, 'user_activity', 'user-activity-result');
                })
                .catch(error => {
                    console.error('Failed to load user activity:', error);
                    if (reportDisplay) {
                        reportDisplay.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-circle text-4xl"></i><p class="mt-4">{{ session('locale') === 'en' ? 'Failed to load activity' : 'Gagal memuat aktivitas' }}</p></div>';
                    }
                });
        } else {
            const queryString = Object.keys(params)
                .map(key => encodeURIComponent(key) + '=' + encodeURIComponent(params[key]))
                .join('&');

            if (format === 'pdf') {
                showNotification('{{ session('locale') === 'en' ? 'Opening PDF preview...' : 'Membuka pratinjau PDF...' }}', 'info');
                window.open(`/reports/user-activity/export?${queryString}`, '_blank');
                return;
            }

            showNotification('{{ session('locale') === 'en' ? 'Downloading report...' : 'Mengunduh laporan...' }}', 'info');
            window.location.href = `/reports/user-activity/export?${queryString}`;
        }
    }

    function renderInventorySection() {
        const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
        const title = isEnglish ? 'Inventory Report Filters' : 'Filter Laporan Inventaris';
        const typeOptions = ['<option value="">' + (isEnglish ? 'All Types' : 'Semua Tipe') + '</option>']
            .concat(equipmentTypes.map(t => `<option value="${t.id}">${t.name}</option>`))
            .join('');
        const statusOptions = ['<option value="">' + (isEnglish ? 'All Status' : 'Semua Status') + '</option>']
            .concat(equipmentStatuses.map(s => `<option value="${s.id}">${s.status_name}</option>`))
            .join('');

        const html = `
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-filter text-blue-600"></i>${title}
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Search' : 'Nama atau Kode'}</label>
                        <input type="text" id="inv-search" placeholder="${isEnglish ? 'Equipment name or code' : 'Nama atau kode alat'}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Type' : 'Tipe Alat'}</label>
                        <select id="inv-type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">${typeOptions}</select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Status' : 'Status Alat'}</label>
                        <select id="inv-status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">${statusOptions}</select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Format' : 'Format'}</label>
                        <select id="inv-format" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="view">${isEnglish ? 'View Online' : 'Lihat Online'}</option>
                            <option value="pdf">${isEnglish ? 'Download PDF' : 'Unduh PDF'}</option>
                            <option value="excel">${isEnglish ? 'Download Excel' : 'Unduh Excel'}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Show' : 'Tampilkan'}</label>
                        <select id="inv-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">${isEnglish ? 'All' : 'Semua'}</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="generateInventoryReport()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105 font-medium">
                            <i class="fas fa-download mr-2"></i>${isEnglish ? 'Generate' : 'Buat Laporan'}
                        </button>
                    </div>
                </div>
                <div id="inventory-result" class="mt-6"></div>
            </div>
        `;

        document.getElementById('report-container').innerHTML = html;
        const perPage = document.getElementById('inv-per-page');
        if (perPage) {
            perPage.addEventListener('change', () => {
                reportPagination['inventory-result'] = 1;
                if (reportCache['inventory-result']) {
                    renderReportTable('inventory-result');
                }
            });
        }
    }

    function generateInventoryReport() {
        const search = document.getElementById('inv-search')?.value || '';
        const typeId = document.getElementById('inv-type')?.value || '';
        const statusId = document.getElementById('inv-status')?.value || '';
        const format = document.getElementById('inv-format')?.value || 'view';

        const params = {
            type: 'inventory',
            search: search,
            type_id: typeId,
            status_id: statusId,
            format: format
        };

        if (format === 'view') {
            const reportDisplay = document.getElementById('inventory-result');
            if (reportDisplay) {
                reportDisplay.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i><p class="mt-4 text-gray-600">{{ session('locale') === 'en' ? 'Generating report...' : 'Membuat laporan...' }}</p></div>';
            }

            axios.get('/reports/generate', { params })
                .then(response => {
                    displayReport(response.data.data, 'inventory', 'inventory-result');
                })
                .catch(error => {
                    console.error('Failed to generate report:', error);
                    if (reportDisplay) {
                        reportDisplay.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-circle text-4xl"></i><p class="mt-4">{{ session('locale') === 'en' ? 'Failed to generate report' : 'Gagal membuat laporan' }}</p></div>';
                    }
                });
        } else {
            const queryString = Object.keys(params)
                .map(key => encodeURIComponent(key) + '=' + encodeURIComponent(params[key]))
                .join('&');

            if (format === 'pdf') {
                showNotification('{{ session('locale') === 'en' ? 'Opening PDF preview...' : 'Membuka pratinjau PDF...' }}', 'info');
                window.open(`/reports/export?${queryString}`, '_blank');
                return;
            }

            showNotification('{{ session('locale') === 'en' ? 'Downloading report...' : 'Mengunduh laporan...' }}', 'info');
            window.location.href = `/reports/export?${queryString}`;
        }
    }

    function renderLostSection() {
        const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
        const title = isEnglish ? 'Loss Report' : 'Laporan Kehilangan';
        const subtitle = isEnglish
            ? 'View uploaded loss forms with their timestamps'
            : 'Lihat formulir kehilangan yang diunggah beserta waktunya';

        const html = `
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fas fa-file-circle-xmark text-yellow-600"></i>${title}
                </h2>
                <p class="text-gray-600 mb-6">${subtitle}</p>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Date From' : 'Tanggal Mulai'}</label>
                        <input type="date" id="lost-date-from" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Date To' : 'Tanggal Akhir'}</label>
                        <input type="date" id="lost-date-to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Format' : 'Format'}</label>
                        <select id="lost-format" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <option value="view">${isEnglish ? 'View Online' : 'Lihat Online'}</option>
                            <option value="pdf">${isEnglish ? 'Download PDF' : 'Unduh PDF'}</option>
                            <option value="excel">${isEnglish ? 'Download Excel' : 'Unduh Excel'}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Show' : 'Tampilkan'}</label>
                        <select id="lost-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <option value="all">${isEnglish ? 'All' : 'Semua'}</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="generateLostReport()" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition font-medium">
                            <i class="fas fa-download mr-2"></i>${isEnglish ? 'Generate' : 'Buat Laporan'}
                        </button>
                    </div>
                </div>
                <div id="lost-result" class="mt-6"></div>
            </div>
        `;

        document.getElementById('report-container').innerHTML = html;
        const perPage = document.getElementById('lost-per-page');
        if (perPage) {
            perPage.addEventListener('change', () => {
                reportPagination['lost-result'] = 1;
                if (reportCache['lost-result']) {
                    renderReportTable('lost-result');
                }
            });
        }
    }

    function generateLostReport() {
        const dateFrom = document.getElementById('lost-date-from')?.value || '';
        const dateTo = document.getElementById('lost-date-to')?.value || '';
        const format = document.getElementById('lost-format')?.value || 'view';

        if (format === 'view') {
            const reportDisplay = document.getElementById('lost-result');
            if (reportDisplay) {
                reportDisplay.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-4xl text-yellow-600"></i><p class="mt-4 text-gray-600">{{ session('locale') === 'en' ? 'Loading loss report...' : 'Memuat laporan kehilangan...' }}</p></div>';
            }

            axios.get('/reports/generate', {
                params: {
                    type: 'lost',
                    start_date: dateFrom,
                    end_date: dateTo,
                    format: 'view'
                }
            })
                .then(response => {
                    displayReport(response.data.data, 'lost', 'lost-result');
                })
                .catch(error => {
                    console.error('Failed to load loss report:', error);
                    if (reportDisplay) {
                        reportDisplay.innerHTML = '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-circle text-4xl"></i><p class="mt-4">{{ session('locale') === 'en' ? 'Failed to load loss report' : 'Gagal memuat laporan kehilangan' }}</p></div>';
                    }
                });
            return;
        }

        const params = {
            type: 'lost',
            start_date: dateFrom,
            end_date: dateTo,
            format: format
        };
        const queryString = Object.keys(params)
            .map(key => encodeURIComponent(key) + '=' + encodeURIComponent(params[key]))
            .join('&');

        if (format === 'pdf') {
            showNotification('{{ session('locale') === 'en' ? 'Opening PDF preview...' : 'Membuka pratinjau PDF...' }}', 'info');
            window.open(`/reports/export?${queryString}`, '_blank');
            return;
        }

        showNotification('{{ session('locale') === 'en' ? 'Downloading report...' : 'Mengunduh laporan...' }}', 'info');
        window.location.href = `/reports/export?${queryString}`;
    }

    function showNotification(message, type) {
        const colors = {
            success: 'bg-green-100 border-green-500 text-green-800',
            error: 'bg-red-100 border-red-500 text-red-800',
            info: 'bg-blue-100 border-blue-500 text-blue-800'
        };

        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-4 rounded-lg border-l-4 shadow-lg ${colors[type]} z-50 animate-slide-in`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-3"></i>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    function displayReport(data, reportType, targetId = 'report-result') {
        reportCache[targetId] = { data, reportType };
        if (!reportPagination[targetId]) {
            reportPagination[targetId] = 1;
        }
        renderReportTable(targetId);
    }

    function getPerPageValue(targetId) {
        if (targetId === 'report-result') return document.getElementById('report-per-page')?.value || '10';
        if (targetId === 'inventory-result') return document.getElementById('inv-per-page')?.value || '10';
        if (targetId === 'user-activity-result') return document.getElementById('ua-per-page')?.value || '10';
        if (targetId === 'lost-result') return document.getElementById('lost-per-page')?.value || '10';
        return '10';
    }

    function changeReportPage(targetId, page) {
        reportPagination[targetId] = page;
        renderReportTable(targetId);
    }

    function renderPagination(targetId, totalItems, perPage, currentPage) {
        if (perPage === 'all' || totalItems <= perPage) return '';
        const totalPages = Math.ceil(totalItems / perPage);
        const prevDisabled = currentPage <= 1;
        const nextDisabled = currentPage >= totalPages;
        return `
            <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 bg-gray-50">
                <div class="text-sm text-gray-600">
                    ${isEnglish ? 'Page' : 'Halaman'} ${currentPage} ${isEnglish ? 'of' : 'dari'} ${totalPages}
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="px-3 py-1.5 rounded-lg border ${prevDisabled ? 'text-gray-400 border-gray-200' : 'text-gray-700 border-gray-300 hover:bg-gray-100'}" ${prevDisabled ? 'disabled' : ''} onclick="changeReportPage('${targetId}', ${currentPage - 1})">
                        ${isEnglish ? 'Prev' : 'Sebelumnya'}
                    </button>
                    <button type="button" class="px-3 py-1.5 rounded-lg border ${nextDisabled ? 'text-gray-400 border-gray-200' : 'text-gray-700 border-gray-300 hover:bg-gray-100'}" ${nextDisabled ? 'disabled' : ''} onclick="changeReportPage('${targetId}', ${currentPage + 1})">
                        ${isEnglish ? 'Next' : 'Berikutnya'}
                    </button>
                </div>
            </div>
        `;
    }

    function renderReportTable(targetId) {
        const cache = reportCache[targetId];
        if (!cache) return;
        const { data, reportType } = cache;
        const perPageRaw = getPerPageValue(targetId);
        const perPage = perPageRaw === 'all' ? 'all' : parseInt(perPageRaw, 10) || 10;
        const currentPage = reportPagination[targetId] || 1;

        if (reportType === 'damage') {
            displayDamageReport(data, targetId, perPage, currentPage);
            return;
        }

        if (reportType === 'lost') {
            displayLostReport(data, targetId, perPage, currentPage);
            return;
        }

        let html = '<div class="bg-white rounded-lg shadow overflow-hidden mt-4"><table class="w-full"><thead class="bg-gray-50 border-b"><tr>';

        if (data && data.columns) {
            data.columns.forEach(col => {
                html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">${col}</th>`;
            });
            html += '</tr></thead><tbody class="divide-y">';

            const rows = data.rows || [];
            const totalItems = rows.length;
            const start = perPage === 'all' ? 0 : (currentPage - 1) * perPage;
            const end = perPage === 'all' ? totalItems : start + perPage;
            const pageRows = rows.slice(start, end);

            if (pageRows.length) {
                pageRows.forEach(row => {
                    html += '<tr class="hover:bg-gray-50">';
                    const rowValues = Array.isArray(row) ? row : Object.values(row);
                    rowValues.forEach(val => {
                        html += `<td class="px-6 py-4 text-sm text-gray-900">${val ?? '-'}</td>`;
                    });
                    html += '</tr>';
                });
            } else {
                html += `<tr><td colspan="${data.columns.length}" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'No data available' : 'Tidak ada data' }}</td></tr>`;
            }

            html += '</tbody></table>' + renderPagination(targetId, totalItems, perPage, currentPage) + '</div>';
        } else {
            html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'No data' : 'Tidak ada data' }}</th></tr></thead><tbody class="divide-y">`;
            html += '</tbody></table></div>';
        }

        const target = document.getElementById(targetId);
        if (target) {
            target.innerHTML = html;
        }
    }

    function displayDamageReport(data, targetId, perPage = 10, currentPage = 1) {
        let html = '<div class="bg-white rounded-lg shadow overflow-hidden mt-4"><table class="w-full"><thead class="bg-gray-50 border-b"><tr>';
        const columns = data?.columns || [];
        const rows = data?.rows_meta || data?.rows || [];

        const viewLabel = isEnglish ? 'View' : 'Lihat';
        if (columns.length) {
            columns.forEach(col => {
                html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">${col}</th>`;
            });
            html += '</tr></thead><tbody class="divide-y">';

            const totalItems = rows.length;
            const start = perPage === 'all' ? 0 : (currentPage - 1) * perPage;
            const end = perPage === 'all' ? totalItems : start + perPage;
            const pageRows = rows.slice(start, end);

            if (pageRows && pageRows.length) {
                pageRows.forEach(row => {
                    html += '<tr class="hover:bg-gray-50">';
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_name ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_code ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_type ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.borrower ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.officer ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">`;
                    html += `<button type="button" class="px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs hover:bg-red-700" onclick='openDamageModal(${JSON.stringify(row).replace(/'/g, "&apos;")})'>${viewLabel}</button>`;
                    html += `</td>`;
                    html += '</tr>';
                });
            } else {
                html += `<tr><td colspan="${columns.length}" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'No data available' : 'Tidak ada data' }}</td></tr>`;
            }

            html += '</tbody></table>' + renderPagination(targetId, totalItems, perPage, currentPage) + '</div>';
        } else {
            html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'No data' : 'Tidak ada data' }}</th></tr></thead><tbody class="divide-y">`;
            html += '</tbody></table></div>';
        }

        const target = document.getElementById(targetId);
        if (target) {
            target.innerHTML = html;
        }
    }

    function displayLostReport(data, targetId, perPage = 10, currentPage = 1) {
        let html = '<div class="bg-white rounded-lg shadow overflow-hidden mt-4"><table class="w-full"><thead class="bg-gray-50 border-b"><tr>';
        const columns = data?.columns || [];
        const rows = data?.rows_meta || data?.rows || [];

        const viewLabel = isEnglish ? 'View' : 'Lihat';
        const downloadLabel = isEnglish ? 'Download' : 'Unduh';
        const fallbackName = isEnglish ? 'loss-form.pdf' : 'form-kehilangan.pdf';
        if (columns.length) {
            columns.forEach(col => {
                html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">${col}</th>`;
            });
            html += '</tr></thead><tbody class="divide-y">';

            const totalItems = rows.length;
            const start = perPage === 'all' ? 0 : (currentPage - 1) * perPage;
            const end = perPage === 'all' ? totalItems : start + perPage;
            const pageRows = rows.slice(start, end);

            if (pageRows && pageRows.length) {
                pageRows.forEach(row => {
                    const hasForm = !!row.lost_form_url;
                    html += '<tr class="hover:bg-gray-50">';
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_name ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_code ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.equipment_type ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.borrower ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.officer ?? '-'}</td>`;
                    html += `<td class="px-6 py-4 text-sm text-gray-900">${row.loss_date_time ?? '-'}</td>`;
                    html += '<td class="px-6 py-4 text-sm text-gray-900">';
                    if (hasForm) {
                        const safeUrl = String(row.lost_form_url).replace(/'/g, "\\'");
                        const safeName = String(row.lost_form_name || fallbackName).replace(/'/g, "\\'");
                        html += '<div class="flex items-center gap-2">';
                        html += `<button type="button" class="px-3 py-1.5 rounded-lg bg-yellow-600 text-white text-xs hover:bg-yellow-700" onclick="openLostForm('${safeUrl}')">${viewLabel}</button>`;
                        html += `<a class="px-3 py-1.5 rounded-lg border border-yellow-600 text-yellow-700 text-xs hover:bg-yellow-50" href="${row.lost_form_url}" download="${safeName}">${downloadLabel}</a>`;
                        html += '</div>';
                    } else {
                        html += '<span class="text-gray-400 text-xs">-</span>';
                    }
                    html += '</td>';
                    html += '</tr>';
                });
            } else {
                html += `<tr><td colspan="${columns.length}" class="px-6 py-4 text-center text-gray-500">{{ session('locale') === 'en' ? 'No data available' : 'Tidak ada data' }}</td></tr>`;
            }

            html += '</tbody></table>' + renderPagination(targetId, totalItems, perPage, currentPage) + '</div>';
        } else {
            html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'No data' : 'Tidak ada data' }}</th></tr></thead><tbody class="divide-y">`;
            html += '</tbody></table></div>';
        }

        const target = document.getElementById(targetId);
        if (target) {
            target.innerHTML = html;
        }
    }

    function openLostForm(url) {
        if (!url) return;
        window.open(url, '_blank');
    }

    function formatDateTimeShort(dateString, timeString) {
        if (!dateString || dateString === '-') return '-';
        const cleanDate = String(dateString).split('T')[0].split(' ')[0];
        const hasTime = !!(timeString && timeString !== '-');
        const isoString = hasTime ? `${cleanDate}T${timeString}` : cleanDate;
        const date = new Date(isoString);

        if (Number.isNaN(date.getTime())) {
            const timeSuffix = hasTime ? ` - ${timeString}` : '';
            return `${dateString}${timeSuffix}`;
        }

        const locale = isEnglish ? 'en-US' : 'id-ID';
        const datePart = new Intl.DateTimeFormat(locale, {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(date);
        const timePart = new Intl.DateTimeFormat(locale, {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(date);

        return `${datePart} - ${timePart}`;
    }

    function openDamageModal(row) {
        const modal = document.getElementById('damage-modal');
        if (!modal) return;
        const imageUrl = row.damage_photo_url || '';
        const imageEl = document.getElementById('damage-modal-image');
        const imageBtn = document.getElementById('damage-modal-image-btn');
        if (imageEl) imageEl.src = imageUrl;
        if (imageBtn) imageBtn.dataset.fullsrc = imageUrl;
        if (imageEl) imageEl.classList.toggle('hidden', !imageUrl);
        if (imageBtn) imageBtn.classList.toggle('cursor-zoom-in', !!imageUrl);
        document.getElementById('damage-modal-image-empty').classList.toggle('hidden', !!imageUrl);
        document.getElementById('damage-modal-description').textContent = row.damage_description || '-';
        document.getElementById('damage-modal-eq-name').textContent = row.equipment_name || '-';
        document.getElementById('damage-modal-eq-code').textContent = row.equipment_code || '-';
        document.getElementById('damage-modal-borrower').textContent = row.borrower || '-';
        document.getElementById('damage-modal-officer').textContent = row.officer || '-';
        document.getElementById('damage-modal-borrow-date-time').textContent = formatDateTimeShort(row.borrow_date, row.borrow_time);
        document.getElementById('damage-modal-damage-date-time').textContent = formatDateTimeShort(row.return_date, row.return_time);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openDamageImageFull() {
        const imageBtn = document.getElementById('damage-modal-image-btn');
        const src = imageBtn?.dataset?.fullsrc || '';
        if (!src) return;
        const lightbox = document.getElementById('damage-image-lightbox');
        const lightboxImage = document.getElementById('damage-lightbox-image');
        if (!lightbox || !lightboxImage) return;
        lightboxImage.src = src;
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
    }

    function closeDamageImageLightbox() {
        const lightbox = document.getElementById('damage-image-lightbox');
        const lightboxImage = document.getElementById('damage-lightbox-image');
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        if (lightboxImage) lightboxImage.src = '';
    }

    function closeDamageModal() {
        const modal = document.getElementById('damage-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        const img = document.getElementById('damage-modal-image');
        if (img) img.src = '';
        closeDamageImageLightbox();
    }
</script>
<div id="damage-modal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
    <div class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl mx-4">
        <button type="button" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700" onclick="closeDamageModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ session('locale') === 'en' ? 'Damage Details' : 'Detail Kerusakan' }}</h3>
            <button id="damage-modal-image-btn" type="button" class="w-full h-40 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden flex items-center justify-center" onclick="openDamageImageFull()">
                <img id="damage-modal-image" src="" alt="" class="w-full h-full object-contain hidden">
                <div id="damage-modal-image-empty" class="text-center text-gray-400">
                    <i class="fas fa-image text-3xl mb-2"></i>
                    <p class="text-xs">{{ session('locale') === 'en' ? 'No image available' : 'Tidak ada foto' }}</p>
                </div>
            </button>
            <div class="text-center text-xs text-gray-700 mt-2">
                <p id="damage-modal-eq-name" class="font-semibold">-</p>
                <p id="damage-modal-eq-code" class="text-gray-500">-</p>
            </div>
            <div class="mt-4">
                <label class="text-sm font-medium text-gray-500 uppercase">{{ session('locale') === 'en' ? 'Description' : 'Deskripsi' }}</label>
                <p id="damage-modal-description" class="text-gray-900 mt-2">-</p>
            </div>
            <div class="border-t pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-600 whitespace-nowrap">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}:</span>
                        <span id="damage-modal-borrower" class="font-semibold text-gray-900 whitespace-nowrap">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 whitespace-nowrap">{{ session('locale') === 'en' ? 'Borrow Date Time' : 'Tanggal & Waktu Pinjam' }}:</span>
                        <span id="damage-modal-borrow-date-time" class="font-semibold text-gray-900 whitespace-nowrap">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 whitespace-nowrap">{{ session('locale') === 'en' ? 'Damage Date Time' : 'Tanggal & Waktu Kerusakan' }}:</span>
                        <span id="damage-modal-damage-date-time" class="font-semibold text-gray-900 whitespace-nowrap">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 whitespace-nowrap">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}:</span>
                        <span id="damage-modal-officer" class="font-semibold text-gray-900 whitespace-nowrap">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="damage-image-lightbox" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[60]">
    <button type="button" class="absolute top-4 right-4 text-white/80 hover:text-white" onclick="closeDamageImageLightbox()">
        <i class="fas fa-times text-xl"></i>
    </button>
    <div class="max-w-5xl w-full px-4">
        <img id="damage-lightbox-image" src="" alt="" class="w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">
    </div>
</div>
@endsection
