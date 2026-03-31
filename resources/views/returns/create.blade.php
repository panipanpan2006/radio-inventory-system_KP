@extends('app')

@section('title', session('locale') === 'en' ? 'Return Process - Radio Inventory' : 'Proses Pengembalian - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-undo mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Return via QR Scan' : 'Pengembalian dengan Scan QR' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Search borrowed equipment, scan worker QR, then save return.' : 'Cari alat yang dipinjam, scan QR pekerja, lalu simpan pengembalian.' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6 h-full">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-search mr-2 text-purple-600"></i>{{ session('locale') === 'en' ? 'Search Borrowed Equipment' : 'Cari Alat yang Dipinjam' }}
                </h2>
                <div class="flex gap-3">
                    <input id="borrowed-search" type="text" placeholder="{{ session('locale') === 'en' ? 'Code, name, type, location, borrowed time...' : 'Kode, nama, tipe, lokasi, waktu peminjaman...' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                    <button id="borrowed-search-btn" type="button" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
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
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Location' : 'Lokasi' }}</th>
                                <th class="text-left py-2 px-3">{{ session('locale') === 'en' ? 'Borrowed At' : 'Waktu Peminjaman' }}</th>
                                <th class="text-right py-2 px-3">{{ session('locale') === 'en' ? 'Action' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody id="borrowed-items-body">
                            <tr>
                                <td colspan="6" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Use search to display borrowed equipment.' : 'Gunakan pencarian untuk menampilkan alat pinjaman.' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6 flex flex-col h-full max-h-160 overflow-hidden">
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
                <div class="mt-3 flex flex-col gap-2">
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
    const qrReaderId = 'qr-reader';
    let qrScanner = null;
    let activeBorrowedItems = [];
    let selectedWorker = null;
    const selectedBorrowedItems = new Map();
    let lastScanValue = '';
    let lastScanAt = 0;
    let scanning = false;
    const borrowedItemsBody = document.getElementById('borrowed-items-body');
    const selectedEquipmentContainer = document.getElementById('selected-equipment');
    const saveReturnButton = document.getElementById('save-return');
    const borrowedSearchInput = document.getElementById('borrowed-search');
    const borrowedSearchBtn = document.getElementById('borrowed-search-btn');
    const scanLabel = document.getElementById('scan-label');
    let borrowedSearchDebounce = null;

    function setScanButtonLabel(isScanningNow) {
        scanLabel.textContent = isScanningNow
            ? (isEnglish ? 'Stop Scanning' : 'Stop Scan')
            : (isEnglish ? 'Scan Worker QR' : 'Scan QR Pekerja');
    }

    document.getElementById('start-scan').addEventListener('click', async () => {
        if (scanning) {
            if (qrScanner) {
                await qrScanner.stop().catch(() => null);
            }
            scanning = false;
            setScanButtonLabel(false);
            return;
        }

        if (!qrScanner) {
            qrScanner = new Html5Qrcode(qrReaderId);
        }
        try {
            scanning = true;
            setScanButtonLabel(true);
            await qrScanner.start(
                { facingMode: 'environment' },
                { fps: 10 },
                onScanSuccess
            );
        } catch (error) {
            scanning = false;
            setScanButtonLabel(false);
            alert(qrAlertText.cameraFailed);
        }
    });

    async function onScanSuccess(decodedText) {
        if (qrScanner) {
            await qrScanner.stop().catch(() => null);
        }
        scanning = false;
        setScanButtonLabel(false);

        const raw = String(decodedText || '').trim();
        const now = Date.now();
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

                selectedWorker = {
                    id: user.id,
                    name: user.name,
                    nik: user.nik || '-',
                };

                document.getElementById('worker-name').textContent = selectedWorker.name || '-';
                document.getElementById('worker-nik').textContent = selectedWorker.nik || '-';

                selectedBorrowedItems.clear();
                renderSelectedBorrowedItems();

                return axios.get('/web-api/borrowings/active-by-user', { params: { user_id: user.id } })
                    .then(res => {
                        activeBorrowedItems = res.data.data || [];
                        applyBorrowedSearch();
                    })
                    .catch(() => {
                        activeBorrowedItems = [];
                        selectedBorrowedItems.clear();
                        renderSelectedBorrowedItems();
                        borrowedItemsBody.innerHTML = `<tr><td colspan="6" class="py-4 px-3 text-center text-red-500">${isEnglish ? 'Failed to load borrowed equipment.' : 'Gagal memuat alat yang dipinjam.'}</td></tr>`;
                    });
            })
            .catch(() => {
                selectedWorker = null;
                document.getElementById('worker-name').textContent = '-';
                document.getElementById('worker-nik').textContent = '-';
                activeBorrowedItems = [];
                selectedBorrowedItems.clear();
                renderSelectedBorrowedItems();
                borrowedItemsBody.innerHTML = `<tr><td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'Use search to display borrowed equipment.' : 'Gunakan pencarian untuk menampilkan alat pinjaman.'}</td></tr>`;
                alert(qrAlertText.readWorkerFailed);
            });
    }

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
            borrowedItemsBody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No borrowed equipment found.' : 'Tidak ada alat pinjaman ditemukan.'}</td>
                </tr>
            `;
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

    function normalizeSearchText(value) {
        return String(value || '').trim().toLowerCase();
    }

    function buildBorrowedSearchText(item) {
        const formattedBorrow = formatBorrowDate(item.borrow_date, item.borrow_time);
        return [
            item.equipment_code,
            item.equipment_name,
            item.equipment_type,
            item.location,
            item.borrow_date,
            item.borrow_time,
            formattedBorrow,
        ].map(normalizeSearchText).join(' ');
    }

    function applyBorrowedSearch() {
        const keyword = normalizeSearchText(borrowedSearchInput.value);
        if (!keyword) {
            renderBorrowedItems(activeBorrowedItems);
            return;
        }

        const filteredItems = activeBorrowedItems.filter(item => buildBorrowedSearchText(item).includes(keyword));
        renderBorrowedItems(filteredItems);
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
            alert(isEnglish ? 'Please scan worker and select equipment first.' : 'Silakan scan pekerja dan pilih alat terlebih dahulu.');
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
        const datePart = new Intl.DateTimeFormat(isEnglish ? 'en-US' : 'id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(date);
        const timePart = new Intl.DateTimeFormat(isEnglish ? 'en-US' : 'id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(date).replace(/:/g, '.');
        return `${datePart} - ${timePart}`;
    }

    borrowedSearchBtn.addEventListener('click', () => applyBorrowedSearch());
    borrowedSearchInput.addEventListener('keyup', (event) => {
        if (event.key === 'Enter') {
            applyBorrowedSearch();
        }
    });
    borrowedSearchInput.addEventListener('input', () => {
        if (borrowedSearchDebounce) {
            clearTimeout(borrowedSearchDebounce);
        }
        borrowedSearchDebounce = setTimeout(() => applyBorrowedSearch(), 250);
    });

    window.selectBorrowedItem = selectBorrowedItem;
    window.removeSelectedEquipment = removeSelectedEquipment;
</script>
@endsection
