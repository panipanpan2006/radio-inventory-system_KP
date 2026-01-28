@extends('app')

@section('title', session('locale') === 'en' ? 'Dashboard - Radio Inventory' : 'Dasbor - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-chart-line mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Welcome back,' : 'Selamat datang kembali,' }} <strong>{{ auth()->user()->name }}</strong>!</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Equipment -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Total Equipment' : 'Total Alat' }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="total-equipment">-</p>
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
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="available-equipment">-</p>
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
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="borrowed-equipment">-</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-arrow-right-arrow-left text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Maintenance Equipment -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">{{ session('locale') === 'en' ? 'Maintenance' : 'Perawatan' }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1" id="maintenance-equipment">-</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tools text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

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
        axios.get('/web-api/dashboard/statistics')
            .then(response => {
                const stats = response.data.data;
                document.getElementById('total-equipment').textContent = stats.total_equipment || 0;
                document.getElementById('available-equipment').textContent = stats.available_equipment || 0;
                document.getElementById('borrowed-equipment').textContent = stats.borrowed_equipment || 0;
                document.getElementById('maintenance-equipment').textContent = stats.maintenance_equipment || 0;
            })
            .catch(error => {
                console.error('Failed to load statistics:', error);
            });
    });
</script>
@endsection
