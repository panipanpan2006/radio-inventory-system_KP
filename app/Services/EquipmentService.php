<?php

namespace App\Services;

use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class EquipmentService{
    public function getAllEquipment(array $filters = []){
        $query = Equipment::with(['type', 'status']);

        if (!empty($filters['type_id'])) {
            $query->where('type_id', $filters['type_id']);
        }

        if (!empty($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        if (isset($filters['search'])) {
            $search = trim((string) $filters['search']);
            if ($search !== '') {
                $query->where(function($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhereHas('type', function ($typeQuery) use ($search) {
                            $typeQuery->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('status', function ($statusQuery) use ($search) {
                            $statusQuery->where('status_name', 'like', '%' . $search . '%');
                        });
                });
            }
        }
        $perPage = $filters['per_page'] ?? 15;
        if ($perPage === 'all') {
            $perPage = max($query->count(), 1);
        }
        return $query->latest('updated_at')->paginate((int) $perPage);
    }

    public function getEquipmentById($id){
        return Equipment::with(['type', 'status', 'borrowingDetails.transaction.borrower', 'imageUploader'])
            ->find($id);
    }

    public function getEquipmentByCode($code){
        return Equipment::with(['type', 'status'])
            ->where('code', $code)
            ->first();
    }

    public function createEquipment(array $data): array{
        try {
            // Validasi field yang wajib ada
            $required = ['code', 'name', 'type_id', 'status_id'];
            foreach ($required as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    return [
                        'success' => false,
                        'message' => "Field '{$field}' wajib diisi"
                    ];
                }
            }

            $equipment = Equipment::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'type_id' => $data['type_id'],
                'status_id' => $data['status_id'],
                'serial_number' => $data['serial_number'] ?? null,
                'purchase_date' => $data['purchase_date'] ?? null,
                'warranty_end' => $data['warranty_end'] ?? null,
                'location' => $data['location'] ?? null,
                'description' => $data['description'] ?? null,
                'condition_notes' => $data['condition_notes'] ?? null,
                'image_path' => $data['image_path'] ?? null,
                'image_uploaded_by' => $data['image_uploaded_by'] ?? null,
                'image_uploaded_at' => $data['image_uploaded_at'] ?? null
            ]);

            return [
                'success' => true,
                'message' => 'Equipment berhasil ditambahkan',
                'data' => $equipment->load(['type', 'status'])
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function updateEquipment($id, array $data): array{
        try {
            $equipment = Equipment::find($id);

            if (!$equipment) {
                return [
                    'success' => false,
                    'message' => 'Equipment tidak ditemukan'
                ];
            }

            $equipment->update([
                'code' => $data['code'] ?? $equipment->code,
                'name' => $data['name'] ?? $equipment->name,
                'type_id' => $data['type_id'] ?? $equipment->type_id,
                'status_id' => $data['status_id'] ?? $equipment->status_id,
                'serial_number' => $data['serial_number'] ?? $equipment->serial_number,
                'purchase_date' => $data['purchase_date'] ?? $equipment->purchase_date,
                'warranty_end' => $data['warranty_end'] ?? $equipment->warranty_end,
                'location' => $data['location'] ?? $equipment->location,
                'description' => $data['description'] ?? $equipment->description,
                'condition_notes' => $data['condition_notes'] ?? $equipment->condition_notes,
                'image_path' => $data['image_path'] ?? $equipment->image_path,
                'image_uploaded_by' => $data['image_uploaded_by'] ?? $equipment->image_uploaded_by,
                'image_uploaded_at' => $data['image_uploaded_at'] ?? $equipment->image_uploaded_at,
                'image_deleted_by' => $data['image_deleted_by'] ?? $equipment->image_deleted_by,
                'image_deleted_at' => $data['image_deleted_at'] ?? $equipment->image_deleted_at
            ]);

            return [
                'success' => true,
                'message' => 'Equipment berhasil diperbarui',
                'data' => $equipment->load(['type', 'status'])
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function deleteEquipment($id): array{
        try {
            $equipment = Equipment::find($id);
            if (!$equipment) {
                return [
                    'success' => false,
                    'message' => 'Equipment tidak ditemukan'
                ];
            }

            // Delete QR code if exists
            if ($equipment->qr_code_path) {
                Storage::delete($equipment->qr_code_path);
            }

            if ($equipment->image_path) {
                Storage::disk('public')->delete($equipment->image_path);
            }

            $equipment->delete();
            return [
                'success' => true,
                'message' => 'Equipment berhasil dihapus'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function generateQRCode($id): array{
        try {
            $equipment = Equipment::find($id);
            if (!$equipment) {
                return [
                    'success' => false,
                    'message' => 'Equipment tidak ditemukan'
                ];
            }

            // Delete old QR code if exists
            if ($equipment->qr_code_path) {
                Storage::delete($equipment->qr_code_path);
            }

            // Generate QR code with equipment code and id
            $qrData = json_encode([
                'id' => $equipment->id,
                'code' => $equipment->code,
                'name' => $equipment->name
            ]);

            $fileName = 'qr-codes/' . $equipment->code . '.png';
            $filePath = storage_path('app/public/' . $fileName);

            // Create directory if not exists
            if (!file_exists(dirname($filePath))) {
                mkdir(dirname($filePath), 0755, true);
            }

            // Generate QR code using Endroid
            $qrCode = new QrCode($qrData);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // Save to file
            $result->saveToFile($filePath);
            $equipment->update(['qr_code_path' => $fileName]);
            return [
                'success' => true,
                'message' => 'QR Code berhasil dibuat',
                'data' => [
                    'equipment_id' => $equipment->id,
                    'qr_code_url' => Storage::url($fileName)
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function getStatusSummary(): array{
        try {
            $summary = DB::select('CALL sp_get_equipment_status_summary()');

            return $summary;
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
}
