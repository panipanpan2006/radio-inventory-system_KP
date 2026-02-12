@extends('app')

@section('title', session('locale') === 'en' ? 'Quick Borrowing - Radio Inventory' : 'Peminjaman Cepat - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-qrcode mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Quick Borrowing' : 'Peminjaman Cepat' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Select equipment → Scan worker QR → Done!' : 'Pilih alat → Scan QR pekerja → Selesai!' }}</p>
    </div>

    <!-- Step Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center flex-1">
                <div class="step-circle active" id="step1-circle">1</div>
                <div class="flex-1 h-1 step-line" id="step1-line"></div>
            </div>
            <div class="flex items-center flex-1">
                <div class="step-circle" id="step2-circle">2</div>
                <div class="flex-1 h-1 step-line" id="step2-line"></div>
            </div>
            <div class="step-circle" id="step3-circle">3</div>
        </div>
        <div class="flex justify-between text-sm text-gray-600">
            <span>{{ session('locale') === 'en' ? 'Select Equipment' : 'Pilih Alat' }}</span>
            <span>{{ session('locale') === 'en' ? 'Scan Worker QR' : 'Scan QR Pekerja' }}</span>
            <span>{{ session('locale') === 'en' ? 'Confirmation' : 'Konfirmasi' }}</span>
        </div>
    </div>

    <!-- Step 1: Equipment Selection -->
    <div id="step1" class="step-content">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Equipment Search -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-microphone mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Available Equipment' : 'Alat Tersedia' }}
                </h2>
                <div class="mb-4">
                    <input
                        type="text"
                        id="equipment-search"
                        placeholder="{{ session('locale') === 'en' ? 'Search equipment...' : 'Cari alat...' }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                </div>
                <div id="equipment-list" class="space-y-2 max-h-96 overflow-y-auto">
                    <!-- Equipment cards will be loaded here -->
                </div>
            </div>

            <!-- Selected Equipment Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-shopping-cart mr-2 text-green-600"></i>{{ session('locale') === 'en' ? 'Selected Items' : 'Alat Dipilih' }}
                </h2>
                <div id="selected-items" class="space-y-2 mb-4">
                    <p class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'No equipment selected' : 'Belum ada alat dipilih' }}</p>
                </div>
                <button
                    type="button"
                    id="next-to-scan"
                    disabled
                    class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition font-medium"
                >
                    <i class="fas fa-arrow-right mr-2"></i>{{ session('locale') === 'en' ? 'Next: Scan QR' : 'Lanjut: Scan QR' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Step 2: QR Scan -->
    <div id="step2" class="step-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- QR Scanner -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-qrcode mr-2 text-purple-600"></i>{{ session('locale') === 'en' ? 'Scan Worker QR Code' : 'Scan QR Code Pekerja' }}
                </h2>
                <div class="mb-4">
                    <div id="qr-reader" class="w-full rounded-lg border-2 border-dashed border-gray-300 overflow-hidden"></div>
                </div>
                <div class="flex gap-2">
                    <button
                        type="button"
                        id="start-scan"
                        class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition"
                    >
                        <i class="fas fa-camera mr-2"></i>{{ session('locale') === 'en' ? 'Start Scanner' : 'Mulai Scanner' }}
                    </button>
                    <button
                        type="button"
                        id="stop-scan"
                        disabled
                        class="flex-1 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition"
                    >
                        <i class="fas fa-stop mr-2"></i>{{ session('locale') === 'en' ? 'Stop' : 'Berhenti' }}
                    </button>
                </div>
                <button
                    type="button"
                    id="back-to-equipment"
                    class="w-full mt-4 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                >
                    <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back to Equipment' : 'Kembali ke Alat' }}
                </button>
            </div>

            <!-- Worker Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Worker Information' : 'Informasi Pekerja' }}
                </h2>
                <div id="worker-info" class="space-y-3">
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <i class="fas fa-qrcode text-gray-400 text-4xl mb-2"></i>
                        <p class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Waiting for QR scan...' : 'Menunggu scan QR...' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 3: Confirmation -->
    <div id="step3" class="step-content hidden">
        <div class="bg-white rounded-lg shadow p-8 max-w-3xl mx-auto">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ session('locale') === 'en' ? 'Confirm Borrowing' : 'Konfirmasi Peminjaman' }}</h2>
                <p class="text-gray-600">{{ session('locale') === 'en' ? 'Please review and confirm the transaction' : 'Mohon periksa dan konfirmasi transaksi' }}</p>
            </div>

            <form id="borrowing-form" method="POST" action="{{ route('borrowings.store-quick') }}">
                @csrf
                <input type="hidden" name="borrower_id" id="form-borrower-id">
                <input type="hidden" name="equipment_ids" id="form-equipment-ids">
                <input type="hidden" name="expected_return_date" id="form-return-date">
                <input type="hidden" name="shift" id="form-shift">

                <div class="space-y-6">
                    <!-- Worker Details -->
                    <div class="border-l-4 border-blue-600 pl-4">
                        <label class="text-sm font-medium text-gray-500">{{ session('locale') === 'en' ? 'Worker' : 'Peminjam' }}</label>
                        <p id="confirm-worker-name" class="text-lg font-semibold text-gray-900">-</p>
                        <p id="confirm-worker-nik" class="text-sm text-gray-600">{{ session('locale') === 'en' ? 'NIK' : 'NIK' }}: -</p>
                    </div>

                    <!-- Officer Details -->
                    <div class="border-l-4 border-green-600 pl-4">
                        <label class="text-sm font-medium text-gray-500">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</label>
                        <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-gray-600">{{ session('locale') === 'en' ? 'NIK' : 'NIK' }}: {{ auth()->user()->nik }}</p>
                    </div>

                    <!-- Equipment List -->
                    <div class="border-l-4 border-purple-600 pl-4">
                        <label class="text-sm font-medium text-gray-500">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</label>
                        <div id="confirm-equipment-list" class="mt-2 space-y-1">
                            <!-- Equipment list will be populated here -->
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="return-date" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ session('locale') === 'en' ? 'Expected Return Date' : 'Tanggal Kembali' }} *
                            </label>
                            <input
                                type="date"
                                id="return-date"
                                required
                                min="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            >
                        </div>
                        <div>
                            <label for="shift" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ session('locale') === 'en' ? 'Shift' : 'Shift' }} *
                            </label>
                            <select
                                id="shift"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">-- {{ session('locale') === 'en' ? 'Select Shift' : 'Pilih Shift' }} --</option>
                                <option value="Pagi">{{ session('locale') === 'en' ? 'Morning (07:00 - 15:00)' : 'Pagi (07:00 - 15:00)' }}</option>
                                <option value="Siang">{{ session('locale') === 'en' ? 'Afternoon (15:00 - 23:00)' : 'Siang (15:00 - 23:00)' }}</option>
                                <option value="Malam">{{ session('locale') === 'en' ? 'Night (23:00 - 07:00)' : 'Malam (23:00 - 07:00)' }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ session('locale') === 'en' ? 'Notes' : 'Catatan' }}
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="{{ session('locale') === 'en' ? 'Additional notes (optional)' : 'Catatan tambahan (opsional)' }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        ></textarea>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button
                        type="button"
                        id="back-to-scan"
                        class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>{{ session('locale') === 'en' ? 'Back' : 'Kembali' }}
                    </button>
                    <button
                        type="submit"
                        class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium"
                    >
                        <i class="fas fa-check mr-2"></i>{{ session('locale') === 'en' ? 'Confirm & Print' : 'Konfirmasi & Cetak' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e5e7eb;
    color: #6b7280;
    display: flex;
    align-items: center;
    justify-center;
    font-weight: 600;
    transition: all 0.3s;
}
.step-circle.active {
    background: #2563eb;
    color: white;
}
.step-circle.completed {
    background: #10b981;
    color: white;
}
.step-line {
    background: #e5e7eb;
    transition: all 0.3s;
}
.step-line.active {
    background: #2563eb;
}
</style>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let selectedEquipment = [];
let scannedWorker = null;
let html5QrCode = null;

// Load available equipment
function loadEquipment() {
    axios.get('/web-api/equipment', { params: { status_id: 1, per_page: 'all' } })
        .then(response => {
            const equipment = response.data.data.data || response.data.data;
            renderEquipmentList(equipment);
        })
        .catch(error => console.error('Failed to load equipment:', error));
}

function renderEquipmentList(equipment) {
    const html = equipment.map(eq => `
        <div class="equipment-item p-4 border border-gray-200 rounded-lg hover:border-blue-500 transition cursor-pointer ${selectedEquipment.find(e => e.id === eq.id) ? 'bg-blue-50 border-blue-500' : ''}"
             onclick="toggleEquipment(${eq.id}, '${eq.code}', '${eq.name}', '${eq.type.name}')">
            <div class="flex justify-between items-center">
                <div>
                    <div class="font-semibold text-gray-900">${eq.code}</div>
                    <div class="text-sm text-gray-600">${eq.name}</div>
                    <div class="text-xs text-gray-500">${eq.type.name}</div>
                </div>
                <div>
                    <i class="fas fa-check-circle text-2xl ${selectedEquipment.find(e => e.id === eq.id) ? 'text-blue-600' : 'text-gray-300'}"></i>
                </div>
            </div>
        </div>
    `).join('');
    document.getElementById('equipment-list').innerHTML = html;
}

function toggleEquipment(id, code, name, type) {
    const index = selectedEquipment.findIndex(e => e.id === id);
    if (index > -1) {
        selectedEquipment.splice(index, 1);
    } else {
        selectedEquipment.push({ id, code, name, type });
    }
    updateSelectedItems();
    loadEquipment();
}

function updateSelectedItems() {
    const container = document.getElementById('selected-items');
    if (selectedEquipment.length === 0) {
        container.innerHTML = '<p class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'No equipment selected' : 'Belum ada alat dipilih' }}</p>';
        document.getElementById('next-to-scan').disabled = true;
    } else {
        const html = selectedEquipment.map(eq => `
            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                <div class="text-sm">
                    <div class="font-medium">${eq.code}</div>
                    <div class="text-xs text-gray-600">${eq.name}</div>
                </div>
                <button type="button" onclick="toggleEquipment(${eq.id}, '${eq.code}', '${eq.name}', '${eq.type}')" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
        container.innerHTML = html + `<div class="mt-2 pt-2 border-t text-sm font-semibold text-gray-900">{{ session('locale') === 'en' ? 'Total' : 'Total' }}: ${selectedEquipment.length} {{ session('locale') === 'en' ? 'items' : 'alat' }}</div>`;
        document.getElementById('next-to-scan').disabled = false;
    }
}

// Step navigation
document.getElementById('next-to-scan').addEventListener('click', () => {
    goToStep(2);
});

document.getElementById('back-to-equipment').addEventListener('click', () => {
    goToStep(1);
});

document.getElementById('back-to-scan').addEventListener('click', () => {
    goToStep(2);
});

function goToStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));

    // Show target step
    document.getElementById(`step${step}`).classList.remove('hidden');

    // Update step indicators
    for (let i = 1; i <= 3; i++) {
        const circle = document.getElementById(`step${i}-circle`);
        const line = document.getElementById(`step${i}-line`);

        if (i < step) {
            circle.classList.add('completed');
            circle.classList.remove('active');
            if (line) line.classList.add('active');
        } else if (i === step) {
            circle.classList.add('active');
            circle.classList.remove('completed');
        } else {
            circle.classList.remove('active', 'completed');
            if (line) line.classList.remove('active');
        }
    }
}

// QR Scanner
document.getElementById('start-scan').addEventListener('click', startScanning);
document.getElementById('stop-scan').addEventListener('click', stopScanning);

function startScanning() {
    html5QrCode = new Html5Qrcode("qr-reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        onScanSuccess,
        onScanError
    ).then(() => {
        document.getElementById('start-scan').disabled = true;
        document.getElementById('stop-scan').disabled = false;
    });
}

function stopScanning() {
    if (html5QrCode) {
        html5QrCode.stop().then(() => {
            document.getElementById('start-scan').disabled = false;
            document.getElementById('stop-scan').disabled = true;
        });
    }
}

function onScanSuccess(decodedText) {
    // Expected format: USER-{ID}-{NIK}-{NAME}
    if (decodedText.startsWith('USER-')) {
        const parts = decodedText.split('-');
        const userId = parts[1];

        // Fetch user details
        axios.get(`/web-api/users/${userId}`)
            .then(response => {
                scannedWorker = response.data.data;
                displayWorkerInfo(scannedWorker);
                stopScanning();

                // Auto proceed to confirmation
                setTimeout(() => goToStep(3), 1000);
            })
            .catch(error => {
                alert('{{ session('locale') === 'en' ? 'User not found' : 'Pengguna tidak ditemukan' }}');
            });
    }
}

function onScanError(error) {
    // Silent error handling
}

function displayWorkerInfo(worker) {
    const html = `
        <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <span class="text-green-600 font-bold text-lg">${worker.name.charAt(0)}</span>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">${worker.name}</div>
                    <div class="text-sm text-gray-600">${worker.role.name}</div>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ session('locale') === 'en' ? 'NIK' : 'NIK' }}:</span>
                    <span class="font-medium">${worker.nik}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ session('locale') === 'en' ? 'Email' : 'Email' }}:</span>
                    <span class="font-medium">${worker.email}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ session('locale') === 'en' ? 'Phone' : 'Telepon' }}:</span>
                    <span class="font-medium">${worker.phone || '-'}</span>
                </div>
            </div>
        </div>
    `;
    document.getElementById('worker-info').innerHTML = html;

    // Update confirmation
    document.getElementById('confirm-worker-name').textContent = worker.name;
    document.getElementById('confirm-worker-nik').textContent = `{{ session('locale') === 'en' ? 'NIK' : 'NIK' }}: ${worker.nik}`;
    document.getElementById('form-borrower-id').value = worker.id;
}

// Update confirmation page
function updateConfirmation() {
    // Equipment list
    const equipHtml = selectedEquipment.map(eq => `
        <div class="text-sm text-gray-900">• ${eq.code} - ${eq.name}</div>
    `).join('');
    document.getElementById('confirm-equipment-list').innerHTML = equipHtml;

    // Equipment IDs for form
    document.getElementById('form-equipment-ids').value = selectedEquipment.map(e => e.id).join(',');
}

// Handle return date and shift changes
document.getElementById('return-date').addEventListener('change', function() {
    document.getElementById('form-return-date').value = this.value;
});

document.getElementById('shift').addEventListener('change', function() {
    document.getElementById('form-shift').value = this.value;
});

// Watch for step changes to update confirmation
const observer = new MutationObserver(() => {
    if (!document.getElementById('step3').classList.contains('hidden')) {
        updateConfirmation();
    }
});
observer.observe(document.getElementById('step3'), { attributes: true, attributeFilter: ['class'] });

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadEquipment();

    // Set default return date (tomorrow)
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('return-date').value = tomorrow.toISOString().split('T')[0];

    // Equipment search
    document.getElementById('equipment-search').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.equipment-item').forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(term) ? '' : 'none';
        });
    });
});
</script>
@endsection
