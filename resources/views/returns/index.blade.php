@extends('app')

@section('title', session('locale') === 'en' ? 'Return List - Radio Inventory' : 'Daftar Pengembalian - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-undo mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Return Transactions' : 'Transaksi Pengembalian' }}
            </h1>
            <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Manage equipment returns' : 'Kelola pengembalian alat' }}</p>
        </div>
        @if(auth()->user()->role->name === 'Petugas' || auth()->user()->role->name === 'Manager')
            <a href="{{ route('returns.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium flex items-center gap-2">
                <i class="fas fa-plus"></i>{{ session('locale') === 'en' ? 'Process Return' : 'Proses Pengembalian' }}
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-2"></i>{{ session('locale') === 'en' ? 'Search' : 'Cari' }}
                </label>
                <input
                    type="text"
                    id="search"
                    placeholder="{{ session('locale') === 'en' ? 'Equipment or borrower' : 'Nama alat atau peminjam' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar mr-2"></i>{{ session('locale') === 'en' ? 'Date From' : 'Tanggal Mulai' }}
                </label>
                <input
                    type="date"
                    id="date-from"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div class="flex items-end">
                <button id="filter-btn" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-filter mr-2"></i>{{ session('locale') === 'en' ? 'Filter' : 'Saring' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Returns Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Returned' : 'Dikembalikan' }}</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Condition' : 'Kondisi' }}</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Actions' : 'Aksi' }}</th>
                </tr>
            </thead>
            <tbody id="returns-table" class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-2"></i>{{ session('locale') === 'en' ? 'Loading returns...' : 'Memuat pengembalian...' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="mt-6 flex justify-center gap-2"></div>
</div>

<script>
    const locale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";

    function normalizeCondition(condition) {
        if (condition === 'good') return 'returned';
        if (condition === 'other') return 'not_returned';
        return condition;
    }

    function getConditionLabel(condition) {
        const normalized = normalizeCondition(condition);
        if (normalized === 'returned') return 'Dikembalikan';
        if (normalized === 'damaged') return 'Rusak';
        if (normalized === 'lost') return 'Hilang';
        if (normalized === 'not_returned') return 'Belum Dikembalikan';
        return '-';
    }

    function getConditionBadgeClass(condition) {
        const normalized = normalizeCondition(condition);
        if (normalized === 'returned') return 'bg-green-100 text-green-800';
        if (normalized === 'damaged') return 'bg-red-100 text-red-800';
        if (normalized === 'lost') return 'bg-gray-100 text-gray-800';
        if (normalized === 'not_returned') return 'bg-yellow-100 text-yellow-800';
        return 'bg-gray-100 text-gray-800';
    }

    function loadReturns(page = 1) {
        const search = document.getElementById('search').value;
        const dateFrom = document.getElementById('date-from').value;

        axios.get('/api/returns', {
            params: {
                page,
                search,
                date_from: dateFrom,
                per_page: 15
            }
        })
        .then(response => {
            const payload = response.data?.data || {};
            const rows = Array.isArray(payload) ? payload : (payload.data || []);
            renderReturnsTable(rows);
            renderPagination(response.data);
        })
        .catch(error => {
            console.error('Failed to load returns:', error);
            document.getElementById('returns-table').innerHTML =
                '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">{{ session('locale') === 'en' ? 'Failed to load returns' : 'Gagal memuat pengembalian' }}</td></tr>';
        });
    }

    function renderReturnsTable(returns) {
        const normalizedRows = (returns || []).map((item) => {
            const details = Array.isArray(item?.details) ? item.details : [];
            const firstDetail = details[0] || {};
            const firstEquipment = firstDetail?.equipment || {};
            const borrowingTx = item?.borrowing_transaction || item?.borrowingTransaction || {};
            const borrower = borrowingTx?.borrower || {};

            return {
                id: item?.id,
                equipment_name: item?.equipment_name || firstEquipment?.name || '-',
                equipment_code: item?.equipment_code || firstEquipment?.code || '-',
                borrower_name: item?.borrower_name || borrower?.name || '-',
                borrowed_date: item?.borrowed_date || borrowingTx?.borrow_date || '-',
                returned_date: item?.returned_date || item?.return_date || '-',
                condition: item?.condition || firstDetail?.returned_condition || '-',
            };
        });

        const html = normalizedRows.map(r => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-microphone text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">${r.equipment_name}</p>
                            <p class="text-xs text-gray-500">${r.equipment_code}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">${r.borrower_name}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${r.borrowed_date && r.borrowed_date !== '-' ? new Date(r.borrowed_date).toLocaleDateString(locale) : '-'}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${r.returned_date && r.returned_date !== '-' ? new Date(r.returned_date).toLocaleDateString(locale) : '-'}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full ${getConditionBadgeClass(r.condition)}">
                        ${getConditionLabel(r.condition)}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ url('returns') }}/${r.id}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i>${locale === 'en-US' ? 'View' : 'Lihat'}
                    </a>
                </td>
            </tr>
        `).join('');

        document.getElementById('returns-table').innerHTML = html ||
            '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">{{ session('locale') === 'en' ? 'No returns found' : 'Data pengembalian tidak ditemukan' }}</td></tr>';
    }

    function renderPagination(data) {
        const container = document.getElementById('pagination');
        const meta = data?.meta || data?.data?.meta || data?.data || null;
        if (!meta || Number(meta.last_page || 1) <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '';
        if (meta.current_page > 1) {
            html += `<button onclick="loadReturns(${meta.current_page - 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">${locale === 'en-US' ? '← Previous' : '← Sebelumnya'}</button>`;
        }

        for (let i = 1; i <= Math.min(5, meta.last_page); i++) {
            html += `<button onclick="loadReturns(${i})" class="px-4 py-2 rounded-lg ${i === meta.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-gray-50'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadReturns(${meta.current_page + 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">${locale === 'en-US' ? 'Next →' : 'Berikutnya →'}</button>`;
        }

        container.innerHTML = html;
    }

    document.getElementById('filter-btn').addEventListener('click', () => loadReturns(1));
    document.getElementById('search').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') loadReturns(1);
    });

    document.addEventListener('DOMContentLoaded', loadReturns);
</script>
@endsection
