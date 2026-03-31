@extends('app')

@section('title', session('locale') === 'en' ? 'Borrowing - Scan QR' : 'Peminjaman - Scan QR')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-qrcode mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Borrowing via QR Scan' : 'Peminjaman dengan Scan QR' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Add equipment, scan worker QR, then save borrowing.' : 'Tambah alat, scan QR pekerja, lalu simpan peminjaman.' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6 h-full">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-search mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Search Equipment' : 'Cari Alat' }}
                </h2>
                <div class="flex gap-3">
                    <input id="equipment-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Code, name, type, status...' : 'Kode, nama, tipe, status...' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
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
                <div class="mt-4 flex flex-col gap-2">
                    <button id="save-borrowing" type="button" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed" disabled>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-check text-xs"></i>
                            </span>
                            {{ session('locale') === 'en' ? 'Save' : 'Simpan' }}
                        </span>
                    </button>
                    <button type="button" id="start-scan" class="w-full inline-flex items-center justify-center bg-gray-200/70 text-gray-700 py-3 rounded-lg hover:bg-gray-200">
                        <i class="fas fa-camera mr-2"></i><span id="scan-label">{{ session('locale') === 'en' ? 'Scan Worker QR' : 'Scan QR Pekerja' }}</span>
                    </button>
                </div>
                <div id="qr-reader" class="mt-4 w-full rounded-lg border border-dashed border-gray-300 p-4"></div>
            </div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const qrAlertText = {
        cameraFailed: isEnglish ? 'Camera failed to start.' : 'Kamera gagal dijalankan.',
        invalidFormat: isEnglish ? 'Invalid QR format.' : 'Format QR tidak valid.',
        invalidWorker: isEnglish ? 'QR does not belong to an active worker.' : 'QR bukan milik pekerja aktif.',
        readWorkerFailed: isEnglish ? 'Failed to read worker QR.' : 'Gagal membaca QR pekerja.',
    };
    const selectedEquipment = new Map();
    let borrowScanner = null;
    let workerData = null;
    let lastScanValue = '';
    let lastScanAt = 0;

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
                <td class="py-2 px-3">
                    <button type="button" data-equipment-id="${Number(eq.id)}" class="px-3 py-1.5 rounded-lg text-sm ${selectedEquipment.has(Number(eq.id)) ? 'bg-gray-300 text-gray-700 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700'}" ${selectedEquipment.has(Number(eq.id)) ? 'disabled' : ''} onclick='addEquipment(${eq.id}, ${JSON.stringify(eq.code)}, ${JSON.stringify(eq.name)}, ${JSON.stringify(eq.type?.name || "-")}, this)'>${selectedEquipment.has(Number(eq.id)) ? (isEnglish ? 'Selected' : 'Terpilih') : (isEnglish ? 'Select' : 'Pilih')}</button>
                </td>
            </tr>
        `).join('');
        document.getElementById('equipment-results').innerHTML = html;
    }

    function renderEquipmentPagination(data) {
        const container = document.getElementById('equipment-pagination');
        const perPage = 10;
        const currentPage = data.meta?.current_page || data.current_page || 1;
        const lastPage = data.meta?.last_page || data.last_page || Math.max(1, Math.ceil((data.total || 0) / perPage));
        const meta = { current_page: currentPage, last_page: lastPage };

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
                document.getElementById('equipment-results').innerHTML = `<tr><td colspan="5" class="py-4 px-3 text-center text-red-500">${isEnglish ? 'Failed to load equipment.' : 'Gagal memuat alat.'}</td></tr>`;
            });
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
            tableButton.className = 'px-3 py-1.5 rounded-lg text-sm bg-blue-600 text-white hover:bg-blue-700';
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

    let searchTimer;
    document.getElementById('equipment-search').addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadEquipment(1), 300);
    });
    document.addEventListener('DOMContentLoaded', () => loadEquipment(1));

    function getQrBoxSize() {
        const width = Math.min(window.innerWidth, 360);
        return Math.max(200, Math.floor(width * 0.7));
    }

    let scanning = false;
    document.getElementById('start-scan').addEventListener('click', async () => {
        if (scanning) {
            if (borrowScanner) {
                await borrowScanner.stop().catch(() => null);
            }
            scanning = false;
            document.getElementById('scan-label').textContent = isEnglish ? 'Scan Worker QR' : 'Scan QR Pekerja';
            return;
        }
        if (!borrowScanner) {
            borrowScanner = new Html5Qrcode('qr-reader');
        }
        scanning = true;
        document.getElementById('scan-label').textContent = isEnglish ? 'Stop Scanning' : 'Stop Scan';
        try {
            await borrowScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: getQrBoxSize() },
                onBorrowScanSuccess
            );
        } catch (error) {
            scanning = false;
            document.getElementById('scan-label').textContent = isEnglish ? 'Scan Worker QR' : 'Scan QR Pekerja';
            alert(qrAlertText.cameraFailed);
        }
    });

    function onBorrowScanSuccess(decodedText) {
        if (borrowScanner) borrowScanner.stop();
        scanning = false;
        document.getElementById('scan-label').textContent = isEnglish ? 'Scan Worker QR' : 'Scan QR Pekerja';
        const now = Date.now();
        const raw = String(decodedText || '').trim();
        if (!raw) {
            alert(qrAlertText.invalidFormat);
            return;
        }
        if (raw === lastScanValue && (now - lastScanAt) < 10000) {
            return;
        }
        lastScanValue = raw;
        lastScanAt = now;
        axios.post('/web-api/users/resolve-qr', { qr_text: raw })
            .then(res => {
                const user = res.data.data;
                if (!user.is_active || user.role.name !== 'Pekerja') {
                    alert(qrAlertText.invalidWorker);
                    return;
                }
                workerData = user;
                document.getElementById('worker-name').textContent = user.name;
                document.getElementById('worker-nik').textContent = user.nik;
                toggleSave();
            })
                .catch(() => alert(qrAlertText.readWorkerFailed));
    }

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
