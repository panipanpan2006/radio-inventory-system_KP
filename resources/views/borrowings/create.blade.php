@extends('app')

@section('title', 'New Borrowing - Radio Inventory')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-arrow-right-arrow-left mr-3 text-blue-600"></i>Create New Borrowing
        </h1>
        <p class="text-gray-600 mt-2">Record a new equipment borrowing transaction</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-6">
            @csrf

            <!-- Equipment Selection -->
            <div>
                <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-microphone mr-2"></i>Equipment *
                </label>
                <select
                    id="equipment_id"
                    name="equipment_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('equipment_id') border-red-500 @enderror"
                >
                    <option value="">-- Select Equipment --</option>
                    @foreach($availableEquipment as $equipment)
                        <option value="{{ $equipment->id }}" {{ old('equipment_id', request('equipment_id')) == $equipment->id ? 'selected' : '' }}>
                            {{ $equipment->code }} - {{ $equipment->name }}
                        </option>
                    @endforeach
                </select>
                @error('equipment_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Borrower Selection -->
            <div>
                <label for="borrower_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Borrower *
                </label>
                <select
                    id="borrower_id"
                    name="borrower_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('borrower_id') border-red-500 @enderror"
                >
                    <option value="">-- Select Borrower --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->nik }})</option>
                    @endforeach
                </select>
                @error('borrower_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Purpose -->
            <div>
                <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-2"></i>Purpose
                </label>
                <textarea
                    id="purpose"
                    name="purpose"
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="What will the equipment be used for?"
                >{{ old('purpose') }}</textarea>
            </div>

            <!-- Duration -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="borrowed_date" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-2"></i>Borrow Date *
                    </label>
                    <input
                        type="datetime-local"
                        id="borrowed_date"
                        name="borrowed_date"
                        value="{{ old('borrowed_date', now()->format('Y-m-d\TH:i')) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('borrowed_date') border-red-500 @enderror"
                    >
                    @error('borrowed_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-check mr-2"></i>Due Date *
                    </label>
                    <input
                        type="date"
                        id="due_date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('due_date') border-red-500 @enderror"
                    >
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-sticky-note mr-2"></i>Notes
                </label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Additional notes"
                >{{ old('notes') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4 border-t">
                <button
                    type="submit"
                    class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium flex items-center justify-center gap-2"
                >
                    <i class="fas fa-plus"></i>Create Borrowing
                </button>
                <a href="{{ route('borrowings.index') }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
