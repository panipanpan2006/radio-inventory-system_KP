@extends('app')

@section('title', 'Process Return - Radio Inventory')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-undo mr-3 text-green-600"></i>Process Equipment Return
        </h1>
        <p class="text-gray-600 mt-2">Record the return of borrowed equipment</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="{{ route('returns.store') }}" class="space-y-6">
            @csrf

            <!-- Borrowing Selection -->
            <div>
                <label for="borrowing_transaction_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-arrow-right-arrow-left mr-2"></i>Borrowing Record *
                </label>
                <select
                    id="borrowing_transaction_id"
                    name="borrowing_transaction_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('borrowing_transaction_id') border-red-500 @enderror"
                    onchange="loadBorrowingInfo()"
                >
                    <option value="">-- Select Active Borrowing --</option>
                    @foreach($activeBorrowings as $borrowing)
                        <option value="{{ $borrowing->id }}" {{ old('borrowing_transaction_id', request('borrowing_id')) == $borrowing->id ? 'selected' : '' }}>
                            {{ $borrowing->equipment->code }} - {{ $borrowing->equipment->name }} ({{ $borrowing->borrower->name }})
                        </option>
                    @endforeach
                </select>
                @error('borrowing_transaction_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Borrowing Info Display -->
            <div id="borrowing-info" class="hidden bg-blue-50 rounded-lg p-4 border border-blue-200 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Equipment:</span>
                    <span id="info-equipment" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Borrower:</span>
                    <span id="info-borrower" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Borrowed Date:</span>
                    <span id="info-date" class="font-semibold"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Due Date:</span>
                    <span id="info-due" class="font-semibold"></span>
                </div>
            </div>

            <!-- Return Date -->
            <div>
                <label for="returned_date" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar-check mr-2"></i>Return Date *
                </label>
                <input
                    type="datetime-local"
                    id="returned_date"
                    name="returned_date"
                    value="{{ old('returned_date', now()->format('Y-m-d\TH:i')) }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('returned_date') border-red-500 @enderror"
                >
                @error('returned_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Equipment Condition -->
            <div>
                <label for="condition" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-circle-check mr-2"></i>Equipment Condition *
                </label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input
                            type="radio"
                            name="condition"
                            value="good"
                            {{ old('condition') === 'good' ? 'checked' : '' }}
                            required
                            class="w-4 h-4"
                        >
                        <div>
                            <p class="font-medium text-gray-900">Good</p>
                            <p class="text-xs text-gray-600">Equipment is in good condition</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input
                            type="radio"
                            name="condition"
                            value="damaged"
                            {{ old('condition') === 'damaged' ? 'checked' : '' }}
                            class="w-4 h-4"
                        >
                        <div>
                            <p class="font-medium text-gray-900">Damaged</p>
                            <p class="text-xs text-gray-600">Equipment has some damage</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input
                            type="radio"
                            name="condition"
                            value="lost"
                            {{ old('condition') === 'lost' ? 'checked' : '' }}
                            class="w-4 h-4"
                        >
                        <div>
                            <p class="font-medium text-gray-900">Lost</p>
                            <p class="text-xs text-gray-600">Equipment has been lost</p>
                        </div>
                    </label>
                </div>
                @error('condition')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Damage Description -->
            <div id="damage-section" class="hidden">
                <label for="damage_description" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-2"></i>Damage Description
                </label>
                <textarea
                    id="damage_description"
                    name="damage_description"
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Describe the damage"
                >{{ old('damage_description') }}</textarea>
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
                    class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium flex items-center justify-center gap-2"
                >
                    <i class="fas fa-check"></i>Complete Return
                </button>
                <a href="{{ route('returns.index') }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Show damage section when damaged is selected
    document.querySelectorAll('input[name="condition"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const damageSection = document.getElementById('damage-section');
            if (this.value === 'damaged') {
                damageSection.classList.remove('hidden');
            } else {
                damageSection.classList.add('hidden');
            }
        });
    });

    function loadBorrowingInfo() {
        const select = document.getElementById('borrowing_transaction_id');
        const selected = select.options[select.selectedIndex];

        if (select.value) {
            // This would typically load via API
            document.getElementById('borrowing-info').classList.remove('hidden');
        } else {
            document.getElementById('borrowing-info').classList.add('hidden');
        }
    }

    // Initialize
    if (document.getElementById('borrowing_transaction_id').value) {
        loadBorrowingInfo();
    }
</script>
@endsection
