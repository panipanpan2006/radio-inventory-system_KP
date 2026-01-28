@extends('app')

@section('title', 'Borrowing Details - Radio Inventory')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-arrow-right-arrow-left mr-3 text-blue-600"></i>Borrowing Details
            </h1>
        </div>
        <a href="{{ route('borrowings.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-8">
            <!-- Status Badge -->
            <div class="flex items-center justify-between pb-6 border-b border-gray-200 mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Transaction #{{ $borrowing->id }}</h2>
                <span class="px-4 py-2 text-sm font-semibold rounded-full
                    {{ $borrowing->status === 'active' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                    {{ ucfirst($borrowing->status) }}
                </span>
            </div>

            <!-- Equipment Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-microphone mr-2"></i>Equipment Information
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Equipment Name</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->equipment->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Equipment Code</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->equipment->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Type</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->equipment->type->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Serial Number</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->equipment->serial_number ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Borrower Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-user mr-2"></i>Borrower Information
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrower->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">NIK</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrower->nik }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrower->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrower->phone ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Transaction Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-calendar mr-2"></i>Transaction Information
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Borrowed Date</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrowed_date->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Due Date</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->due_date->format('d M Y') }}</p>
                    </div>
                    @if($borrowing->returnTransaction)
                        <div>
                            <p class="text-sm text-gray-600">Returned Date</p>
                            <p class="font-semibold text-gray-900">{{ $borrowing->returnTransaction->returned_date->format('d M Y H:i') }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Days</p>
                        <p class="font-semibold text-gray-900">{{ $borrowing->borrowed_date->diffInDays($borrowing->due_date) }} days</p>
                    </div>
                </div>
            </div>

            <!-- Purpose & Notes -->
            @if($borrowing->purpose)
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">Purpose</p>
                    <p class="text-gray-900">{{ $borrowing->purpose }}</p>
                </div>
            @endif

            @if($borrowing->notes)
                <div>
                    <p class="text-sm text-gray-600 mb-2">Notes</p>
                    <p class="text-gray-900">{{ $borrowing->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Side Info Card -->
        <div class="bg-white rounded-lg shadow p-8">
            <!-- Officer Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-user-tie mr-2"></i>Officer
                </h3>
                <p class="text-gray-900 font-semibold">{{ $borrowing->officer->name }}</p>
                <p class="text-sm text-gray-600">{{ $borrowing->officer->email }}</p>
            </div>

            <!-- Audit Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-info-circle mr-2"></i>System Info
                </h3>
                <div class="space-y-2 text-sm">
                    <p class="text-gray-600">Created: {{ $borrowing->created_at->format('d M Y H:i') }}</p>
                    <p class="text-gray-600">Updated: {{ $borrowing->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>

            <!-- Actions -->
            @if($borrowing->status === 'active' && (auth()->user()->role->name === 'Petugas' || auth()->user()->role->name === 'Manager'))
                    <a href="{{ route('returns.create', ['borrowing_id' => $borrowing->id]) }}" class="w-full block bg-green-600 text-white text-center px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                    <i class="fas fa-undo mr-2"></i>Process Return
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
