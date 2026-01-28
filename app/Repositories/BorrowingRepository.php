<?php

namespace App\Repositories;

use App\Models\BorrowingTransaction;
use Illuminate\Support\Facades\DB;

class BorrowingRepository{
    protected $model;
    public function __construct(BorrowingTransaction $model){
        $this->model = $model;
    }

    public function all(array $filters = []){
        $query = $this->model->with(['borrower', 'officer', 'details.equipment']);
        // Filter by status
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by borrower
        if (isset($filters['borrower_id'])) {
            $query->where('borrower_id', $filters['borrower_id']);
        }

        // Filter by date range
        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('borrow_date', [
                $filters['start_date'],
                $filters['end_date']
            ]);
        }

        // Search by transaction code
        if (isset($filters['search'])) {
            $query->where('transaction_code', 'like', "%{$filters['search']}%");
        }
        return $query->latest('borrow_date')->paginate($filters['per_page'] ?? 15);
    }

    public function find($id){
        return $this->model->with([
            'borrower.role',
            'officer.role',
            'details.equipment.type',
            'details.equipment.status',
            'returnTransaction.details'
        ])->find($id);
    }

    public function findByCode($code){
        return $this->model->with([
            'borrower',
            'officer',
            'details.equipment'
        ])->where('transaction_code', $code)->first();
    }

    public function getActive(){
        return $this->model->with(['borrower', 'officer', 'details.equipment'])
            ->where('status', 'borrowed')
            ->latest('borrow_date')
            ->get();
    }

    public function getByUser($userId){
        return $this->model->with([
            'officer',
            'details.equipment',
            'returnTransaction'
        ])
        ->where('borrower_id', $userId)
        ->latest('borrow_date')
        ->paginate(15);
    }

    public function getUserActivity($userId, $startDate = null, $endDate = null){
        $results = DB::select('CALL sp_get_user_activity_summary(?, ?, ?)', [
            $userId,
            $startDate,
            $endDate
        ]);
        return $results;
    }
}
