@extends('app')

@section('title', session('locale') === 'en' ? 'Reports - Radio Inventory' : 'Laporan - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-file-alt mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Reports' : 'Laporan' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Generate and view system reports' : 'Buat dan lihat laporan sistem' }}</p>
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

        <!-- User Activity Report -->
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-orange-50 px-6 py-4 border-b border-orange-200 flex items-center gap-3">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-orange-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">{{ session('locale') === 'en' ? 'User Activity' : 'Aktivitas Pengguna' }}</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">{{ session('locale') === 'en' ? 'Track user borrowing and return activities' : 'Lacak aktivitas peminjaman dan pengembalian pengguna' }}</p>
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
    </div>

    <!-- Report Display Area -->
    <div id="report-container"></div>
</div>

<script>
    function loadReportForm(reportType) {
        let form = `
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-filter text-blue-600"></i>{{ session('locale') === 'en' ? 'Report Filters' : 'Filter Laporan' }}
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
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
                    displayReport(response.data.data, reportType);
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

    function displayReport(data, reportType) {
        let html = '<div class="bg-white rounded-lg shadow overflow-hidden mt-4"><table class="w-full"><thead class="bg-gray-50 border-b"><tr>';

        if (data && data.columns) {
            data.columns.forEach(col => {
                html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">${col}</th>`;
            });
            html += '</tr></thead><tbody class="divide-y">';

            if (data.rows && data.rows.length) {
                data.rows.forEach(row => {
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
        } else {
            html += `<th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'No data' : 'Tidak ada data' }}</th></tr></thead><tbody class="divide-y">`;
        }

        html += '</tbody></table></div>';
        document.getElementById('report-result').innerHTML = html;
    }
</script>
@endsection
