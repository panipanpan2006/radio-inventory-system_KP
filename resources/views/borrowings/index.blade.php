@extends('app')

@section('title', 'Borrowing List - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-arrow-right-arrow-left mr-3 text-blue-600"></i>Borrowing Transactions
            </h1>
            <p class="text-gray-600 mt-2">Manage equipment borrowing records</p>
        </div>
        @if(auth()->user()->role->name === 'Petugas' || auth()->user()->role->name === 'Manager')
            <a href="{{ route('borrowings.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
                <i class="fas fa-plus"></i>New Borrowing
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-2"></i>Search
                </label>
                <input
                    type="text"
                    id="search"
                    placeholder="Equipment or borrower"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-circle mr-2"></i>Status
                </label>
                <select id="status-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="returned">Returned</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar mr-2"></i>Date Range
                </label>
                <input
                    type="date"
                    id="date-from"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div class="flex items-end">
                <button id="filter-btn" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Borrowing Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Equipment</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Borrower</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Borrowed Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Due Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody id="borrowing-table" class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Loading borrowing records...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="mt-6 flex justify-center gap-2"></div>
</div>

<script>
    let currentPage = 1;

    function loadBorrowings(page = 1) {
        const search = document.getElementById('search').value;
        const status = document.getElementById('status-filter').value;
        const dateFrom = document.getElementById('date-from').value;

        axios.get('/api/borrowings', {
            params: {
                page,
                search,
                status,
                date_from: dateFrom,
                per_page: 15
            }
        })
        .then(response => {
            const data = response.data.data;
            renderBorrowingTable(data);
            renderPagination(response.data);
        })
        .catch(error => {
            console.error('Failed to load borrowings:', error);
            document.getElementById('borrowing-table').innerHTML =
                '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Failed to load borrowings</td></tr>';
        });
    }

    function renderBorrowingTable(borrowings) {
        const html = borrowings.map(b => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-microphone text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">${b.equipment_name}</p>
                            <p class="text-xs text-gray-500">${b.equipment_code}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">${b.borrower_name}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${new Date(b.borrowed_date).toLocaleDateString()}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${b.due_date}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        ${b.status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'}">
                        ${b.status}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2">
                        <a href="{{ url('borrowings') }}/${b.id}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm font-medium transition">
                            <i class="fas fa-eye"></i>View
                        </a>
                        @if(auth()->user()->role->name === 'Petugas' || auth()->user()->role->name === 'Manager')
                            <a href="{{ url('returns/create?borrowing_id=') }}${b.id}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 text-sm font-medium transition">
                                <i class="fas fa-undo"></i>Return
                            </a>
                        @endif
                    </div>
                </td>
            </tr>
        `).join('');

        document.getElementById('borrowing-table').innerHTML = html ||
            '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No borrowing records found</td></tr>';
    }

    function renderPagination(data) {
        const container = document.getElementById('pagination');
        if (data.meta.last_page <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '';
        if (data.meta.current_page > 1) {
            html += `<button onclick="loadBorrowings(${data.meta.current_page - 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">← Previous</button>`;
        }

        for (let i = 1; i <= Math.min(5, data.meta.last_page); i++) {
            html += `<button onclick="loadBorrowings(${i})" class="px-4 py-2 rounded-lg ${i === data.meta.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-gray-50'}">${i}</button>`;
        }

        if (data.meta.current_page < data.meta.last_page) {
            html += `<button onclick="loadBorrowings(${data.meta.current_page + 1})" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Next →</button>`;
        }

        container.innerHTML = html;
    }

    document.getElementById('filter-btn').addEventListener('click', () => loadBorrowings(1));
    document.getElementById('search').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') loadBorrowings(1);
    });

    document.addEventListener('DOMContentLoaded', loadBorrowings);
</script>
@endsection
