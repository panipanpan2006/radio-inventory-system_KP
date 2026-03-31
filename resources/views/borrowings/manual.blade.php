@extends('app')

@section('title', session('locale') === 'en' ? 'Borrowing - Manual' : 'Peminjaman - Manual')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-clipboard-list mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Manual Borrowing' : 'Peminjaman Manual' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Select a worker or add manually, then choose equipment.' : 'Pilih pekerja atau tambah manual, lalu pilih alat.' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Workers' : 'Pekerja' }}
                </h2>
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Search Worker' : 'Cari Pekerja' }}</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input id="worker-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Search name or NIK...' : 'Cari nama atau NIK...' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                    <button id="worker-search-btn" type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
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
                    <i class="fas fa-search mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Search Equipment' : 'Cari Alat' }}
                </h2>
                <div class="flex gap-3">
                    <input id="equipment-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Code, name, type, serial...' : 'Kode, nama, tipe, serial...' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                    <button id="search-btn" type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-200 text-gray-600">
                            <tr>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Code' : 'Kode Alat' }}</th>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Name' : 'Nama Alat' }}</th>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Type' : 'Tipe Alat' }}</th>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Status' : 'Status Alat' }}</th>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Action' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody id="equipment-results">
                            <tr><td colspan="5" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Use search to display equipment.' : 'Gunakan pencarian untuk menampilkan alat.' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="equipment-pagination" class="mt-4 flex justify-center gap-2"></div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6 flex flex-col h-full max-h-160 overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-list mr-2 text-green-600"></i>{{ session('locale') === 'en' ? 'Current Borrowing' : 'Peminjaman Saat Ini' }}
                    </h2>
                    <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</span>
                </div>
                <div class="text-xs text-gray-500 mb-3" id="worker-info">
                    <span>{{ session('locale') === 'en' ? 'Name:' : 'Nama:' }} <span id="worker-name" class="font-semibold text-gray-700">-</span></span>
                    <span class="ml-4">NIK: <span id="worker-nik" class="font-semibold text-gray-700">-</span></span>
                </div>
                <div id="selected-equipment" class="text-sm text-gray-600 flex-1 overflow-y-auto pr-1">{{ session('locale') === 'en' ? 'No equipment selected.' : 'Belum ada alat dipilih.' }}</div>
                <div class="mt-4">
                    <button id="save-borrowing" type="button" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed" disabled>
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
    const selectedEquipment = new Map();
    let workerData = null;

    function renderEquipmentResults(items) {
        if (!items.length) {
            document.getElementById('equipment-results').innerHTML = `<tr><td colspan="5" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No equipment found.' : 'Tidak ada alat ditemukan.'}</td></tr>`;
            return;
        }
        const html = items.map(eq => `
            <tr class="border-b border-gray-200/50 hover:bg-blue-50">
                <td class="py-2 px-3 font-medium text-gray-900">${eq.code}</td>
                <td class="py-2 px-3 text-gray-700">${eq.name}</td>
                <td class="py-2 px-3 text-gray-600">${eq.type?.name || '-'}</td>
                <td class="py-2 px-3 text-gray-600">${eq.status?.status_name || '-'}</td>
                <td class="py-2 px-3 text-right">
                    <button
                        type="button"
                        data-equipment-id="${Number(eq.id)}"
                        class="px-3 py-1.5 rounded-lg text-sm ${selectedEquipment.has(Number(eq.id)) ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'}"
                        ${selectedEquipment.has(Number(eq.id)) ? 'disabled' : ''}
                        onclick='addEquipment(${eq.id}, ${JSON.stringify(eq.code)}, ${JSON.stringify(eq.name)}, ${JSON.stringify(eq.type?.name || "-")}, this)'
                    >${selectedEquipment.has(Number(eq.id)) ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih')}</button>
                </td>
            </tr>
        `).join('');
        document.getElementById('equipment-results').innerHTML = html;
    }

    function addEquipment(id, code, name, type, buttonEl = null) {
        if (selectedEquipment.has(id)) return;
        selectedEquipment.set(id, { id, code, name, type });

        if (buttonEl) {
            buttonEl.disabled = true;
            buttonEl.className = 'px-3 py-1.5 rounded-lg text-sm bg-gray-300 text-gray-700 cursor-not-allowed';
            buttonEl.textContent = isEnglish ? 'Selected' : 'Terpilih';
        }

        renderSelectedEquipment();
    }

    function removeEquipment(id) {
        selectedEquipment.delete(id);

        const tableButton = document.querySelector(`#equipment-results button[data-equipment-id="${Number(id)}"]`);
        if (tableButton) {
            tableButton.disabled = false;
            tableButton.className = 'px-3 py-1.5 rounded-lg text-sm bg-green-600 text-white hover:bg-green-700';
            tableButton.textContent = isEnglish ? 'Select' : 'Pilih';
        }

        renderSelectedEquipment();
    }

    function renderSelectedEquipment() {
        const container = document.getElementById('selected-equipment');
        if (selectedEquipment.size === 0) {
            container.textContent = isEnglish ? 'No equipment selected.' : 'Belum ada alat dipilih.';
        } else {
            container.innerHTML = Array.from(selectedEquipment.values()).map(eq => `
                <div class="flex items-center justify-between border-b border-gray-200/50 py-2">
                    <div>
                        <div class="font-medium text-gray-900">${eq.code}</div>
                        <div class="text-xs text-gray-500">${eq.name} • ${eq.type}</div>
                    </div>
                    <button type="button" class="inline-flex items-center justify-center px-3 py-1 border border-red-300 rounded-md text-red-600 text-sm font-medium hover:bg-red-50 hover:border-red-500 transition" onclick="removeEquipment(${eq.id})">${isEnglish ? 'Remove' : 'Hapus'}</button>
                </div>
            `).join('');
        }
        toggleSave();
    }

    function toggleSave() {
        const btn = document.getElementById('save-borrowing');
        btn.disabled = !(workerData && selectedEquipment.size > 0);
    }

    function renderWorkerResults(items) {
        if (!items.length) {
            document.getElementById('worker-results').innerHTML = `<tr><td colspan="3" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No workers found.' : 'Tidak ada pekerja ditemukan.'}</td></tr>`;
            return;
        }
        const html = items.map(worker => `
            <tr class="border-b border-gray-200/50 hover:bg-blue-50">
                <td class="py-2 px-3 text-gray-700">${worker.name}</td>
                <td class="py-2 px-3 text-gray-600">${worker.nik || '-'}</td>
                <td class="py-2 px-3 text-right">
                    <button type="button" data-worker-id="${Number(worker.id)}" class="px-3 py-1.5 rounded-lg text-sm ${workerData && Number(workerData.id) === Number(worker.id) ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700'}" ${workerData && Number(workerData.id) === Number(worker.id) ? 'disabled' : ''} onclick='selectWorker(${worker.id}, ${JSON.stringify(worker.name)}, ${JSON.stringify(worker.nik || "-")})'>${workerData && Number(workerData.id) === Number(worker.id) ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih')}</button>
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
            button.className = `px-3 py-1.5 rounded-lg text-sm ${isSelected ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700'}`;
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
            html += `<button onclick="loadWorkers(1)" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">«</button>`;
            html += `<button onclick="loadWorkers(${meta.current_page - 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">‹</button>`;
        }

        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadWorkers(${i})" class="px-3 py-1 rounded-lg ${i === meta.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-blue-50'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadWorkers(${meta.current_page + 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">›</button>`;
            html += `<button onclick="loadWorkers(${meta.last_page})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">»</button>`;
        }

        container.innerHTML = html;
    }

    function loadWorkers(page = 1) {
        const search = document.getElementById('worker-search').value;
        const perPage = 8;

        if (Array.isArray(allWorkers) && allWorkers.length) {
            const keyword = (search || '').trim().toLowerCase();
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

        const params = { search, role_name: 'Pekerja', is_active: 1, per_page: 8, page };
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

    function selectWorker(id, name, nik) {
        workerData = { id, name, nik };
        document.getElementById('worker-name').textContent = name || '-';
        document.getElementById('worker-nik').textContent = nik || '-';
        updateWorkerSelectionButtons(id);
        toggleSave();
    }

    function renderEquipmentPagination(data) {
        const container = document.getElementById('equipment-pagination');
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
            html += `<button onclick="loadEquipment(1)" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">«</button>`;
            html += `<button onclick="loadEquipment(${meta.current_page - 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">‹</button>`;
        }

        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) {
            html += `<button onclick="loadEquipment(${i})" class="px-3 py-1 rounded-lg ${i === meta.current_page ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-blue-50'}">${i}</button>`;
        }

        if (meta.current_page < meta.last_page) {
            html += `<button onclick="loadEquipment(${meta.current_page + 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">›</button>`;
            html += `<button onclick="loadEquipment(${meta.last_page})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-blue-50">»</button>`;
        }

        container.innerHTML = html;
    }

    function loadEquipment(page = 1) {
        const search = document.getElementById('equipment-search').value;
        axios.get('/web-api/equipment', { params: { search, per_page: 10, status_id: 1, page } })
            .then(res => {
                const paginator = res.data.data || {};
                const items = paginator.data || [];
                renderEquipmentResults(items);
                renderEquipmentPagination(paginator);
            })
            .catch(() => {
                document.getElementById('equipment-results').innerHTML = '<tr><td colspan="5" class="py-4 px-3 text-center text-red-500">Gagal memuat alat.</td></tr>';
            });
    }

    document.getElementById('search-btn').addEventListener('click', () => loadEquipment(1));
    document.getElementById('worker-search-btn').addEventListener('click', () => loadWorkers(1));

    let workerSearchTimer;
    document.getElementById('worker-search').addEventListener('input', () => {
        clearTimeout(workerSearchTimer);
        workerSearchTimer = setTimeout(() => loadWorkers(1), 300);
    });

    document.addEventListener('DOMContentLoaded', () => {
        loadEquipment(1);
        loadWorkers(1);
    });

    document.getElementById('cancel-worker').addEventListener('click', () => {
        workerData = null;
        document.getElementById('worker-name').textContent = '-';
        document.getElementById('worker-nik').textContent = '-';
        updateWorkerSelectionButtons(null);
        toggleSave();
    });

    document.getElementById('save-borrowing').addEventListener('click', () => {
        const payload = {
            worker: workerData,
            equipment: Array.from(selectedEquipment.values()),
            code: `BRW-${new Date().getFullYear()}-${String(Date.now()).slice(-5)}`,
            time: new Date().toLocaleString()
        };
        sessionStorage.setItem('borrow_review', JSON.stringify(payload));
        window.location.href = '{{ route('borrowings.review') }}';
    });
</script>
@endsection
