<?php

namespace App\Services;

use App\Models\BorrowingTransaction;
use App\Models\Equipment;
use App\Models\EquipmentStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingService{
    public function borrowEquipment(array $data): array{
        // Validate inputs BEFORE transaction
        try {
            // Ensure equipment_ids exists and is array
            if (empty($data['equipment_ids']) || !is_array($data['equipment_ids'])) {
                return [
                    'success' => false,
                    'message' => 'Equipment IDs harus berupa array dan tidak boleh kosong'
                ];
            }

            $borrowerId = $data['borrower_id'] ?? Auth::id();
            $officerId = $data['officer_id'] ?? Auth::id();

            // Verify borrower and officer exist
            $borrower = \App\Models\User::find($borrowerId);
            $officer = \App\Models\User::find($officerId);

            if (!$borrower) {
                return [
                    'success' => false,
                    'message' => 'Peminjam dengan ID ' . $borrowerId . ' tidak ditemukan'
                ];
            }

            if (!$officer) {
                return [
                    'success' => false,
                    'message' => 'Petugas dengan ID ' . $officerId . ' tidak ditemukan'
                ];
            }

            // Check all equipment exist
            $existingEquipment = Equipment::whereIn('id', $data['equipment_ids'])->count();
            if ($existingEquipment !== count($data['equipment_ids'])) {
                return [
                    'success' => false,
                    'message' => 'Salah satu atau lebih equipment tidak ditemukan'
                ];
            }
        } catch (\Exception $validationError) {
            return [
                'success' => false,
                'message' => 'Kesalahan validasi: ' . $validationError->getMessage()
            ];
        }

        // Call stored procedure (it has its own transaction management internally)
        try {
            $equipmentIds = implode(',', $data['equipment_ids']);

            // Call stored procedure untuk create borrowing
            // NOTE: SP handles its own START TRANSACTION and COMMIT internally
            DB::statement('CALL sp_borrow_equipment(?, ?, ?, ?, @transaction_code, @status)', [
                $borrowerId,
                $officerId,
                $equipmentIds,
                $data['notes'] ?? null
            ]);

            // Check result dari stored procedure
            $result = DB::select('SELECT @transaction_code as transaction_code, @status as status');

            if (empty($result) || !isset($result[0])) {
                return [
                    'success' => false,
                    'message' => 'Stored procedure tidak mengembalikan hasil'
                ];
            }

            $spStatus = $result[0]->status;
            $transactionCode = $result[0]->transaction_code;

            // Check if SP execution was successful
            if ($spStatus !== 'SUCCESS') {
                return [
                    'success' => false,
                    'message' => 'Kesalahan dari stored procedure: ' . $spStatus
                ];
            }

            // Fetch transaction data (data should already exist from SP)
            try {
                $transaction = BorrowingTransaction::with([
                    'borrower',
                    'officer',
                    'details.equipment.status',
                    'details.equipment.type'
                ])
                ->where('transaction_code', $transactionCode)
                ->first();

                if ($transaction) {
                    if (empty($transaction->borrow_time)) {
                        $transaction->update([
                            'borrow_time' => now()->format('H:i:s')
                        ]);
                    }
                    return [
                        'success' => true,
                        'message' => 'Peminjaman berhasil',
                        'data' => $transaction
                    ];
                } else {
                    // SP executed successfully but query returned no result
                    // This shouldn't happen, but verify data exists in DB
                    $exists = BorrowingTransaction::where('transaction_code', $transactionCode)->exists();

                    if ($exists) {
                        // Data exists - just couldn't fetch with relations
                        return [
                            'success' => true,
                            'message' => 'Peminjaman berhasil',
                            'data' => [
                                'transaction_code' => $transactionCode,
                                'status' => 'borrowed',
                                'note' => 'Data berhasil disimpan di database'
                            ]
                        ];
                    } else {
                        return [
                            'success' => false,
                            'message' => 'Peminjaman tidak ditemukan setelah disimpan'
                        ];
                    }
                }
            } catch (\Exception $fetchError) {
                // Even if fetch with relations fails, check if basic data exists
                $exists = BorrowingTransaction::where('transaction_code', $transactionCode)->exists();

                if ($exists) {
                    return [
                        'success' => true,
                        'message' => 'Peminjaman berhasil',
                        'data' => [
                            'transaction_code' => $transactionCode,
                            'status' => 'borrowed',
                            'note' => 'Data tersimpan (detail fetch gagal)'
                        ]
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'Kesalahan saat mengambil data peminjaman: ' . $fetchError->getMessage()
                ];
            }

        } catch (\Exception $e) {
            // Catch any database/SP errors
            // Since SP commits its own transaction, we only check if data was saved

            $errorMessage = $e->getMessage();

            // Check if data was actually created despite the error
            // This can happen if SP commits but then throws an error
            $recentBorrowing = BorrowingTransaction::where('borrower_id', $borrowerId)
                ->where('officer_id', $officerId)
                ->latest('created_at')
                ->first();

            if ($recentBorrowing && $recentBorrowing->created_at->diffInSeconds() < 5) {
                // Borrowing was created in the last 5 seconds - likely our transaction
                return [
                    'success' => true,
                    'message' => 'Peminjaman berhasil (despite fetch error)',
                    'data' => [
                        'transaction_code' => $recentBorrowing->transaction_code,
                        'id' => $recentBorrowing->id,
                        'status' => 'borrowed',
                        'note' => 'Data tersimpan di database'
                    ]
                ];
            }

            return [
                'success' => false,
                'message' => 'Kesalahan: ' . $errorMessage
            ];
        }
    }

    public function getAllBorrowings(array $filters = []){
        $query = BorrowingTransaction::with(['borrower', 'officer', 'details.equipment']);
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        return $query->latest('borrow_date')->paginate($filters['per_page'] ?? 15);
    }

    public function getBorrowingById($id){
        return BorrowingTransaction::with(['borrower', 'officer', 'details.equipment', 'returnTransaction.details'])
            ->find($id);
    }

    public function getActiveBorrowings(){
        return BorrowingTransaction::with(['borrower', 'officer', 'details.equipment'])
            ->where('status', 'borrowed')
            ->latest('borrow_date')
            ->get();
    }

    public function getActiveBorrowingsByUser($userId){
        $borrowedStatusId = EquipmentStatus::where('status_name', 'Borrowed')->value('id') ?? 2;

        $rows = Equipment::with([
                'type',
                'borrowingDetails.transaction.borrower',
                'borrowingDetails.transaction.officer',
                'returnDetails.returnTransaction',
                'returnDetails.transferredToUser',
            ])
            ->where('status_id', $borrowedStatusId)
            ->get()
            ->map(function ($equipment) {
                $latestBorrowDetail = ($equipment->borrowingDetails ?? collect())
                    ->sortByDesc('transaction_id')
                    ->first();

                $borrowingTx = $latestBorrowDetail?->transaction;
                if (!$borrowingTx) {
                    return null;
                }

                $latestReturnDetail = ($equipment->returnDetails ?? collect())
                    ->sortByDesc('return_transaction_id')
                    ->first();

                $currentHolderId = (int) ($borrowingTx->borrower_id ?? 0);
                $currentHolderName = $borrowingTx->borrower?->name ?? '-';
                $activityDate = $borrowingTx->borrow_date?->toDateString();
                $activityTime = !empty($borrowingTx->borrow_time)
                    ? substr((string) $borrowingTx->borrow_time, 0, 8)
                    : null;
                $isTransferResult = false;
                $transferFromName = null;

                if ($latestReturnDetail && strtolower((string) $latestReturnDetail->returned_condition) === 'not_returned') {
                    $isTransferResult = true;
                    $transferFromName = $borrowingTx->borrower?->name;
                    $transferUser = $latestReturnDetail->transferredToUser;
                    if ($transferUser) {
                        $currentHolderId = (int) $transferUser->id;
                        $currentHolderName = $transferUser->name ?? '-';
                    }

                    $returnTx = $latestReturnDetail->returnTransaction;
                    if ($returnTx) {
                        $activityDate = $returnTx->return_date?->toDateString() ?: $activityDate;
                        $activityTime = !empty($returnTx->return_time)
                            ? substr((string) $returnTx->return_time, 0, 8)
                            : $activityTime;
                    }
                }

                $activityTimestamp = null;
                if (!empty($activityDate)) {
                    try {
                        $activityTimestamp = Carbon::createFromFormat(
                            'Y-m-d H:i:s',
                            $activityDate . ' ' . ($activityTime ?: '00:00:00'),
                            'Asia/Jakarta'
                        )->toIso8601String();
                    } catch (\Throwable $e) {
                        $activityTimestamp = null;
                    }
                }

                return [
                    'equipment_id' => $equipment->id,
                    'equipment_code' => $equipment->code,
                    'equipment_name' => $equipment->name,
                    'equipment_type' => $equipment->type?->name,
                    'location' => $equipment->location,
                    'borrowing_transaction_id' => $borrowingTx->id,
                    'borrowing_transaction_code' => $borrowingTx->transaction_code,
                    'is_transfer_result' => $isTransferResult,
                    'transfer_from_name' => $transferFromName,
                    'officer' => [
                        'id' => $borrowingTx->officer?->id,
                        'name' => $borrowingTx->officer?->name,
                    ],
                    'borrow_date' => $activityDate,
                    'borrow_time' => $activityTime,
                    'holder_user_id' => $currentHolderId,
                    'holder_name' => $currentHolderName,
                    'activity_at' => $activityTimestamp,
                ];
            })
            ->filter(fn($item) => !empty($item) && (int) ($item['holder_user_id'] ?? 0) === (int) $userId)
            ->sortByDesc(fn($item) => $item['activity_at'] ?? '')
            ->values()
            ->map(function ($item) {
                unset($item['holder_user_id'], $item['activity_at']);
                return $item;
            })
            ->toArray();

        return $rows;
    }

    public function getUserBorrowings($userId){
        return BorrowingTransaction::with(['officer', 'details.equipment', 'returnTransaction'])
            ->where('borrower_id', $userId)
            ->latest('borrow_date')
            ->paginate(15);
    }
}
