@extends('app')

@section('title', session('locale') === 'en' ? 'Return Process - Radio Inventory' : 'Proses Pengembalian - Radio Inventory')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-undo mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Return Equipment via QR Scan' : 'Pengembalian Alat dengan Scan QR' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Scan worker QR to list borrowed equipment, then check each item.' : 'Scan QR Pekerja untuk menampilkan alat yang dipinjam, lalu periksa satu per satu.' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-qrcode mr-2 text-green-600"></i>{{ session('locale') === 'en' ? 'Scan Worker QR' : 'Scan QR Pekerja' }}
                </h2>
                <div class="flex flex-wrap gap-3 mb-4">
                    <button type="button" id="start-scan" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-camera mr-2"></i>{{ session('locale') === 'en' ? 'Start Scan' : 'Mulai Scan' }}
                    </button>
                    <button type="button" id="stop-scan" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        <i class="fas fa-stop mr-2"></i>{{ session('locale') === 'en' ? 'Stop' : 'Stop' }}
                    </button>
                </div>
                <div id="qr-reader" class="w-full rounded-lg border border-dashed border-gray-300 p-4"></div>
                <p class="text-xs text-gray-500 mt-2">{{ session('locale') === 'en' ? 'QR contains worker NIK.' : 'QR berisi NIK pekerja.' }}</p>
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
                            <tr>
                                <td colspan="6" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Scan worker QR first.' : 'Scan QR pekerja terlebih dahulu.' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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
                <div id="worker-empty" class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Please scan worker QR first.' : 'Silakan scan QR pekerja terlebih dahulu.' }}</div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const qrReaderId = 'qr-reader';
    let qrScanner;
    let activeBorrowedItems = [];
    let lastScanValue = '';
    let lastScanAt = 0;
    const borrowedItemsBody = document.getElementById('borrowed-items-body');

    function getQrBoxSize() {
        const width = Math.min(window.innerWidth, 360);
        return Math.max(200, Math.floor(width * 0.7));
    }

    document.getElementById('start-scan').addEventListener('click', () => {
        if (!qrScanner) {
            qrScanner = new Html5Qrcode(qrReaderId);
        }
        qrScanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: getQrBoxSize() },
            onScanSuccess
        );
    });

    document.getElementById('stop-scan').addEventListener('click', () => {
        if (qrScanner) {
            qrScanner.stop();
        }
    });

    function onScanSuccess(decodedText) {
        if (qrScanner) {
            qrScanner.stop();
        }
        const raw = String(decodedText || '').trim();
        const now = Date.now();
        if (!raw) {
            alert(isEnglish ? 'Invalid QR format.' : 'Format QR tidak valid.');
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
                    alert(isEnglish ? 'QR does not belong to an active worker.' : 'QR bukan milik pekerja aktif.');
                    return;
                }
                document.getElementById('worker-name').textContent = user.name;
                document.getElementById('worker-nik').textContent = user.nik;
                document.getElementById('worker-email').textContent = user.email;
                document.getElementById('worker-phone').textContent = user.phone || '-';
                document.getElementById('worker-info').classList.remove('hidden');
                document.getElementById('worker-empty').classList.add('hidden');

                return axios.get('/web-api/borrowings/active-by-user', { params: { user_id: user.id } });
            })
            .then(res => {
                activeBorrowedItems = res.data.data || [];
                renderBorrowedItems(activeBorrowedItems);
            })
            .catch(() => {
                alert(isEnglish ? 'Failed to load worker data or borrowed equipment.' : 'Gagal memuat data pekerja atau alat yang dipinjam.');
            });
    }

    function renderBorrowedItems(items) {
        if (!items.length) {
            borrowedItemsBody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-4 px-3 text-center text-gray-500">${isEnglish ? 'No borrowed equipment found for this worker.' : 'Tidak ada alat dipinjam untuk pekerja ini.'}</td>
                </tr>
            `;
            return;
        }

        borrowedItemsBody.innerHTML = items.map(item => {
            const whenText = formatBorrowDate(item.borrow_date, item.borrow_time);
            const transferBadge = item.is_transfer_result
                ? `<span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-purple-100 text-purple-700">${isEnglish ? `Transfer result from ${item.transfer_from_name || '-'}` : `Hasil perpindahan dari ${item.transfer_from_name || '-'}`}</span>`
                : '';
            return `
                <tr class="border-b border-gray-200/60 hover:bg-green-50">
                    <td class="py-2 px-3 text-gray-900 font-medium">${item.equipment_code || '-'}</td>
                    <td class="py-2 px-3 text-gray-700">${item.equipment_name || '-'}${transferBadge}</td>
                    <td class="py-2 px-3 text-gray-600">${item.equipment_type || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${item.location || '-'}</td>
                    <td class="py-2 px-3 text-gray-600">${whenText}</td>
                    <td class="py-2 px-3 text-right">
                        <button type="button" class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700" onclick="selectBorrowedItem(${Number(item.equipment_id)}, ${Number(item.borrowing_transaction_id)})">${isEnglish ? 'Select' : 'Pilih'}</button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function selectBorrowedItem(equipmentId, borrowingId) {
        if (!equipmentId || !borrowingId) {
            alert(isEnglish ? 'Failed to read selected equipment.' : 'Gagal membaca data alat yang dipilih.');
            return;
        }
        window.location.href = `/returns/create/items?borrowing_id=${encodeURIComponent(borrowingId)}&equipment_id=${encodeURIComponent(equipmentId)}`;
    }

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

    window.selectBorrowedItem = selectBorrowedItem;
</script>
@endsection
