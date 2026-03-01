<?php

namespace App\Services;

use App\Models\BorrowingTransaction;
use App\Models\Equipment;
use App\Models\EquipmentStatus;
use App\Models\ReturnTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\ReturnIssueMail;

class ReturnService{
    public function returnEquipment(array $data): array{
        try {
            // Validate required fields
            if (empty($data['borrowing_transaction_id']) || empty($data['equipment_id']) ||
                empty($data['receiver_officer_id']) || empty($data['condition'])) {
                return [
                    'success' => false,
                    'message' => 'Field yang diperlukan: borrowing_transaction_id, equipment_id, receiver_officer_id, condition'
                ];
            }

            $transactionCode = null;

            $originalCondition = $this->normalizeCondition($data['condition']);
            if ($originalCondition === null) {
                return [
                    'success' => false,
                    'message' => 'Kondisi alat tidak valid'
                ];
            }

            $transferLocation = isset($data['transfer_location']) ? trim((string) $data['transfer_location']) : null;
            if ($transferLocation === '') {
                $transferLocation = null;
            }

            if ($originalCondition === 'not_returned' && (empty($data['transfer_to_user_id']) || empty($transferLocation))) {
                return [
                    'success' => false,
                    'message' => 'Kondisi Belum Dikembalikan wajib mengisi Perpindahan Alat dan Lokasi'
                ];
            }

            $data['transfer_location'] = $transferLocation;

            $alreadyReturned = ReturnTransaction::where('borrowing_transaction_id', $data['borrowing_transaction_id'])
                ->whereHas('details', function ($q) use ($data) {
                    $q->where('equipment_id', $data['equipment_id'])
                        ->where('returned_condition', '!=', 'not_returned');
                })
                ->exists();
            if ($alreadyReturned) {
                return [
                    'success' => false,
                    'message' => 'Alat sudah dikembalikan untuk transaksi ini'
                ];
            }

            $procedureCondition = match ($originalCondition) {
                'damaged' => 'damaged',
                'lost' => 'lost',
                default => 'good',
            };

            // Call stored procedure untuk return single equipment
            DB::statement('CALL sp_return_equipment(?, ?, ?, ?, ?, @transaction_code, @status)', [
                $data['borrowing_transaction_id'],
                $data['receiver_officer_id'],
                $data['equipment_id'],
                $procedureCondition,
                $data['damage_description'] ?? null
            ]);

            $result = DB::select('SELECT @transaction_code as transaction_code, @status as status');

            if (empty($result) || !isset($result[0])) {
                return [
                    'success' => false,
                    'message' => 'Stored procedure tidak mengembalikan hasil'
                ];
            }

            if ($result[0]->status !== 'SUCCESS') {
                return [
                    'success' => false,
                    'message' => 'Kesalahan dari stored procedure: ' . $result[0]->status
                ];
            }

            $transactionCode = $result[0]->transaction_code;

            $damagePhotoPath = null;
            if (!empty($data['damage_photo'])) {
                if (is_array($data['damage_photo'])) {
                    $paths = [];
                    foreach ($data['damage_photo'] as $photo) {
                        if ($photo instanceof \Illuminate\Http\UploadedFile) {
                            $paths[] = $photo->store('return-damage-photos', 'public');
                        }
                    }
                    $damagePhotoPath = !empty($paths) ? $paths : null;
                } elseif ($data['damage_photo'] instanceof \Illuminate\Http\UploadedFile) {
                    $damagePhotoPath = $data['damage_photo']->store('return-damage-photos', 'public');
                }
            }
            $lostFormPath = null;
            if (!empty($data['lost_form_scan']) && $data['lost_form_scan'] instanceof \Illuminate\Http\UploadedFile) {
                $lostFormPath = $data['lost_form_scan']->store('return-lost-forms', 'public');
            }

            // Fetch the return transaction data
            try {
                $transaction = ReturnTransaction::with([
                    'borrowingTransaction.borrower',
                    'receiverOfficer',
                    'details.equipment'
                ])->where('transaction_code', $transactionCode)->first();

                if ($transaction) {
                    if (empty($transaction->return_time)) {
                        $transaction->update([
                            'return_time' => now()->format('H:i:s')
                        ]);
                    }
                    $detail = ($transaction->details ?? collect())
                        ->firstWhere('equipment_id', $data['equipment_id']);
                    if ($detail) {
                        $detail->update([
                            'damage_photo_path' => is_array($damagePhotoPath)
                                ? json_encode($damagePhotoPath)
                                : $damagePhotoPath,
                            'lost_form_path' => $lostFormPath,
                            'returned_condition' => $originalCondition,
                            'damage_description' => $data['damage_description'] ?? $detail->damage_description,
                            'is_damaged' => $originalCondition === 'damaged',
                            'transferred_to_user_id' => $originalCondition === 'not_returned'
                                ? ($data['transfer_to_user_id'] ?? null)
                                : null,
                            'transfer_location' => $originalCondition === 'not_returned'
                                ? $transferLocation
                                : null,
                        ]);
                    }

                    $this->syncEquipmentState((int) $data['equipment_id'], $originalCondition, $data);

                    if ($originalCondition === 'not_returned') {
                        BorrowingTransaction::where('id', $data['borrowing_transaction_id'])
                            ->update(['status' => 'borrowed']);
                    }

                    if (in_array($originalCondition, ['damaged', 'lost'], true)) {
                        $this->notifyManager($transaction, $detail, $originalCondition, $damagePhotoPath, $lostFormPath);
                    }
                }

                if ($transaction) {
                    return [
                        'success' => true,
                        'message' => 'Pengembalian berhasil',
                        'data' => $transaction
                    ];
                } else {
                    // Transaction was created but fetch failed - verify it exists
                    $exists = ReturnTransaction::where('transaction_code', $transactionCode)->exists();
                    if ($exists) {
                        return [
                            'success' => true,
                            'message' => 'Pengembalian berhasil',
                            'data' => [
                                'transaction_code' => $transactionCode,
                                'borrowing_transaction_id' => $data['borrowing_transaction_id'],
                                'equipment_id' => $data['equipment_id'],
                                'condition' => $data['condition'],
                                'damage_photo_path' => is_array($damagePhotoPath)
                                    ? json_encode($damagePhotoPath)
                                    : $damagePhotoPath,
                                'lost_form_path' => $lostFormPath,
                                'note' => 'Data tersimpan di database'
                            ]
                        ];
                    }

                    return [
                        'success' => false,
                        'message' => 'Pengembalian tidak ditemukan setelah disimpan'
                    ];
                }
            } catch (\Exception $fetchError) {
                // Even if fetch fails, check if data was created
                $exists = ReturnTransaction::where('transaction_code', $transactionCode)->exists();
                if ($exists) {
                    return [
                        'success' => true,
                        'message' => 'Pengembalian berhasil',
                        'data' => [
                            'transaction_code' => $transactionCode,
                            'borrowing_transaction_id' => $data['borrowing_transaction_id'],
                            'equipment_id' => $data['equipment_id'],
                            'condition' => $data['condition'],
                            'damage_photo_path' => is_array($damagePhotoPath)
                                ? json_encode($damagePhotoPath)
                                : $damagePhotoPath,
                            'lost_form_path' => $lostFormPath,
                            'note' => 'Data tersimpan di database (detail fetch gagal)'
                        ]
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'Kesalahan saat mengambil data pengembalian: ' . $fetchError->getMessage()
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function getAllReturns(array $filters = []){
        $query = ReturnTransaction::with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment'
        ]);

        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('return_date', [$filters['start_date'], $filters['end_date']]);
        }

        return $query->latest('return_date')->paginate($filters['per_page'] ?? 15);
    }

    public function getReturnById($id){
        return ReturnTransaction::with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment'
        ])->find($id);
    }

