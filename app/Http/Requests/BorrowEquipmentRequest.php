<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowEquipmentRequest extends FormRequest{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool{
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array{
        return [
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'integer|exists:equipment,id',
            'borrower_id' => 'nullable|integer|exists:users,id',
            'officer_id' => 'nullable|integer|exists:users,id',
            'notes' => 'nullable|string|max:500'
        ];
    }

    public function messages(): array{
        return [
            'equipment_ids.required' => 'Equipment harus dipilih (minimal 1)',
            'equipment_ids.array' => 'Equipment harus berupa array JSON: [1,2,3]',
            'equipment_ids.min' => 'Minimal 1 equipment dipilih',
            'equipment_ids.*.integer' => 'Setiap Equipment ID harus berupa angka',
            'equipment_ids.*.exists' => 'Salah satu atau lebih Equipment ID tidak ditemukan di database',
            'borrower_id.integer' => 'Borrower ID harus berupa angka',
            'borrower_id.exists' => 'Peminjam dengan ID tersebut tidak ditemukan',
            'officer_id.integer' => 'Officer ID harus berupa angka',
            'officer_id.exists' => 'Petugas dengan ID tersebut tidak ditemukan',
            'notes.string' => 'Catatan harus berupa text',
            'notes.max' => 'Catatan maksimal 500 karakter'
        ];
    }
}
