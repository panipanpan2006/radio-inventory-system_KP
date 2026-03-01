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
            'condition' => 'required|in:returned,damaged,lost,not_returned',
            'damage_description' => 'required_if:condition,damaged|nullable|string|max:1000',
            'damage_photo' => 'required_if:condition,damaged|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'lost_form_scan' => 'required_if:condition,lost|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'transfer_to_user_id' => 'required_if:condition,not_returned|nullable|integer|exists:users,id',
            'transfer_location' => 'required_if:condition,not_returned|nullable|string|max:255'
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
            'condition.required' => 'Status alat harus diisi',
            'condition.in' => 'Status alat harus: returned, damaged, lost, atau not_returned',
            'damage_description.required_if' => 'Deskripsi kondisi wajib diisi',
            'damage_photo.required_if' => 'Foto kerusakan wajib diunggah',
            'damage_photo.max' => 'Foto kerusakan maksimal 5 MB',
            'lost_form_scan.required_if' => 'Scan formulir kehilangan wajib diunggah',
            'lost_form_scan.max' => 'Scan formulir maksimal 5 MB',
            'transfer_to_user_id.required_if' => 'Perpindahan alat wajib memilih pekerja pengganti',
            'transfer_to_user_id.exists' => 'Pekerja perpindahan tidak ditemukan',
            'transfer_location.required_if' => 'Lokasi terakhir alat wajib diisi untuk kondisi Belum Dikembalikan'
        ];
    }
}
