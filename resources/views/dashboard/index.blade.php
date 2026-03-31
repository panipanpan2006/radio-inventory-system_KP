@extends('app')

@section('title', session('locale') === 'en' ? 'Dashboard - Radio Inventory' : 'Dasbor - Radio Inventory')

@section('content')
@php
    $dashboardData = $dashboardData ?? [];
    $summary = $dashboardData['summary'] ?? [];
    $workerSummary = $dashboardData['worker_summary'] ?? [];
    $officerSummary = $dashboardData['officer_summary'] ?? [];
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-chart-line mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Welcome back,' : 'Selamat datang kembali,' }} <strong>{{ auth()->user()->name }}</strong>!</p>
    </div>

    <!-- Statistics Cards -->
    @if(auth()->user()->role->name === 'Pekerja')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Currently Borrowed' : 'Dipinjam Sekarang' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="worker-current-borrowed">{{ $workerSummary['current_borrowed_count'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box-open text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Total Borrowings (This Month)' : 'Total Peminjaman (Bulan ini)' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="worker-monthly-borrowings">{{ $workerSummary['monthly_borrowings'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Damages' : 'Kerusakan' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="worker-damage-count">{{ $workerSummary['damage_count'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-triangle-exclamation text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->role->name === 'Petugas')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Available Equipment' : 'Alat Tersedia' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="officer-available-equipment">{{ $officerSummary['available_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Borrowed Equipment' : 'Alat Dipinjam' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="officer-borrowed-equipment">{{ $officerSummary['borrowed_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-right-arrow-left text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Damaged Equipment' : 'Alat Rusak' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="officer-damaged">{{ $officerSummary['damaged_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-triangle-exclamation text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Borrowings Today' : 'Peminjaman Hari Ini' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="officer-borrowings-today">{{ $officerSummary['borrowings_today'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-right-arrow-left text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Equipment -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Total Equipment' : 'Total Alat' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="total-equipment">{{ $summary['total_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-microphone text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Available Equipment -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Available' : 'Tersedia' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="available-equipment">{{ $summary['available_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Borrowed Equipment -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="borrowed-equipment">{{ $summary['borrowed_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-right-arrow-left text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Damaged Equipment -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Damaged' : 'Rusak' }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="damaged-equipment-card">{{ $summary['damaged_equipment'] ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-triangle-exclamation text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Content Based on Role -->
    @if(auth()->user()->role->name === 'Admin')
        @include('dashboard.sections.admin')
    @elseif(auth()->user()->role->name === 'Manager')
        @include('dashboard.sections.manager')
    @elseif(auth()->user()->role->name === 'Petugas')
        @include('dashboard.sections.officer')
    @else
        @include('dashboard.sections.user')
    @endif
</div>

<script>
    // Load dashboard statistics
    document.addEventListener('DOMContentLoaded', function() {
        const isWorker = "{{ auth()->user()->role->name === 'Pekerja' ? '1' : '0' }}" === '1';
        const isOfficer = "{{ auth()->user()->role->name === 'Petugas' ? '1' : '0' }}" === '1';
        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data || {};
                if (isWorker) {
                    const worker = data.worker_summary || {};
                    const currentEl = document.getElementById('worker-current-borrowed');
                    const monthlyEl = document.getElementById('worker-monthly-borrowings');
                    const damageEl = document.getElementById('worker-damage-count');
                    if (currentEl) currentEl.textContent = worker.current_borrowed_count ?? 0;
                    if (monthlyEl) monthlyEl.textContent = worker.monthly_borrowings ?? 0;
                    if (damageEl) damageEl.textContent = worker.damage_count ?? 0;
                } else if (isOfficer) {
                    const officer = data.officer_summary || {};
                    const availableEquipmentEl = document.getElementById('officer-available-equipment');
                    const borrowingsEl = document.getElementById('officer-borrowings-today');
                    const damagedEl = document.getElementById('officer-damaged');
                    const borrowedEquipmentEl = document.getElementById('officer-borrowed-equipment');
                    if (availableEquipmentEl) availableEquipmentEl.textContent = officer.available_equipment ?? 0;
                    if (borrowingsEl) borrowingsEl.textContent = officer.borrowings_today ?? 0;
                    if (damagedEl) damagedEl.textContent = officer.damaged_equipment ?? 0;
                    if (borrowedEquipmentEl) borrowedEquipmentEl.textContent = officer.borrowed_equipment ?? 0;
                } else {
                    const summary = data.summary || {};
                    document.getElementById('total-equipment').textContent = summary.total_equipment ?? 0;
                    document.getElementById('available-equipment').textContent = summary.available_equipment ?? 0;
                    document.getElementById('borrowed-equipment').textContent = summary.borrowed_equipment ?? 0;
                    document.getElementById('damaged-equipment-card').textContent = summary.damaged_equipment ?? 0;
                }
            })
            .catch(error => {
                console.error('Failed to load statistics:', error);
            });
    });
</script>
@endsection
