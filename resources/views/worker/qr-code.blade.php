@extends('app')

@section('title', session('locale') === 'en' ? 'My QR Code - Radio Inventory' : 'QR Code - Radio Inventory')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-qrcode mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'My QR Code' : 'QR Code' }}
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-700 mb-6">
            Tunjukkan QR Code ini kepada Petugas Inventaris saat meminjam atau mengembalikan alat
        </p>

        <div class="flex flex-col items-center">
            <div class="w-64 h-64 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                @if($user && $user->qr_code_url)
                    <img src="{{ $user->qr_code_url }}" alt="QR Code" class="w-full h-full object-contain">
                @else
                    <div class="text-gray-400 text-center">
                        <i class="fas fa-qrcode text-4xl mb-2"></i>
                        <p class="text-sm">QR Code belum tersedia</p>
                    </div>
                @endif
            </div>

            <div class="mt-4 text-center">
                <div class="text-lg font-semibold text-gray-900">{{ $user->name ?? '-' }}</div>
                <div class="text-sm text-gray-600">{{ $user->nik ?? '-' }}</div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3 w-full sm:justify-center">
                <a href="{{ route('worker.qr.png') }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-download mr-2"></i>Download PNG
                </a>
                <a href="{{ route('worker.qr.pdf') }}" class="inline-flex items-center justify-center bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition font-medium">
                    <i class="fas fa-file-pdf mr-2"></i>Download PDF
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center bg-white text-gray-700 px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dasbor
                </a>
            </div>
        </div>

        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-5">
            <h3 class="font-semibold text-blue-800 mb-3">TIPS MENGGUNAKAN QR CODE:</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li>✅ Simpan screenshot di HP</li>
                <li>✅ Boleh lakukan Print/Laminating (opsional)</li>
                <li>✅ QR Code ditunjukkan pada Petugas</li>
                <li>⚠️ Jangan bagikan ke orang lain</li>
            </ul>
        </div>
    </div>
</div>
@endsection
