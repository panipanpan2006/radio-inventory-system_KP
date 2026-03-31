@extends('app')

@section('title', session('locale') === 'en' ? 'Manual Return - Radio Inventory' : 'Pengembalian Manual - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-clipboard-check mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Manual Return' : 'Pengembalian Manual' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Select worker, then choose borrowed equipment to continue return check.' : 'Pilih pekerja, lalu pilih alat yang dipinjam untuk lanjut ke pengecekan pengembalian.' }}</p>
    </div>

    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6 flex flex-col h-full">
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

                <div class="mt-auto pt-6">
                    <p class="mb-3 text-sm text-gray-600">{{ session('locale') === 'en' ? 'Note: If the worker is not found, they must register an account.' : 'Catatan : Apabila pekerja tidak ditemukan, maka pekerja harus melakukan pendaftaran akun' }}</p>
                    <div class="flex justify-end">
                        <button id="cancel-worker" type="button" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-times mr-2"></i>{{ session('locale') === 'en' ? 'Cancel Selection' : 'Batal Pilih' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 flex flex-col h-full overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-user-check mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Current Return' : 'Pengembalian Saat Ini' }}
                    </h2>
                    <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</span>
                </div>
                <div class="text-xs text-gray-500 mb-3" id="worker-info-summary">
                    <span>{{ session('locale') === 'en' ? 'Name:' : 'Nama:' }} <span id="worker-name" class="font-semibold text-gray-700">-</span></span>
                    <span class="ml-4">NIK: <span id="worker-nik" class="font-semibold text-gray-700">-</span></span>
                </div>
                <div id="selected-equipment" class="text-sm text-gray-600 flex-1 min-h-0 overflow-y-auto pr-1">{{ session('locale') === 'en' ? 'No equipment selected.' : 'Belum ada alat dipilih.' }}</div>
                <div class="mt-auto pt-4">
                    <button id="save-return" type="button" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed" disabled>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-check text-xs"></i>
                            </span>
                            {{ session('locale') === 'en' ? 'Save' : 'Simpan' }}
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-list mr-2 text-purple-600"></i>{{ session('locale') === 'en' ? 'Select Borrowed Equipment' : 'Pilih Alat yang Dipinjam' }}
            </h2>
            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                        <tr>
                            <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Code' : 'Kode Alat' }}</th>
                            <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Name' : 'Nama Alat' }}</th>
                            <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Type' : 'Tipe Alat' }}</th>
                            <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Location' : 'Lokasi' }}</th>
                            <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Borrowed At' : 'Waktu Peminjaman' }}</th>
                            <th class="text-right py-2 px-3">{{ session('locale') === 'en' ? 'Action' : 'Aksi' }}</th>
                        </tr>
                    </thead>
                    <tbody id="borrowed-items-body">
                        <tr><td colspan="6" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Select worker first.' : 'Pilih pekerja terlebih dahulu.' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@php
    $workerOptions = [];
    foreach (($workers ?? collect()) as $worker) {
        $workerOptions[] = [
            'id' => $worker->id,
            'name' => $worker->name,
            'nik' => $worker->nik,
            'email' => $worker->email,
            'phone' => $worker->phone,
        ];
    }
@endphp

<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const allWorkers = @json($workerOptions);
    const workerSearch = document.getElementById('worker-search');
    const workerSearchBtn = document.getElementById('worker-search-btn');
    const cancelWorkerBtn = document.getElementById('cancel-worker');
    const borrowedItemsBody = document.getElementById('borrowed-items-body');
    const selectedEquipmentContainer = document.getElementById('selected-equipment');
    const saveReturnButton = document.getElementById('save-return');

    let activeBorrowedItems = [];
    let selectedWorker = null;
    const selectedBorrowedItems = new Map();
    let workerSearchDebounce = null;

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
                    <button type="button" data-worker-id="${Number(worker.id)}" class="px-3 py-1.5 rounded-lg text-sm ${selectedWorker && Number(selectedWorker.id) === Number(worker.id) ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'}" ${selectedWorker && Number(selectedWorker.id) === Number(worker.id) ? 'disabled' : ''} onclick='selectWorker(${worker.id}, ${JSON.stringify(worker.name)}, ${JSON.stringify(worker.nik || "-")}, ${JSON.stringify(worker.email || "-")}, ${JSON.stringify(worker.phone || "-")})'>${selectedWorker && Number(selectedWorker.id) === Number(worker.id) ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih')}</button>
                </td>
            </tr>
        `).join('');
        document.getElementById('worker-results').innerHTML = html;
    }

    function updateWorkerSelectionButtons(selectedId) {
        document.querySelectorAll('#worker-results button[data-worker-id]').forEach(button => {
            const workerId = Number(button.getAttribute('data-worker-id'));
            const isSelected = Number.isFinite(workerId) && Number(selectedId) === workerId;
            button.disabled = isSelected;
            button.className = `px-3 py-1.5 rounded-lg text-sm ${isSelected ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'}`;
            button.textContent = isSelected ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih');
        });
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
        const perPage = 10;

        if (Array.isArray(allWorkers) && allWorkers.length) {
            const keyword = search.toLowerCase();
            const filtered = allWorkers.filter(worker => {
                const name = (worker.name || '').toLowerCase();
                const nik = (worker.nik || '').toLowerCase();
                return keyword === '' || name.includes(keyword) || nik.includes(keyword);
            });

            const lastPage = Math.max(1, Math.ceil(filtered.length / perPage));
            const safePage = Math.min(Math.max(1, page), lastPage);
            const start = (safePage - 1) * perPage;
            const items = filtered.slice(start, start + perPage);

            renderWorkerResults(items);
            renderWorkerPagination({
                current_page: safePage,
                last_page: lastPage
            });
            return;
        }

        const params = { search, role_name: 'Pekerja', is_active: 1, per_page: 10, page };
        const request = window.axios
            ? window.axios.get('/web-api/users', { params }).then(response => response.data)
            : fetch(`/web-api/users?${new URLSearchParams(params).toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(response => response.json());

        request
            .then(payload => {
                const paginator = payload?.data || {};
                const items = paginator?.data || [];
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
        selectedBorrowedItems.clear();
        renderSelectedBorrowedItems();

        const request = window.axios
            ? window.axios.get('/web-api/borrowings/active-by-user', { params: { user_id: id } }).then(response => response.data)
            : fetch(`/web-api/borrowings/active-by-user?${new URLSearchParams({ user_id: id }).toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(response => response.json());

        request
            .then(payload => {
                activeBorrowedItems = payload?.data || [];
                renderBorrowedItems(activeBorrowedItems);
                updateWorkerSelectionButtons(id);
            })
            .catch(() => {
                borrowedItemsBody.innerHTML = `<tr><td colspan="6" class="py-4 px-3 text-center text-red-500">${isEnglish ? 'Failed to load borrowed equipment.' : 'Gagal memuat alat yang dipinjam.'}</td></tr>`;
                updateWorkerSelectionButtons(id);
            });
    }

    function clearWorker() {
        selectedWorker = null;
        document.getElementById('worker-name').textContent = '-';
        document.getElementById('worker-nik').textContent = '-';
        activeBorrowedItems = [];
        selectedBorrowedItems.clear();
        renderSelectedBorrowedItems();
        borrowedItemsBody.innerHTML = `<tr><td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'Select worker first.' : 'Pilih pekerja terlebih dahulu.'}</td></tr>`;
        updateWorkerSelectionButtons(null);
    }

    workerSearchBtn.addEventListener('click', () => loadWorkers(1));
    workerSearch.addEventListener('keyup', (event) => {
        if (event.key === 'Enter') {
            loadWorkers(1);
        }
    });
    workerSearch.addEventListener('input', () => {
        if (workerSearchDebounce) {
            clearTimeout(workerSearchDebounce);
        }
        workerSearchDebounce = setTimeout(() => loadWorkers(1), 250);
    });
    cancelWorkerBtn.addEventListener('click', clearWorker);

    loadWorkers(1);

    function getTransferBadge(item) {
        if (!item?.is_transfer_result) {
            return '';
        }
        const source = item.transfer_from_name || '-';
        const label = isEnglish ? `Transfer result from ${source}` : `Hasil perpindahan dari ${source}`;
        return `<span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-purple-100 text-purple-700">${label}</span>`;
    }

    function renderBorrowedItems(items) {
        if (!items.length) {
            borrowedItemsBody.innerHTML = `<tr><td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No borrowed equipment found for this worker.' : 'Tidak ada alat dipinjam untuk pekerja ini.'}</td></tr>`;
            return;
        }

        borrowedItemsBody.innerHTML = items.map(item => {
            const whenText = formatBorrowDate(item.borrow_date, item.borrow_time);
            const isSelected = selectedBorrowedItems.has(Number(item.equipment_id));
            return `
                <tr class="border-b border-gray-200/60 hover:bg-green-50">
                    <td class="py-2 px-3 text-gray-900 font-medium">${item.equipment_code || '-'}</td>
                    <td class="py-2 px-3 text-gray-700">${item.equipment_name || '-'}${getTransferBadge(item)}</td>
                    <td class="py-2 px-3 text-gray-600">${item.equipment_type || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${item.location || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${whenText}</td>
                    <td class="py-2 px-3 text-right">
                        <button type="button" class="px-3 py-1.5 rounded-lg text-sm ${isSelected ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'}" ${isSelected ? 'disabled' : ''} onclick="selectBorrowedItem(${Number(item.equipment_id)})">${isSelected ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih')}</button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function selectBorrowedItem(equipmentId) {
        const target = activeBorrowedItems.find(item => Number(item.equipment_id) === Number(equipmentId));
        if (!target) {
            alert(isEnglish ? 'Failed to read selected equipment.' : 'Gagal membaca data alat yang dipilih.');
            return;
        }

        const selectedList = Array.from(selectedBorrowedItems.values());
        if (selectedList.length > 0) {
            const firstBorrowingId = Number(selectedList[0].borrowing_transaction_id);
            if (firstBorrowingId !== Number(target.borrowing_transaction_id)) {
                alert(isEnglish
                    ? 'For now, selected equipment must come from the same borrowing transaction.'
                    : 'Untuk saat ini, alat yang dipilih harus berasal dari transaksi peminjaman yang sama.');
                return;
            }
        }

        selectedBorrowedItems.set(Number(target.equipment_id), target);
        renderSelectedBorrowedItems();
        renderBorrowedItems(activeBorrowedItems);
    }

    function removeSelectedEquipment(equipmentId) {
        selectedBorrowedItems.delete(Number(equipmentId));
        renderSelectedBorrowedItems();
        renderBorrowedItems(activeBorrowedItems);
    }

    function renderSelectedBorrowedItems() {
        const selectedItems = Array.from(selectedBorrowedItems.values());
        if (!selectedItems.length) {
            selectedEquipmentContainer.textContent = isEnglish ? 'No equipment selected.' : 'Belum ada alat dipilih.';
            saveReturnButton.disabled = true;
            return;
        }

        selectedEquipmentContainer.innerHTML = selectedItems.map(item => `
            <div class="flex items-center justify-between border-b border-gray-200/50 py-2">
                <div>
                    <div class="font-medium text-gray-900">${item.equipment_code || '-'}</div>
                    <div class="text-xs text-gray-500">${item.equipment_name || '-'} • ${item.equipment_type || '-'}</div>
                </div>
                <button type="button" class="inline-flex items-center justify-center px-3 py-1 border border-red-300 rounded-md text-red-600 text-sm font-medium hover:bg-red-50 hover:border-red-500 transition" onclick="removeSelectedEquipment(${Number(item.equipment_id)})">${isEnglish ? 'Remove' : 'Hapus'}</button>
            </div>
        `).join('');

        saveReturnButton.disabled = !selectedWorker;
    }

    saveReturnButton.addEventListener('click', () => {
        const selectedItems = Array.from(selectedBorrowedItems.values());
        if (!selectedWorker || !selectedItems.length) {
            alert(isEnglish ? 'Please select worker and equipment first.' : 'Silakan pilih pekerja dan alat terlebih dahulu.');
            return;
        }

        const borrowingId = Number(selectedItems[0].borrowing_transaction_id);
        const equipmentIds = selectedItems
            .map(item => Number(item.equipment_id))
            .filter(value => Number.isFinite(value));

        if (!borrowingId || !equipmentIds.length) {
            alert(isEnglish ? 'Selected data is invalid.' : 'Data pilihan tidak valid.');
            return;
        }

        const query = new URLSearchParams({
            borrowing_id: String(borrowingId),
            equipment_ids: equipmentIds.join(','),
        });

        window.location.href = `/returns/create/items?${query.toString()}`;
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
        }).format(date).replace(/:/g, '.');
        return `${datePart} - ${timePart}`;
    }

    window.selectBorrowedItem = selectBorrowedItem;
    window.removeSelectedEquipment = removeSelectedEquipment;
</script>
@endsection
