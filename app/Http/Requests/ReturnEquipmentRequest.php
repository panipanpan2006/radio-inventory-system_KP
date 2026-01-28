<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnEquipmentRequest extends FormRequest{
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
            'borrowing_transaction_id' => 'required|integer|exists:borrowing_transactions,id',
            'equipment_id' => 'required|integer|exists:equipment,id',
            'receiver_officer_id' => 'required|integer|exists:users,id',
            'condition' => 'required|in:good,damaged,lost',
            'damage_description' => 'nullable|string|max:1000'
        ];
    }

    public function messages(): array{
        return [
            'borrowing_transaction_id.required' => 'ID Transaksi Peminjaman harus diisi',
            'borrowing_transaction_id.exists' => 'Transaksi Peminjaman tidak ditemukan',
            'equipment_id.required' => 'Equipment harus diisi',
            'equipment_id.exists' => 'Equipment tidak ditemukan',
            'receiver_officer_id.required' => 'Petugas penerima harus diisi',
            'receiver_officer_id.exists' => 'Petugas penerima tidak ditemukan',
            'condition.required' => 'Kondisi alat harus diisi',
            'condition.in' => 'Kondisi alat harus: good, damaged, atau lost'
        ];
    }
}
