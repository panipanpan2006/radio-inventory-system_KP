<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\BorrowingTransaction;
use App\Models\ReturnTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardService{
    public function getDashboardData(): array{
        $summary = $this->getSummary();
        $lastAccessAt = null;
        $currentUser = Auth::user();

        if ($currentUser) {
            $lastActivity = $currentUser->last_activity;
            if (!empty($lastActivity)) {
                $lastAccessAt = Carbon::createFromTimestamp((int) $lastActivity)->toIso8601String();
            } elseif ($currentUser->updated_at) {
                $lastAccessAt = $currentUser->updated_at->toIso8601String();
            }
        }

        return [
            'users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'equipment_types' => \App\Models\EquipmentType::count(),
            'active_borrowings' => BorrowingTransaction::where('status', 'borrowed')->count(),
            'last_access_at' => $lastAccessAt,
            'reports_count' => BorrowingTransaction::count() + ReturnTransaction::count(),
            'recent_borrowings' => $this->getRecentBorrowings(),
            'summary' => $summary,
            'recent_returns' => $this->getRecentReturns(),
            'equipment_status' => $this->getEquipmentStatus()
        ];
    }

    public function getStatistics(): array{
        return [
            'total_equipment' => Equipment::count(),
            'total_users' => User::count(),
            'total_borrowings' => BorrowingTransaction::count(),
            'active_borrowings' => BorrowingTransaction::where('status', 'borrowed')->count(),
            'total_returns' => ReturnTransaction::count(),
            'available_equipment' => Equipment::where('status_id', 1)->count(),
            'borrowed_equipment' => Equipment::where('status_id', 2)->count(),
            'equipment_damaged' => Equipment::where('status_id', 3)->count(),
            'maintenance_equipment' => Equipment::where('status_id', 5)->count()
        ];
    }

    private function getSummary(): array{
        return [
            'total_equipment' => Equipment::count(),
            'available_equipment' => Equipment::where('status_id', 1)->count(),
            'borrowed_equipment' => Equipment::where('status_id', 2)->count(),
            'damaged_equipment' => Equipment::where('status_id', 3)->count(),
            'maintenance_equipment' => Equipment::where('status_id', 5)->count(),
            'active_borrowings' => BorrowingTransaction::where('status', 'borrowed')->count(),
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count()
        ];
    }

    private function getRecentBorrowings($limit = 5): array{
        return BorrowingTransaction::with(['borrower', 'officer', 'details.equipment'])
            ->latest('borrow_date')
            ->limit($limit)
            ->get()
            ->map(function($transaction) {
                $equipmentNames = $transaction->details->map(fn($d) => $d->equipment->name)->join(', ');
                return [
                    'equipment_name' => $equipmentNames,
                    'borrower_name' => $transaction->borrower->name,
                    'officer_name' => $transaction->officer->name,
                    'status' => $transaction->status,
                    'created_at' => $transaction->borrow_date
                ];
            })
            ->toArray();
    }

    private function getRecentReturns($limit = 5): array{
        return ReturnTransaction::with(['borrowingTransaction.borrower', 'receiverOfficer', 'details.equipment'])
            ->latest('return_date')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    private function getEquipmentStatus(): array{
        try {
            $result = DB::select('CALL sp_get_equipment_status_summary()');
            return $result ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getCurrentUserActivitySummary($userId): array{
        try {
            $result = DB::select('CALL sp_get_user_activity_summary(?, NULL, NULL)', [$userId]);
            return $result ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
