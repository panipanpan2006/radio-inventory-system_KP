@extends('app')

@section('title', 'Detail Pengembalian - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-clipboard-check mr-3 text-green-600"></i>Detail Pengembalian Alat
        </h1>
        <p class="text-gray-600 mt-2">Lengkapi kondisi setiap alat yang dipinjam sebelum menyimpan pengembalian.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <form id="return-batch-form" method="POST" action="{{ route('returns.store-batch') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" id="borrowing_transaction_id" name="borrowing_transaction_id" value="{{ $borrowingId }}">
                <input type="hidden" name="receiver_officer_id" value="{{ auth()->id() }}">

                <div id="items-container" class="space-y-4"></div>

                <div id="lost-form" class="hidden bg-white rounded-lg shadow p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-file-signature mr-2 text-red-600"></i>Formulir Tanggung Jawab Kehilangan
                    </h2>
                    <p class="text-sm text-gray-600">Harap isi alasan kehilangan untuk setiap alat yang hilang.</p>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left border-b">
                                    <th class="py-2 pr-4">Kode</th>
                                    <th class="py-2 pr-4">Nama Alat</th>
                                    <th class="py-2">Alasan Alat yang Hilang</th>
                                </tr>
                            </thead>
                            <tbody id="lost-items-body"></tbody>
                        </table>
                    </div>
                    <div class="pt-4 text-sm text-gray-700 space-y-2">
                        <div>Tanggal: ...............................................</div>
                        <div>Nama Pekerja: .......................................</div>
                        <div>Tanda Tangan: .........................................</div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
                    <i class="fas fa-check mr-2"></i>Simpan Pengembalian
                </button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user-check mr-2 text-blue-600"></i>Data Pekerja
                </h2>
                <div id="worker-info" class="space-y-2 text-sm text-gray-700">
                    <div><span class="text-gray-500">Nama:</span> <span id="worker-name" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">NIK:</span> <span id="worker-nik" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">Email:</span> <span id="worker-email" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">Telepon:</span> <span id="worker-phone" class="font-semibold">-</span></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-info-circle mr-2 text-purple-600"></i>Ringkasan Transaksi
                </h2>
                <div class="space-y-2 text-sm text-gray-700">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kode Transaksi:</span>
                        <span id="tx-code" class="font-semibold">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Pinjam:</span>
                        <span id="tx-date" class="font-semibold">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Petugas:</span>
                        <span id="tx-officer" class="font-semibold">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const borrowingId = document.getElementById('borrowing_transaction_id').value;
    const borrowingData = @json($borrowing);
    const itemsContainer = document.getElementById('items-container');
    const lostForm = document.getElementById('lost-form');
    const lostItemsBody = document.getElementById('lost-items-body');

    function createItemCard(detail) {
        const eq = detail.equipment;
        const wrapper = document.createElement('div');
        wrapper.className = 'bg-white rounded-lg shadow p-6 item-card';
        wrapper.dataset.equipmentId = eq.id;

        wrapper.innerHTML = `
            <input type="hidden" name="items[${eq.id}][equipment_id]" value="${eq.id}">
            <input type="hidden" class="desc-input" name="items[${eq.id}][damage_description]" value="">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="text-lg font-semibold text-gray-900">${eq.code} - ${eq.name}</div>
                    <div class="text-xs text-gray-500">${eq.type?.name || '-'} • ${eq.serial_number || '-'}</div>
                </div>
                <div class="w-full lg:w-56">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi</label>
                    <select name="items[${eq.id}][condition]" class="condition-select w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="good">Baik</option>
                        <option value="damaged">Rusak</option>
                        <option value="lost">Hilang</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="damage-fields hidden mt-4 space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Kerusakan *</label>
                    <textarea rows="3" class="damage-desc w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Jelaskan kerusakan pada alat..."></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kerusakan *</label>
                    <input type="file" name="items[${eq.id}][damage_photos][]" class="damage-photos w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple>
                    <p class="mt-1 text-xs text-gray-500">Unggah beberapa foto (maksimal 5 MB per foto).</p>
                </div>
            </div>

            <div class="other-fields hidden mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Kondisi *</label>
                <textarea rows="3" class="other-desc w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Tuliskan keterangan kondisi..."></textarea>
            </div>
        `;

        const conditionSelect = wrapper.querySelector('.condition-select');
        const damageFields = wrapper.querySelector('.damage-fields');
        const otherFields = wrapper.querySelector('.other-fields');
        const damageDesc = wrapper.querySelector('.damage-desc');
        const otherDesc = wrapper.querySelector('.other-desc');
        const descInput = wrapper.querySelector('.desc-input');
        const damagePhotos = wrapper.querySelector('.damage-photos');

        const syncDesc = (value) => {
            descInput.value = value || '';
        };

        damageDesc.addEventListener('input', (e) => syncDesc(e.target.value));
        otherDesc.addEventListener('input', (e) => syncDesc(e.target.value));

        conditionSelect.addEventListener('change', () => {
            damageFields.classList.add('hidden');
            otherFields.classList.add('hidden');
            damagePhotos.required = false;
            damageDesc.required = false;
            otherDesc.required = false;
            syncDesc('');

            if (conditionSelect.value === 'damaged') {
                damageFields.classList.remove('hidden');
                damagePhotos.required = true;
                damageDesc.required = true;
            }
            if (conditionSelect.value === 'other') {
                otherFields.classList.remove('hidden');
                otherDesc.required = true;
            }

            updateLostForm();
        });

        return wrapper;
    }

    function updateLostForm() {
        const lostItems = Array.from(document.querySelectorAll('.item-card')).filter(card => {
            const select = card.querySelector('.condition-select');
            return select && select.value === 'lost';
        });

        if (!lostItems.length) {
            lostForm.classList.add('hidden');
            lostItemsBody.innerHTML = '';
            return;
        }

        lostForm.classList.remove('hidden');
        lostItemsBody.innerHTML = '';

        lostItems.forEach(card => {
            const eqId = card.dataset.equipmentId;
            const title = card.querySelector('.text-lg').textContent;
            const [code, ...nameParts] = title.split(' - ');
            const name = nameParts.join(' - ');
            const descInput = card.querySelector('.desc-input');

            const row = document.createElement('tr');
            row.className = 'border-b';
            row.innerHTML = `
                <td class="py-2 pr-4 font-medium text-gray-900">${code}</td>
                <td class="py-2 pr-4">${name}</td>
                <td class="py-2">
                    <input type="text" data-equipment-id="${eqId}" class="lost-reason w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Tuliskan alasan kehilangan..." required>
                </td>
            `;

            const reasonInput = row.querySelector('.lost-reason');
            reasonInput.addEventListener('input', (e) => {
                descInput.value = e.target.value || '';
            });

            lostItemsBody.appendChild(row);
        });
    }

    if (!borrowingId) {
        itemsContainer.innerHTML = '<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">Transaksi peminjaman belum dipilih.</div>';
    } else if (borrowingData) {
        const tx = borrowingData;
        const worker = tx.borrower || {};
        document.getElementById('worker-name').textContent = worker.name || '-';
        document.getElementById('worker-nik').textContent = worker.nik || '-';
        document.getElementById('worker-email').textContent = worker.email || '-';
        document.getElementById('worker-phone').textContent = worker.phone || '-';

        document.getElementById('tx-code').textContent = tx.transaction_code || '-';
        document.getElementById('tx-date').textContent = tx.borrow_date || '-';
        document.getElementById('tx-officer').textContent = tx.officer?.name || '-';

        const details = tx.details || [];
        if (!details.length) {
            itemsContainer.innerHTML = '<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">Tidak ada alat pada transaksi ini.</div>';
        } else {
            details.forEach(detail => {
                itemsContainer.appendChild(createItemCard(detail));
            });
        }
    } else {
        axios.get(`/web-api/borrowings/${encodeURIComponent(borrowingId)}`)
            .then(res => {
                if (!res.data.success) {
                    throw new Error('Gagal memuat data peminjaman.');
                }
                const tx = res.data.data;
                const worker = tx.borrower || {};
                document.getElementById('worker-name').textContent = worker.name || '-';
                document.getElementById('worker-nik').textContent = worker.nik || '-';
                document.getElementById('worker-email').textContent = worker.email || '-';
                document.getElementById('worker-phone').textContent = worker.phone || '-';

                document.getElementById('tx-code').textContent = tx.transaction_code || '-';
                document.getElementById('tx-date').textContent = tx.borrow_date || '-';
                document.getElementById('tx-officer').textContent = tx.officer?.name || '-';

                const details = tx.details || [];
                if (!details.length) {
                    itemsContainer.innerHTML = '<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">Tidak ada alat pada transaksi ini.</div>';
                    return;
                }

                details.forEach(detail => {
                    itemsContainer.appendChild(createItemCard(detail));
                });
            })
            .catch(() => {
                itemsContainer.innerHTML = '<div class="bg-white rounded-lg shadow p-6 text-sm text-red-600">Gagal memuat data peminjaman.</div>';
            });
    }
</script>
@endsection