    private function normalizeCondition(?string $condition): ?string
    {
        return match ($condition) {
            'returned', 'damaged', 'lost', 'not_returned' => $condition,
            'good' => 'returned',
            'other' => 'not_returned',
            default => null,
        };
    }

    private function syncEquipmentState(int $equipmentId, string $condition, array $payload): void
    {
        $equipment = Equipment::find($equipmentId);
        if (!$equipment) {
            return;
        }

        $statusName = match ($condition) {
            'returned' => 'Available',
            'damaged' => 'Damaged',
            'lost' => 'Lost',
            'not_returned' => 'Borrowed',
            default => 'Available',
        };

        $statusId = EquipmentStatus::where('status_name', $statusName)->value('id');

        $conditionLabel = match ($condition) {
            'returned' => 'Dikembalikan',
            'damaged' => 'Rusak',
            'lost' => 'Hilang',
            'not_returned' => 'Belum Dikembalikan',
            default => null,
        };

        $updateData = [
            'condition_notes' => $conditionLabel,
        ];

        if ($statusId) {
            $updateData['status_id'] = $statusId;
        }

        $transferLocation = isset($payload['transfer_location'])
            ? trim((string) $payload['transfer_location'])
            : null;

        if ($condition === 'not_returned' && !empty($transferLocation)) {
            $updateData['location'] = $transferLocation;
        }

        $equipment->update($updateData);
    }

    private function notifyManager($transaction, $detail, string $condition, $damagePhotoPath, $lostFormPath): void
    {
        try {
            $managers = User::with('role')
                ->whereHas('role', function ($q) {
                    $q->where('name', 'Manager');
                })
                ->where('is_active', true)
                ->get();

            if ($managers->isEmpty() || !$detail) {
                return;
            }

            $emails = $managers->pluck('email')->filter()->all();
            if (empty($emails)) {
                return;
            }

            Mail::to($emails)->send(new ReturnIssueMail([
                'condition' => $condition,
                'transaction' => $transaction,
                'detail' => $detail,
                'damage_photo_path' => $damagePhotoPath,
                'lost_form_path' => $lostFormPath
            ]));
        } catch (\Exception $e) {
            // Silently fail to avoid breaking return flow
        }
    }
}
