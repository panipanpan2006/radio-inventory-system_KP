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
    let activeBorrowings = [];
    let lastScanValue = '';
    let lastScanAt = 0;

    const borrowingSelect = document.getElementById('borrowing-select');
    const nextStepButton = document.getElementById('next-step');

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

    function parseWorkerQr(value) {
        const trimmed = value.trim();
        if (/^\d{6,20}$/.test(trimmed)) return trimmed;
        const match = trimmed.match(/^USER-\d+-(\d+)-/i);
        return match ? match[1] : null;
    }

    function onScanSuccess(decodedText) {
        if (qrScanner) {
            qrScanner.stop();
        }
        const nik = parseWorkerQr(decodedText);
        const now = Date.now();
        if (!nik) {
            alert(isEnglish ? 'Invalid QR format.' : 'Format QR tidak valid.');
            return;
        }
        if (nik === lastScanValue && (now - lastScanAt) < 10000) {
            return;
        }
        lastScanValue = nik;
        lastScanAt = now;
        axios.get(`/web-api/users/nik/${encodeURIComponent(nik)}`)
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
            })
            .catch(() => {
                alert(isEnglish ? 'Failed to load worker data or active transactions.' : 'Gagal memuat data pekerja atau transaksi aktif.');
            });
    }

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

    borrowingSelect.classList.toggle('bg-gray-100', borrowingSelect.disabled);
    borrowingSelect.classList.toggle('bg-white', !borrowingSelect.disabled);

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
        }).format(date);
        return `${datePart} - ${timePart}`;
    }
</script>
@endsection
