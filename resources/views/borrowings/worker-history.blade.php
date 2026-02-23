@extends('app')

@section('title', session('locale') === 'en' ? 'Borrowing History - Radio Inventory' : 'Riwayat Peminjaman - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-history mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Borrowing History' : 'Riwayat Peminjaman' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Track your borrowing activities' : 'Lacak aktivitas peminjaman Anda' }}</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date From' : 'Tanggal Mulai' }}</label>
                <input type="date" id="history-date-from" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Date To' : 'Tanggal Akhir' }}</label>
                <input type="date" id="history-date-to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Show' : 'Tampilkan' }}</label>
                <select id="history-per-page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="all">{{ session('locale') === 'en' ? 'All' : 'Semua' }}</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Search' : 'Cari' }}</label>
                <div class="flex gap-3">
                    <input type="text" id="history-search" placeholder="{{ session('locale') === 'en' ? 'Transaction code, officer, equipment...' : 'Kode transaksi, petugas, alat...' }}" class="flex-1 pl-3 pr-1 py-2 border border-gray-300 rounded-lg text-align-left text-gray-700 placeholder-gray-500 focus:border-transparent">
                    <button type="button" onclick="loadHistory()" class="inline-flex items-center justify-center bg-blue-600 text-white px-14 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                        <i class="fas fa-search mr-2"></i>{{ session('locale') === 'en' ? 'Search' : 'Cari' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="history-list" class="space-y-4"></div>
</div>

<script>
    const historyLocale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";
    function formatDateTime(dateValue, timeValue) {
        if (!dateValue) return '-';

        const date = new Date(`${dateValue}T00:00:00`);
        const datePart = Number.isNaN(date.getTime())
            ? dateValue
            : date.toLocaleDateString(historyLocale);

        const timePart = timeValue
            ? String(timeValue).slice(0, 8).replace(/:/g, '.')
            : '-';

        return `${datePart}, ${timePart}`;
    }

    function renderHistory(items) {
        const container = document.getElementById('history-list');
        if (!items.length) {
            container.innerHTML = `
                <div class="text-center text-gray-500 py-8 bg-white rounded-lg shadow">
                    {{ session('locale') === 'en' ? 'No borrowing history' : 'Belum melakukan peminjaman' }}
                </div>
            `;
            return;
        }

        container.innerHTML = items.map(item => {
            const statusText = item.status === 'returned'
                ? '{{ session('locale') === 'en' ? 'Returned' : 'Dikembalikan' }}'
                : '{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}';
            return `
                <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="font-semibold text-gray-900">${item.transaction_code}</div>
                        <span class="text-xs px-2 py-1 rounded-full ${item.status === 'returned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">${statusText}</span>
                    </div>
                    <div class="text-sm text-gray-700 space-y-2">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar text-blue-500"></i>
                            <span>${formatDateTime(item.borrow_date, item.borrow_time)}</span>
                            ${item.return_date ? `<span class="text-gray-400">-</span><span>${formatDateTime(item.return_date, item.return_time)}</span>` : ''}
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-stopwatch text-orange-500"></i>
                            <span>{{ session('locale') === 'en' ? 'Duration' : 'Durasi' }}: ${item.duration}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user text-purple-500"></i>
                            <span>{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}: ${item.officer_name} | {{ session('locale') === 'en' ? 'Receiver' : 'Terima' }}: ${item.receiver_name}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-box text-gray-600"></i>
                            <span>{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }} (${item.equipment_codes.split(',').length}): ${item.equipment_codes}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-clipboard-check text-green-600"></i>
                            <span>{{ session('locale') === 'en' ? 'Condition' : 'Kondisi' }}: ${item.conditions}</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function loadHistory() {
        const startDate = document.getElementById('history-date-from')?.value || '';
        const endDate = document.getElementById('history-date-to')?.value || '';
        const search = document.getElementById('history-search')?.value || '';
        const perPage = document.getElementById('history-per-page')?.value || '10';

        const params = {
            start_date: startDate,
            end_date: endDate,
            search: search,
            per_page: perPage
        };

        axios.get('/web-api/worker/borrowings/history', { params })
            .then(response => {
                const items = response.data.data || [];
                renderHistory(items);
            })
            .catch(error => {
                console.error('Failed to load history:', error);
                document.getElementById('history-list').innerHTML = `
                    <div class="text-center text-red-500 py-8 bg-white rounded-lg shadow">
                        {{ session('locale') === 'en' ? 'Failed to load history' : 'Gagal memuat riwayat' }}
                    </div>
                `;
            });
    }

    document.addEventListener('DOMContentLoaded', loadHistory);
</script>
@endsection
