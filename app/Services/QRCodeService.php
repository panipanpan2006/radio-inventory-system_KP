<?php

namespace App\Services;

use App\Models\Equipment;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class QRCodeService{
    public function generateQRCode(Equipment $equipment): array{
        try {
            // Delete old QR code if exists
            if ($equipment->qr_code_path && Storage::exists($equipment->qr_code_path)) {
                Storage::delete($equipment->qr_code_path);
            }

            // Create QR code data
            $qrData = json_encode([
                'id' => $equipment->id,
                'code' => $equipment->code,
                'name' => $equipment->name,
                'type' => $equipment->type->name ?? 'Unknown'
            ]);

            $fileName = 'qr-codes/' . str_replace('/', '-', $equipment->code) . '.png';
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

            // Update equipment
            $equipment->update(['qr_code_path' => $fileName]);
            return [
                'success' => true,
                'message' => 'QR Code berhasil dibuat',
                'data' => [
                    'equipment_id' => $equipment->id,
                    'qr_code_path' => $fileName,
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

    public function generateBulkQRCodes($equipmentIds): array{
        try {
            $results = [];
            $failed = [];
            foreach ($equipmentIds as $id) {
                $equipment = Equipment::find($id);
                if (!$equipment) {
                    $failed[] = $id;
                    continue;
                }

                $result = $this->generateQRCode($equipment);
                if ($result['success']) {
                    $results[] = $result['data'];
                } else {
                    $failed[] = $id;
                }
            }

            return [
                'success' => count($failed) === 0,
                'message' => count($results) . ' QR Code berhasil dibuat' . (count($failed) > 0 ? ', ' . count($failed) . ' gagal' : ''),
                'data' => [
                    'generated' => $results,
                    'failed' => $failed
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function getQRCodeUrl($equipment): ?string{
        if ($equipment->qr_code_path && Storage::exists($equipment->qr_code_path)) {
            return Storage::url($equipment->qr_code_path);
        }
        return null;
    }
}
