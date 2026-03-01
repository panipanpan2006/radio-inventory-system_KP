@extends('app')

@section('title', session('locale') === 'en' ? 'Return' : 'Pengembalian')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow p-8">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 tracking-wide">{{ session('locale') === 'en' ? 'RETURN' : 'PENGEMBALIAN' }}</h1>
            <div class="text-xs text-gray-500 mt-1">{{ $return->transaction_code }}</div>
        </div>

        <div class="mt-6 flex items-start justify-between text-sm text-gray-700">
            <div>
                <div class="text-xs text-gray-500">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</div>
                <div class="text-lg font-semibold text-gray-900">{{ $return->borrowingTransaction->borrower->name ?? '-' }}</div>
                <div class="text-sm font-semibold text-gray-700 mt-1">{{ $return->borrowingTransaction->borrower->nik ?? '-' }}</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</div>
                <div class="text-base font-semibold text-gray-800">
                    @php
                        $returnDateTime = '-';
                        if (!empty($return->return_date)) {
                            $datePart = $return->return_date->toDateString();
                            $timePart = $return->return_time ?? '00:00:00';
                            $returnDateTime = \Carbon\Carbon::createFromFormat(
                                'Y-m-d H:i:s',
                                "{$datePart} {$timePart}",
                                'Asia/Jakarta'
                            )
                                ->locale(app()->getLocale())
                                ->translatedFormat(session('locale') === 'en' ? 'M d Y, H:i' : 'd M Y, H:i');
                        }
                    @endphp
                    {{ $returnDateTime }}
                </div>
                <div class="mt-3">
                    <div class="text-sm text-gray-500">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</div>
                    <div class="text-base font-semibold text-gray-800">{{ $return->receiverOfficer->name ?? '-' }}</div>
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
                        <th class="text-left py-2">{{ session('locale') === 'en' ? 'Condition' : 'Kondisi Alat' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($return->details as $detail)
                        @php
                            $condition = $detail->returned_condition ?? 'returned';
                            $conditionLabel = match ($condition) {
                                'good' => 'Dikembalikan',
                                'other' => 'Belum Dikembalikan',
                                'returned' => 'Dikembalikan',
                                'damaged' => 'Rusak',
                                'lost' => 'Hilang',
                                'not_returned' => 'Belum Dikembalikan',
                                default => 'Dikembalikan'
                            };
                        @endphp
                        <tr>
                            <td class="py-2 pl-4 text-gray-900">{{ $detail->equipment->name }}</td>
                            <td class="py-2 text-gray-700">{{ $detail->equipment->code }}</td>
                            <td class="py-2 text-gray-700">{{ $detail->equipment->type->name ?? '-' }}</td>
                            <td class="py-2 text-gray-700">{{ $conditionLabel }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('returns.download-invoice', $return->id) }}" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i>{{ session('locale') === 'en' ? 'Download PDF' : 'Unduh PDF' }}
            </a>
            <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                {{ session('locale') === 'en' ? 'Back to Dashboard' : 'Kembali ke Dasbor' }}
            </a>
        </div>
    </div>
</div>
@endsection
