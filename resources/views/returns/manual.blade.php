@extends('app')

@section('title', session('locale') === 'en' ? 'Manual Return - Radio Inventory' : 'Pengembalian Manual - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-clipboard-check mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Manual Return' : 'Pengembalian Manual' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Select a worker and borrowing transaction to continue the return.' : 'Pilih pekerja dan transaksi peminjaman untuk melanjutkan pengembalian.' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-users mr-2 text-green-600"></i>{{ session('locale') === 'en' ? 'Workers' : 'Pekerja' }}
                </h2>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Search Worker (Name or NIK)' : 'Cari Pekerja (Nama atau NIK)' }}</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input id="worker-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Type name or NIK...' : 'Ketik nama atau NIK...' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                    <button id="worker-search-btn" type="button" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 text-gray-600">
                            <tr>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Worker Name' : 'Nama Pekerja' }}</th>
                                <th class="text-left py-2 px-3">NIK</th>
                                <th class="text-right py-2 px-3">{{ session('locale') === 'en' ? 'Action' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody id="worker-results">
                            <tr><td colspan="3" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Use search to display workers.' : 'Gunakan pencarian untuk menampilkan pekerja.' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="worker-pagination" class="mt-4 flex flex-wrap justify-center gap-2"></div>

                <div class="mt-6">
                    <p class="mb-3 text-sm text-gray-600">{{ session('locale') === 'en' ? 'Note: If the worker is not found, they must register an account.' : 'Catatan : Apabila pekerja tidak ditemukan, maka pekerja harus melakukan pendaftaran akun' }}</p>
                    <div class="flex justify-end">
                        <button id="cancel-worker" type="button" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-times mr-2"></i>{{ session('locale') === 'en' ? 'Cancel Selection' : 'Batal Pilih' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-list mr-2 text-purple-600"></i>{{ session('locale') === 'en' ? 'Select Borrowing Transaction' : 'Pilih Transaksi Peminjaman' }}
                </h2>
                <select id="borrowing-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" disabled>
                    <option value="">{{ session('locale') === 'en' ? '-- Select Active Transaction --' : '-- Pilih Transaksi Aktif --' }}</option>
                </select>

                <div id="borrowing-details" class="hidden mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ session('locale') === 'en' ? 'Transaction Code:' : 'Kode Transaksi:' }}</span>
                        <span id="borrowing-code" class="font-semibold"></span>
                    </div>
                    <div class="flex justify-between mt-2">
                        <span class="text-gray-600">{{ session('locale') === 'en' ? 'Borrow Date:' : 'Tanggal Pinjam:' }}</span>
                        <span id="borrowing-date" class="font-semibold"></span>
                    </div>
                    <div class="flex justify-between mt-2">
                        <span class="text-gray-600">{{ session('locale') === 'en' ? 'Officer:' : 'Petugas:' }}</span>
                        <span id="borrowing-officer" class="font-semibold"></span>
                    </div>
                </div>

                <button type="button" id="next-step" class="mt-6 w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 disabled:opacity-60" disabled>
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'Next' : 'Lanjut' }}
                </button>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user-check mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Current Return' : 'Pengembalian Saat Ini' }}
                </h2>
                <div id="worker-info" class="hidden space-y-2 text-sm text-gray-700">
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Name:' : 'Nama:' }}</span> <span id="worker-name" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">NIK:</span> <span id="worker-nik" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Email:' : 'Email:' }}</span> <span id="worker-email" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Phone:' : 'Telepon:' }}</span> <span id="worker-phone" class="font-semibold">-</span></div>
                </div>
                <div id="worker-empty" class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Please select a worker first.' : 'Silakan pilih pekerja terlebih dahulu.' }}</div>
            </div>
        </div>
    </div>
</div>

