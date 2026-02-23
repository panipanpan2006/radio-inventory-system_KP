@extends('app')

@section('title', session('locale') === 'en' ? 'System Logs - Radio Inventory' : 'Log Sistem - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-history mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'System Logs' : 'Log Sistem' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Real-time system activity and audit trail' : 'Riwayat aktivitas sistem dan jejak audit secara real-time' }}</p>
    </div>

    <div class="bg-white rounded-lg shadow p-8 mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <i class="fas fa-filter text-blue-600"></i>{{ session('locale') === 'en' ? 'System Log Filters' : 'Filter Log Sistem' }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date From' : 'Tanggal Mulai' }}</label>
                <input type="date" id="log-date-from" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date To' : 'Tanggal Akhir' }}</label>
                <input type="date" id="log-date-to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Format' : 'Format' }}</label>
                <select id="log-format" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="view">{{ session('locale') === 'en' ? 'View Online' : 'Lihat Online' }}</option>
                    <option value="pdf">{{ session('locale') === 'en' ? 'Download PDF' : 'Unduh PDF' }}</option>
                    <option value="excel">{{ session('locale') === 'en' ? 'Download Excel' : 'Unduh Excel' }}</option>
                    <option value="csv">CSV</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Show' : 'Tampilkan' }}</label>
                <select id="log-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="flex items-end">
                <button id="log-filter-btn" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-filter mr-2"></i>{{ session('locale') === 'en' ? 'Filter' : 'Filter' }}
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">No</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'User' : 'Pengguna' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Operation' : 'Operasi' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Table' : 'Tabel' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</th>
                    </tr>
                </thead>
                <tbody id="system-log-body">
                    <tr class="border-b border-gray-100">
                        <td colspan="5" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <div id="system-log-total" class="text-sm text-gray-500"></div>
            <div id="system-log-pagination" class="flex flex-wrap items-center gap-2"></div>
        </div>
    </div>
</div>

<script>
    let currentPage = 1;

    function buildParams(page = 1) {
        return {
            start_date: document.getElementById('log-date-from')?.value || '',
            end_date: document.getElementById('log-date-to')?.value || '',
            format: document.getElementById('log-format')?.value || 'view',
            per_page: document.getElementById('log-per-page')?.value || '10',
            page
        };
    }

    function renderRows(payload) {
        const tbody = document.getElementById('system-log-body');
        const totalEl = document.getElementById('system-log-total');

        const rows = payload?.data || [];
        if (!rows.length) {
            tbody.innerHTML = `<tr class="border-b border-gray-100"><td colspan="5" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No data found' : 'Tidak ada data' }}</td></tr>`;
            if (totalEl) totalEl.textContent = '';
            return;
        }

        tbody.innerHTML = rows.map(row => `
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="py-2 px-3 text-gray-900">${row.no ?? '-'}</td>
                <td class="py-2 px-3 text-gray-900">${row.user_name ?? '-'}</td>
                <td class="py-2 px-3 text-gray-600">${row.operation ?? '-'}</td>
                <td class="py-2 px-3 text-gray-600">${row.table_name ?? '-'}</td>
                <td class="py-2 px-3 text-gray-600">${row.time ?? '-'}</td>
            </tr>
        `).join('');

        if (totalEl) {
            const total = payload.total ?? rows.length;
            totalEl.textContent = `{{ session('locale') === 'en' ? 'Total' : 'Total' }}: ${total}`;
        }
    }

    function renderPagination(payload) {
        const pager = document.getElementById('system-log-pagination');
        if (!pager) return;

        const current = Number(payload?.current_page || 1);
        const last = Number(payload?.last_page || 1);

        if (last <= 1) {
            pager.innerHTML = '';
            return;
        }

        const buttons = [];
        const start = Math.max(1, current - 2);
        const end = Math.min(last, current + 2);

        for (let page = start; page <= end; page++) {
            buttons.push(`<button type="button" onclick="loadSystemLogs(${page})" class="px-3 py-1 rounded-lg ${page === current ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-blue-50'}">${page}</button>`);
        }

        pager.innerHTML = buttons.join('');
    }

    function loadSystemLogs(page = 1) {
        currentPage = page;
        const params = buildParams(page);
        const format = params.format;

        if (format !== 'view') {
            const query = new URLSearchParams({
                start_date: params.start_date,
                end_date: params.end_date,
                format: format
            }).toString();

            if (format === 'pdf') {
                window.open(`/system-logs/export?${query}`, '_blank');
            } else {
                window.location.href = `/system-logs/export?${query}`;
            }
            return;
        }

        axios.get('/web-api/system-logs', { params })
            .then(response => {
                const payload = response.data.data || { data: [] };
                renderRows(payload);
                renderPagination(payload);
            })
            .catch(error => {
                console.error('Failed to load system logs:', error);
                const tbody = document.getElementById('system-log-body');
                if (tbody) {
                    tbody.innerHTML = `<tr class="border-b border-gray-100"><td colspan="5" class="py-4 px-3 text-center text-red-500">{{ session('locale') === 'en' ? 'Failed to load data' : 'Gagal memuat data' }}</td></tr>`;
                }
            });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('log-filter-btn');
        if (btn) {
            btn.addEventListener('click', () => loadSystemLogs(1));
        }

        const perPage = document.getElementById('log-per-page');
        if (perPage) {
            perPage.addEventListener('change', () => loadSystemLogs(1));
        }

        loadSystemLogs(1);
        setInterval(() => {
            if ((document.getElementById('log-format')?.value || 'view') === 'view') {
                loadSystemLogs(currentPage);
            }
        }, 10000);
    });
</script>
@endsection
