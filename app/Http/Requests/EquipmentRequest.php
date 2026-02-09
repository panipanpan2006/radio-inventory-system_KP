<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EquipmentRequest extends FormRequest{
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
        $equipmentId = $this->route('id');
        return [
            'code' => 'required|string|unique:equipment,code' . ($equipmentId ? ',' . $equipmentId : ''),
            'name' => 'required|string|max:100',
            'type_id' => 'required|integer|exists:equipment_types,id',
            'status_id' => 'required|integer|exists:equipment_statuses,id',
            'serial_number' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'warranty_end' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'condition_notes' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024'
        ];
    }

    public function messages(): array{
        return [
            'code.required' => 'Kode alat harus diisi',
            'code.unique' => 'Kode alat sudah terdaftar',
            'name.required' => 'Nama alat harus diisi',
            'name.max' => 'Nama alat maksimal 100 karakter',
            'type_id.required' => 'Tipe alat harus dipilih',
            'type_id.exists' => 'Tipe alat tidak valid',
            'status_id.required' => 'Status alat harus dipilih',
            'status_id.exists' => 'Status alat tidak valid',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp',
            'image.max' => 'Ukuran gambar maksimal 1 MB'
        ];
    }
}
