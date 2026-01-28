<?php

namespace App\Repositories;

use App\Models\ReturnTransaction;

class ReturnRepository{
    protected $model;
    public function __construct(ReturnTransaction $model){
        $this->model = $model;
    }

    public function all(array $filters = []){
        $query = $this->model->with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment'
        ]);

        // Filter by date range
        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('return_date', [
                $filters['start_date'],
                $filters['end_date']
            ]);
        }

        // Filter by borrower
        if (isset($filters['borrower_id'])) {
            $query->whereHas('borrowingTransaction', function($q) use ($filters) {
                $q->where('borrower_id', $filters['borrower_id']);
            });
        }

        // Search by transaction code
        if (isset($filters['search'])) {
            $query->where('transaction_code', 'like', "%{$filters['search']}%");
        }
        return $query->latest('return_date')->paginate($filters['per_page'] ?? 15);
    }

    public function find($id){
        return $this->model->with([
            'borrowingTransaction.borrower.role',
            'borrowingTransaction.officer',
            'receiverOfficer.role',
            'details.equipment.type',
            'details.equipment.status'
        ])->find($id);
    }

    public function findByCode($code){
        return $this->model->with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment'
        ])->where('transaction_code', $code)->first();
    }

    public function getDamagedReturns($startDate = null, $endDate = null){
        $query = $this->model->with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment'
        ])->whereHas('details', function($q) {
            $q->where('is_damaged', true);
        });

        if ($startDate && $endDate) {
            $query->whereBetween('return_date', [$startDate, $endDate]);
        }
        return $query->latest('return_date')->get();
    }
}
