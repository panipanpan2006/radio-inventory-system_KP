<?php

namespace App\Services;

use App\Models\ReturnTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
            $status = null;

            // Call stored procedure untuk return single equipment
            DB::statement('CALL sp_return_equipment(?, ?, ?, ?, ?, @transaction_code, @status)', [
                $data['borrowing_transaction_id'],
                $data['receiver_officer_id'],
                $data['equipment_id'],
                $data['condition'],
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

            // Fetch the return transaction data
            try {
                $transaction = ReturnTransaction::with([
                    'borrowingTransaction.borrower',
                    'receiverOfficer',
                    'details.equipment'
                ])->where('transaction_code', $transactionCode)->first();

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
}
