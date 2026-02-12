@extends('app')

@section('title', session('locale') === 'en' ? 'Return Details - Radio Inventory' : 'Detail Pengembalian - Radio Inventory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-clipboard-check mr-3 text-green-600"></i>{{ session('locale') === 'en' ? 'Equipment Check' : 'Pengecekan Alat' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Complete the condition of each borrowed item before saving the return.' : 'Lengkapi kondisi setiap alat yang dipinjam sebelum menyimpan pengembalian.' }}</p>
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
                        <i class="fas fa-file-signature mr-2 text-red-600"></i>{{ session('locale') === 'en' ? 'Loss Responsibility Form' : 'Formulir Tanggung Jawab Kehilangan' }}
                    </h2>
                    <p class="text-sm text-gray-600">{{ session('locale') === 'en' ? 'Download the loss form to be printed and signed by the worker.' : 'Unduh formulir kehilangan untuk dicetak dan ditandatangani oleh pekerja.' }}</p>

                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-700">
                        <div class="font-semibold mb-2">{{ session('locale') === 'en' ? 'Lost Equipment List' : 'Daftar Alat Hilang' }}</div>
                        <ul id="lost-items-list" class="list-disc pl-5 space-y-1"></ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
                        <div class="flex flex-col items-start">
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ session('locale') === 'en' ? 'Upload Signed Form *' : 'Unggah Formulir yang Sudah Ditandatangani *' }}</label>
                            <a id="lost-form-download" href="#" target="_blank" class="h-12 px-6 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-flex items-center justify-center">
                                <i class="fas fa-file-pdf mr-2"></i>{{ session('locale') === 'en' ? 'Download PDF' : 'Unduh PDF' }}
                            </a>
                        </div>
                        <div class="flex flex-col">
                            <label class="w-full border border-gray-300 rounded-lg overflow-hidden flex items-center">
                                <span class="px-4 py-3 bg-gray-200 text-gray-700 text-sm whitespace-nowrap">{{ session('locale') === 'en' ? 'Choose File' : 'Pilih File' }}</span>
                                <span id="lost-form-filename" class="px-4 py-3 text-sm text-gray-500 bg-white flex-1 truncate">{{ session('locale') === 'en' ? 'No file chosen' : 'Belum ada file' }}</span>
                                <input type="file" id="lost_form_scan" name="lost_form_scan" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" class="hidden">
                            </label>
                            <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Max 5 MB (JPG/JPEG/PNG/PDF)' : 'Maksimal 5 MB (JPG/JPEG/PNG/PDF)' }}</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
                    <i class="fas fa-check mr-2"></i>{{ session('locale') === 'en' ? 'Save Return' : 'Simpan Pengembalian' }}
                </button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user-check mr-2 text-blue-600"></i>{{ session('locale') === 'en' ? 'Worker Data' : 'Data Pekerja' }}
                </h2>
                <div id="worker-info" class="space-y-2 text-sm text-gray-700">
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Name:' : 'Nama:' }}</span> <span id="worker-name" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">NIK:</span> <span id="worker-nik" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Email:' : 'Email:' }}</span> <span id="worker-email" class="font-semibold">-</span></div>
                    <div><span class="text-gray-500">{{ session('locale') === 'en' ? 'Phone:' : 'Telepon:' }}</span> <span id="worker-phone" class="font-semibold">-</span></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-info-circle mr-2 text-purple-600"></i>{{ session('locale') === 'en' ? 'Transaction Summary' : 'Ringkasan Transaksi' }}
                </h2>
                <div class="space-y-2 text-sm text-gray-700">
                    <div class="flex justify-between">
                        <span class="text-gray-500">{{ session('locale') === 'en' ? 'Transaction Code:' : 'Kode Transaksi:' }}</span>
                        <span id="tx-code" class="font-semibold">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">{{ session('locale') === 'en' ? 'Borrow Date:' : 'Tanggal Pinjam:' }}</span>
                        <span id="tx-date" class="font-semibold">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">{{ session('locale') === 'en' ? 'Officer:' : 'Petugas:' }}</span>
                        <span id="tx-officer" class="font-semibold">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const isEnglish = "{{ session('locale') === 'en' ? '1' : '0' }}" === '1';
    const emptyFileLabel = isEnglish ? 'No file chosen' : 'Belum ada file';
    const filesSelectedLabel = isEnglish ? 'files selected' : 'file dipilih';
    const borrowingId = document.getElementById('borrowing_transaction_id').value;
    const borrowingData = @json($borrowing);
    const itemsContainer = document.getElementById('items-container');
    const lostForm = document.getElementById('lost-form');
    const lostItemsList = document.getElementById('lost-items-list');
    const lostFormDownload = document.getElementById('lost-form-download');
    const lostFormScan = document.getElementById('lost_form_scan');
    const lostFormFilename = document.getElementById('lost-form-filename');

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
                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Condition' : 'Kondisi'}</label>
                    <select name="items[${eq.id}][condition]" class="condition-select w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                        <option value="">${isEnglish ? '-- Select Condition --' : '-- Pilih Kondisi --'}</option>
                        <option value="good">${isEnglish ? 'Good' : 'Baik'}</option>
                        <option value="damaged">${isEnglish ? 'Damaged' : 'Rusak'}</option>
                        <option value="lost">${isEnglish ? 'Lost' : 'Hilang'}</option>
                        <option value="other">${isEnglish ? 'Other' : 'Lainnya'}</option>
                    </select>
                </div>
            </div>

            <div class="damage-fields hidden mt-4 space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Damage Description *' : 'Deskripsi Kerusakan *'}</label>
                    <textarea rows="3" class="damage-desc w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="${isEnglish ? 'Describe the damage...' : 'Jelaskan kerusakan pada alat...'}"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Damage Photos *' : 'Foto Kerusakan *'}</label>
                    <label class="w-full border border-gray-300 rounded-lg overflow-hidden flex items-center bg-white">
                        <span class="px-4 py-3 bg-gray-200 text-gray-700 text-sm whitespace-nowrap">${isEnglish ? 'Choose File' : 'Pilih File'}</span>
                        <span class="damage-filename px-4 py-3 text-sm text-gray-500 bg-white flex-1 truncate">${emptyFileLabel}</span>
                        <input type="file" name="items[${eq.id}][damage_photos][]" class="damage-photos hidden" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple>
                    </label>
                    <p class="mt-1 text-xs text-gray-500">${isEnglish ? 'Upload multiple photos (max 5 MB each).' : 'Unggah beberapa foto (maksimal 5 MB per foto).'}</p>
                </div>
            </div>

            <div class="other-fields hidden mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">${isEnglish ? 'Condition Notes *' : 'Keterangan Kondisi *'}</label>
                <textarea rows="3" class="other-desc w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="${isEnglish ? 'Write condition notes...' : 'Tuliskan keterangan kondisi...'}"></textarea>
            </div>
        `;

        const conditionSelect = wrapper.querySelector('.condition-select');
        const damageFields = wrapper.querySelector('.damage-fields');
        const otherFields = wrapper.querySelector('.other-fields');
        const damageDesc = wrapper.querySelector('.damage-desc');
        const otherDesc = wrapper.querySelector('.other-desc');
        const descInput = wrapper.querySelector('.desc-input');
        const damagePhotos = wrapper.querySelector('.damage-photos');
        const damageFilename = wrapper.querySelector('.damage-filename');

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

        damagePhotos.addEventListener('change', () => {
            if (!damageFilename) {
                return;
            }
            const files = Array.from(damagePhotos.files || []);
            if (!files.length) {
                damageFilename.textContent = emptyFileLabel;
                return;
            }
            damageFilename.textContent = files.length === 1
                ? files[0].name
                : `${files.length} ${filesSelectedLabel}`;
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
            lostItemsList.innerHTML = '';
            if (lostFormDownload) {
                lostFormDownload.href = '#';
            }
            if (lostFormScan) {
                lostFormScan.required = false;
                if (lostFormFilename) {
                    lostFormFilename.textContent = emptyFileLabel;
                }
            }
            return;
        }

        lostForm.classList.remove('hidden');
        lostItemsList.innerHTML = '';

        const lostIds = [];

        lostItems.forEach(card => {
            const eqId = card.dataset.equipmentId;
            const title = card.querySelector('.text-lg').textContent;
            const [code, ...nameParts] = title.split(' - ');
            const name = nameParts.join(' - ');
            lostIds.push(eqId);

            const li = document.createElement('li');
            li.textContent = `${code} - ${name}`;
            lostItemsList.appendChild(li);
        });

        if (lostFormDownload) {
            lostFormDownload.href = `/returns/lost-form/pdf?borrowing_id=${encodeURIComponent(borrowingId)}&lost_ids=${encodeURIComponent(lostIds.join(','))}`;
        }
        if (lostFormScan) {
            lostFormScan.required = true;
        }
    }

    if (lostFormScan) {
        lostFormScan.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (lostFormFilename) {
                lostFormFilename.textContent = file ? file.name : emptyFileLabel;
            }
        });
    }

    if (!borrowingId) {
        itemsContainer.innerHTML = `<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">${isEnglish ? 'Borrowing transaction not selected.' : 'Transaksi peminjaman belum dipilih.'}</div>`;
    } else if (borrowingData) {
        const tx = borrowingData;
        const worker = tx.borrower || {};
        document.getElementById('worker-name').textContent = worker.name || '-';
        document.getElementById('worker-nik').textContent = worker.nik || '-';
        document.getElementById('worker-email').textContent = worker.email || '-';
        document.getElementById('worker-phone').textContent = worker.phone || '-';

        document.getElementById('tx-code').textContent = tx.transaction_code || '-';
        document.getElementById('tx-date').textContent = formatBorrowDate(tx.borrow_date, tx.borrow_time);
        document.getElementById('tx-officer').textContent = tx.officer?.name || '-';

        const details = tx.details || [];
        if (!details.length) {
            itemsContainer.innerHTML = `<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">${isEnglish ? 'No equipment found in this transaction.' : 'Tidak ada alat pada transaksi ini.'}</div>`;
        } else {
            details.forEach(detail => {
                itemsContainer.appendChild(createItemCard(detail));
            });
        }
    } else {
        axios.get(`/web-api/borrowings/${encodeURIComponent(borrowingId)}`)
            .then(res => {
                if (!res.data.success) {
                    throw new Error(isEnglish ? 'Failed to load borrowing data.' : 'Gagal memuat data peminjaman.');
                }
                const tx = res.data.data;
                const worker = tx.borrower || {};
                document.getElementById('worker-name').textContent = worker.name || '-';
                document.getElementById('worker-nik').textContent = worker.nik || '-';
                document.getElementById('worker-email').textContent = worker.email || '-';
                document.getElementById('worker-phone').textContent = worker.phone || '-';

                document.getElementById('tx-code').textContent = tx.transaction_code || '-';
                document.getElementById('tx-date').textContent = formatBorrowDate(tx.borrow_date, tx.borrow_time);
                document.getElementById('tx-officer').textContent = tx.officer?.name || '-';

                const details = tx.details || [];
                if (!details.length) {
                    itemsContainer.innerHTML = `<div class="bg-white rounded-lg shadow p-6 text-sm text-gray-500">${isEnglish ? 'No equipment found in this transaction.' : 'Tidak ada alat pada transaksi ini.'}</div>`;
                    return;
                }

                details.forEach(detail => {
                    itemsContainer.appendChild(createItemCard(detail));
                });
            })
            .catch(() => {
                itemsContainer.innerHTML = `<div class="bg-white rounded-lg shadow p-6 text-sm text-red-600">${isEnglish ? 'Failed to load borrowing data.' : 'Gagal memuat data peminjaman.'}</div>`;
            });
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
        }).format(date);
        return `${datePart} - ${timePart}`;
    }
</script>
@endsection
