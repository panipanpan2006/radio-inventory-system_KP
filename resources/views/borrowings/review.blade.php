@extends('app')

@section('title', session('locale') === 'en' ? 'Borrowing Review' : 'Review Peminjaman')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow p-8">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 tracking-wide">{{ session('locale') === 'en' ? 'REVIEW' : 'REVIEW' }}</h1>
            <div class="text-xs text-gray-500 mt-1" id="review-code">-</div>
        </div>

        <div class="mt-6 flex items-start justify-between text-sm text-gray-700">
            <div>
                <div class="text-xs text-gray-500">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</div>
                <div id="review-worker" class="text-lg font-semibold text-gray-900">-</div>
                <div id="review-nik" class="text-sm font-semibold text-gray-700 mt-1">-</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</div>
                <div id="review-time" class="text-base font-semibold text-gray-800">-</div>
                <div class="mt-3">
                    <div class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</div>
                    <div class="text-base font-semibold text-gray-800">{{ auth()->user()->name ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200 text-gray-700 bg-gray-100">
                    <tr>
                        <th class="text-left py-2 pl-4">{{ session('locale') === 'en' ? 'Equipment Name' : 'Nama Alat' }}</th>
                        <th class="text-left py-2">{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                        <th class="text-left py-2">{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }}</th>
                    </tr>
                </thead>
                <tbody id="review-equipment" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600">
            {{ session('locale') === 'en' ? 'Make sure the borrowing data is correct before confirming.' : 'Pastikan data peminjaman sudah benar sebelum dikonfirmasi.' }}
        </div>

        <form id="borrow-form" method="POST" action="{{ route('borrowings.store-quick') }}" class="mt-6">
            @csrf
            <input type="hidden" name="borrower_id" id="borrower_id">
            <input type="hidden" name="equipment_ids" id="equipment_ids">
            <div class="flex justify-center gap-3">
                <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    <i class="fas fa-check mr-2"></i>{{ session('locale') === 'en' ? 'Confirm Borrowing' : 'Konfirmasi Peminjaman' }}
                </button>
                <a href="{{ route('borrowings.scan') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">{{ session('locale') === 'en' ? 'Back' : 'Kembali' }}</a>
            </div>
        </form>
    </div>
</div>

<script>
    function loadReviewData() {
        const payload = JSON.parse(sessionStorage.getItem('borrow_review') || '{}');
        if (!payload.worker || !payload.equipment?.length) {
            document.getElementById('review-equipment').innerHTML = '<div class="text-red-600">{{ session('locale') === 'en' ? 'Review data not found. Please repeat the borrowing process.' : 'Data review tidak ditemukan. Silakan ulangi proses peminjaman.' }}</div>';
            return;
        }

        document.getElementById('review-worker').textContent = payload.worker.name || '-';
        document.getElementById('review-nik').textContent = payload.worker.nik || '-';
        document.getElementById('review-code').textContent = payload.code || '-';
        document.getElementById('review-time').textContent = payload.time || '-';

        document.getElementById('review-equipment').innerHTML = payload.equipment.map(eq =>
            `<tr>
                <td class="py-2 pl-4 text-gray-900">${eq.name}</td>
                <td class="py-2 text-gray-700">${eq.code}</td>
                <td class="py-2 text-gray-700">${eq.type}</td>
            </tr>`
        ).join('');

        document.getElementById('borrower_id').value = payload.worker.id || '';
        document.getElementById('equipment_ids').value = payload.equipment.map(e => e.id).join(',');
    }

    document.addEventListener('DOMContentLoaded', loadReviewData);
</script>
@endsection
