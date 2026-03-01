<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnEquipmentBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrowing_transaction_id' => 'required|integer|exists:borrowing_transactions,id',
            'receiver_officer_id' => 'required|integer|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.equipment_id' => 'required|integer|exists:equipment,id',
            'items.*.condition' => 'required|in:returned,damaged,lost,not_returned',
            'items.*.damage_description' => 'required_if:items.*.condition,damaged|nullable|string|max:1000',
            'items.*.damage_photos' => 'required_if:items.*.condition,damaged|array|min:1',
            'items.*.damage_photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'items.*.transfer_to_user_id' => 'required_if:items.*.condition,not_returned|nullable|integer|exists:users,id',
            'items.*.transfer_location' => 'required_if:items.*.condition,not_returned|nullable|string|max:255',
            'lost_form_scan' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ];
    }

    public function messages(): array
    {
        return [
            'borrowing_transaction_id.required' => 'ID Transaksi Peminjaman harus diisi',
            'borrowing_transaction_id.exists' => 'Transaksi Peminjaman tidak ditemukan',
            'receiver_officer_id.required' => 'Petugas penerima harus diisi',
            'receiver_officer_id.exists' => 'Petugas penerima tidak ditemukan',
            'items.required' => 'Daftar alat wajib diisi',
            'items.*.equipment_id.required' => 'Alat wajib diisi',
            'items.*.equipment_id.exists' => 'Alat tidak ditemukan',
            'items.*.condition.required' => 'Status alat harus diisi',
            'items.*.condition.in' => 'Status alat harus: returned, damaged, lost, atau not_returned',
            'items.*.damage_description.required_if' => 'Deskripsi kondisi wajib diisi',
            'items.*.damage_photos.required_if' => 'Foto kerusakan wajib diunggah',
            'items.*.damage_photos.*.max' => 'Foto kerusakan maksimal 5 MB',
            'items.*.transfer_to_user_id.required_if' => 'Perpindahan alat wajib memilih pekerja pengganti',
            'items.*.transfer_to_user_id.exists' => 'Pekerja perpindahan tidak ditemukan',
            'items.*.transfer_location.required_if' => 'Lokasi terakhir alat wajib diisi untuk kondisi Belum Dikembalikan'
        ];
    }
}