<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const workerSearch = document.getElementById('worker-search');
    const workerSearchBtn = document.getElementById('worker-search-btn');
    const cancelWorkerBtn = document.getElementById('cancel-worker');
    const borrowingSelect = document.getElementById('borrowing-select');
    const nextStepButton = document.getElementById('next-step');

    let activeBorrowings = [];
    let selectedWorker = null;

    function renderWorkerResults(items) {
        if (!items.length) {
            document.getElementById('worker-results').innerHTML = `<tr><td colspan="3" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No workers found.' : 'Tidak ada pekerja ditemukan.'}</td></tr>`;
            return;
        }
        const html = items.map(worker => `
            <tr class="border-b border-gray-200/50 hover:bg-green-50">
                <td class="py-2 px-3 text-gray-700">${worker.name}</td>
                <td class="py-2 px-3 text-gray-600">${worker.nik || '-'}</td>
                <td class="py-2 px-3 text-right">
                    <button type="button" class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700" onclick='selectWorker(${worker.id}, ${JSON.stringify(worker.name)}, ${JSON.stringify(worker.nik || "-")}, ${JSON.stringify(worker.email || "-")}, ${JSON.stringify(worker.phone || "-")})'>${isEnglish ? 'Select' : 'Pilih'}</button>
                </td>
            </tr>
        `).join('');
        document.getElementById('worker-results').innerHTML = html;
    }

    function renderWorkerPagination(data) {
        const container = document.getElementById('worker-pagination');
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
            html += `<button onclick="loadWorkers(1)" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-green-50">«</button>`;
            html += `<button onclick="loadWorkers(${meta.current_page - 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-green-50">‹</button>`;
        }

        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadWorkers(${i})" class="px-3 py-1 rounded-lg ${i === meta.current_page ? 'bg-green-600 text-white' : 'border border-gray-300 hover:bg-green-50'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadWorkers(${meta.current_page + 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-green-50">›</button>`;
            html += `<button onclick="loadWorkers(${meta.last_page})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-green-50">»</button>`;
        }

        container.innerHTML = html;
    }

    function loadWorkers(page = 1) {
        const search = workerSearch.value.trim();
        axios.get('/web-api/users', { params: { search, role_id: 4, is_active: 1, per_page: 10, page } })
            .then(res => {
                const paginator = res.data.data || {};
                const items = paginator.data || [];
                renderWorkerResults(items);
                renderWorkerPagination(paginator);
            })
            .catch(() => {
                document.getElementById('worker-results').innerHTML = `<tr><td colspan="3" class="py-4 px-3 text-center text-red-500">${isEnglish ? 'Failed to load workers.' : 'Gagal memuat pekerja.'}</td></tr>`;
            });
    }

    function selectWorker(id, name, nik, email, phone) {
        selectedWorker = { id, name, nik, email, phone };
        document.getElementById('worker-name').textContent = name || '-';
        document.getElementById('worker-nik').textContent = nik || '-';
        document.getElementById('worker-email').textContent = email || '-';
        document.getElementById('worker-phone').textContent = phone || '-';
        document.getElementById('worker-info').classList.remove('hidden');
        document.getElementById('worker-empty').classList.add('hidden');

        axios.get('/web-api/borrowings/active-by-user', { params: { user_id: id } })
            .then(res => {
                activeBorrowings = res.data.data || [];
                borrowingSelect.innerHTML = `<option value="">${isEnglish ? '-- Select Active Transaction --' : '-- Pilih Transaksi Aktif --'}</option>`;
                activeBorrowings.forEach(tx => {
                    const option = document.createElement('option');
                    option.value = tx.id;
                    option.textContent = `${tx.transaction_code} - ${formatBorrowDate(tx.borrow_date, tx.borrow_time)}`;
                    borrowingSelect.appendChild(option);
                });
                borrowingSelect.disabled = activeBorrowings.length === 0;
                borrowingSelect.classList.toggle('bg-gray-100', borrowingSelect.disabled);
                borrowingSelect.classList.toggle('bg-white', !borrowingSelect.disabled);
                document.getElementById('borrowing-details').classList.add('hidden');
                nextStepButton.disabled = true;
            })
            .catch(() => {
                borrowingSelect.disabled = true;
                borrowingSelect.innerHTML = `<option value="">${isEnglish ? '-- Select Active Transaction --' : '-- Pilih Transaksi Aktif --'}</option>`;
                borrowingSelect.classList.add('bg-gray-100');
                borrowingSelect.classList.remove('bg-white');
                alert(isEnglish ? 'Failed to load active transactions.' : 'Gagal memuat transaksi aktif pekerja.');
            });
    }

    function clearWorker() {
        selectedWorker = null;
        document.getElementById('worker-info').classList.add('hidden');
        document.getElementById('worker-empty').classList.remove('hidden');
        borrowingSelect.disabled = true;
        borrowingSelect.innerHTML = `<option value="">${isEnglish ? '-- Select Active Transaction --' : '-- Pilih Transaksi Aktif --'}</option>`;
        borrowingSelect.classList.add('bg-gray-100');
        borrowingSelect.classList.remove('bg-white');
        document.getElementById('borrowing-details').classList.add('hidden');
        nextStepButton.disabled = true;
    }

    workerSearchBtn.addEventListener('click', () => loadWorkers(1));
    workerSearch.addEventListener('keyup', (event) => {
        if (event.key === 'Enter') {
            loadWorkers(1);
        }
    });
    cancelWorkerBtn.addEventListener('click', clearWorker);

    document.addEventListener('DOMContentLoaded', () => loadWorkers(1));

    borrowingSelect.classList.toggle('bg-gray-100', borrowingSelect.disabled);
    borrowingSelect.classList.toggle('bg-white', !borrowingSelect.disabled);

    borrowingSelect.addEventListener('change', () => {
        const selectedId = borrowingSelect.value;
        const tx = activeBorrowings.find(item => String(item.id) === String(selectedId));
        if (!tx) {
            document.getElementById('borrowing-details').classList.add('hidden');
            nextStepButton.disabled = true;
            return;
        }
        document.getElementById('borrowing-details').classList.remove('hidden');
        document.getElementById('borrowing-code').textContent = tx.transaction_code;
        document.getElementById('borrowing-date').textContent = formatBorrowDate(tx.borrow_date, tx.borrow_time);
        document.getElementById('borrowing-officer').textContent = tx.officer?.name || '-';
        nextStepButton.disabled = false;
    });

    nextStepButton.addEventListener('click', () => {
        const selectedId = borrowingSelect.value;
        if (!selectedId) {
            alert(isEnglish ? 'Please select a borrowing transaction.' : 'Silakan pilih transaksi peminjaman.');
            return;
        }
        window.location.href = `/returns/create/items?borrowing_id=${encodeURIComponent(selectedId)}`;
    });

    function formatBorrowDate(dateString, timeString) {
        if (!dateString) return '-';
        let isoString = dateString;
        if (timeString) {
            const datePart = dateString.split('T')[0].split(' ')[0];
            isoString = `${datePart}T${timeString}`;
        }
        const date = new Date(isoString);
        if (Number.isNaN(date.getTime())) return dateString;
        const datePart = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(date);
        const timePart = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(date);
        return `${datePart} - ${timePart}`;
    }
</script>
@endsection
