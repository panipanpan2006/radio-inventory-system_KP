<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\BorrowingTransaction;
use App\Models\ReturnTransaction;
use App\Models\BorrowingDetail;
use App\Models\ReturnDetail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardService{
    public function getDashboardData(): array{
        $summary = $this->getSummary();
        $workerSummary = null;
        $workerTodayBorrowings = [];
        $officerSummary = null;
        $officerTodayStatus = [];
        $user = Auth::user();
        if ($user && $user->role?->name === 'Pekerja') {
            $workerSummary = $this->getWorkerSummary($user->id);
            $workerTodayBorrowings = $this->getWorkerTodayBorrowings($user->id);
        }
        if ($user && $user->role?->name === 'Petugas') {
            $officerSummary = $this->getOfficerSummary($user->id);
            $officerTodayStatus = $this->getOfficerTodayEquipmentStatus($user->id);
        }
        $lastAccessAt = null;
        $lastAdminAccessAt = null;
        $hasLastActivity = Schema::hasColumn('users', 'last_activity');

        if ($hasLastActivity) {
            $latestActivity = User::whereNotNull('last_activity')->max('last_activity');
            $lastAccessAt = !empty($latestActivity)
                ? Carbon::createFromTimestamp((int) $latestActivity)->toIso8601String()
                : null;

            $latestAdminActivity = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))
                ->whereNotNull('last_activity')
                ->max('last_activity');
            $lastAdminAccessAt = !empty($latestAdminActivity)
                ? Carbon::createFromTimestamp((int) $latestAdminActivity)->toIso8601String()
                : null;
        }

        if (!$lastAccessAt) {
            $latestUpdated = User::latest('updated_at')->value('updated_at');
            $lastAccessAt = $latestUpdated ? $latestUpdated->toIso8601String() : null;
        }

        if (!$lastAdminAccessAt) {
            $latestAdminUpdated = User::whereHas('role', fn($q) => $q->where('name', 'Admin'))
                ->latest('updated_at')
                ->value('updated_at');
            $lastAdminAccessAt = $latestAdminUpdated ? $latestAdminUpdated->toIso8601String() : null;
        }

        $activeWorkerBorrowers = BorrowingTransaction::where('status', 'borrowed')
            ->whereHas('borrower.role', fn($q) => $q->where('name', 'Pekerja'))
            ->distinct('borrower_id')
            ->count('borrower_id');

        $activeOfficersOnline = 0;
        if ($hasLastActivity) {
            $cutoff = Carbon::now()->subMinutes(15)->timestamp;
            $activeOfficersOnline = User::whereHas('role', fn($q) => $q->where('name', 'Petugas'))
                ->whereNotNull('last_activity')
                ->where('last_activity', '>=', $cutoff)
                ->count();
        } else {
            $activeOfficersOnline = User::whereHas('role', fn($q) => $q->where('name', 'Petugas'))
                ->where('is_active', true)
                ->count();
        }

        return [
            'users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'active_worker_borrowers' => $activeWorkerBorrowers,
            'active_officers_online' => $activeOfficersOnline,
            'equipment_types' => \App\Models\EquipmentType::count(),
            'active_borrowings' => BorrowingTransaction::where('status', 'borrowed')->count(),
            'last_access_at' => $lastAccessAt,
            'reports_count' => BorrowingTransaction::count() + ReturnTransaction::count(),
            'recent_borrowings' => $this->getRecentBorrowings(),
            'today_borrowings' => $this->getTodayBorrowings(),
            'summary' => $summary,
            'recent_returns' => $this->getRecentReturns(),
            'equipment_status' => $this->getEquipmentStatus(),
            'damaged_equipment' => $summary['damaged_equipment'] ?? 0,
            'maintenance_equipment' => $summary['maintenance_equipment'] ?? 0,
            'lost_equipment' => $summary['lost_equipment'] ?? 0,
            'last_admin_access_at' => $lastAdminAccessAt,
            'worker_summary' => $workerSummary,
            'worker_today_borrowings' => $workerTodayBorrowings,
            'officer_summary' => $officerSummary,
            'officer_today_status' => $officerTodayStatus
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
            'lost_equipment' => Equipment::where('status_id', 4)->count(),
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

    private function getTodayBorrowings($limit = 10): array
    {
        $today = Carbon::today();
        $borrowings = BorrowingTransaction::with(['borrower', 'details.equipment'])
            ->whereDate('borrow_date', $today)
            ->latest('borrow_date')
            ->get()
            ->map(function ($transaction) {
                $codes = ($transaction->details ?? collect())
                    ->map(fn($detail) => $detail->equipment?->code)
                    ->filter()
                    ->values();

                $visibleCodes = $this->formatVisibleCodes($codes);
                $activityAt = $this->buildActivityAt($transaction->borrow_date, $transaction->borrow_time);

                return [
                    'equipment_codes' => $visibleCodes ?: '-',
                    'borrower_name' => $transaction->borrower?->name ?? '-',
                    'borrow_date' => $transaction->borrow_date?->toIso8601String(),
                    'borrow_time' => $transaction->borrow_time,
                    'equipment_condition' => 'borrowed',
                    'activity_at' => $activityAt?->toIso8601String()
                ];
            });

        $returns = ReturnTransaction::with([
                'borrowingTransaction.borrower',
                'details.equipment',
                'details.transferredToUser'
            ])
            ->whereDate('return_date', $today)
            ->latest('return_date')
            ->get()
            ->flatMap(fn($returnTx) => $this->buildReturnRows($returnTx));

        return $borrowings
            ->concat($returns)
            ->sortByDesc(function ($row) {
                return $row['activity_at'] ?? '';
            })
            ->take($limit)
            ->values()
            ->map(function ($row) {
                unset($row['activity_at']);
                return $row;
            })
            ->toArray();
    }

    private function getRecentReturns($limit = 5): array{
        return ReturnTransaction::with([
                'borrowingTransaction.borrower.role',
                'receiverOfficer',
                'details.equipment.type'
            ])
            ->whereHas('borrowingTransaction.borrower.role', function ($q) {
                $q->where('name', 'Pekerja');
            })
            ->latest('return_date')
            ->limit($limit)
            ->get()
            ->map(function ($tx) {
                $details = $tx->details ?? collect();
                $codes = $details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ');
                $types = $details->map(fn($d) => $d->equipment?->type?->name)->filter()->implode(', ');
                $conditions = $details->map(fn($d) => $d->returned_condition)->filter()->implode(', ');

                return [
                    'borrower_name' => $tx->borrowingTransaction?->borrower?->name ?? '-',
                    'equipment_codes' => $codes ?: '-',
                    'equipment_types' => $types ?: '-',
                    'equipment_conditions' => $conditions ?: '-',
                    'return_date' => $tx->return_date
                ];
            })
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

    private function getWorkerSummary(int $userId): array
    {
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        $currentBorrowedCount = BorrowingDetail::whereHas('transaction', function ($q) use ($userId) {
            $q->where('borrower_id', $userId)->where('status', 'borrowed');
        })->count();

        $monthlyBorrowings = BorrowingTransaction::where('borrower_id', $userId)
            ->whereBetween('borrow_date', [$startMonth, $endMonth])
            ->count();

        $damageCount = ReturnDetail::where('is_damaged', true)
            ->whereHas('returnTransaction.borrowingTransaction', function ($q) use ($userId) {
                $q->where('borrower_id', $userId);
            })
            ->count();

        return [
            'current_borrowed_count' => $currentBorrowedCount,
            'monthly_borrowings' => $monthlyBorrowings,
            'damage_count' => $damageCount
        ];
    }

    private function getWorkerTodayBorrowings(int $userId): array
    {
        $transactions = BorrowingTransaction::with(['details.equipment.type'])
            ->where('borrower_id', $userId)
            ->where('status', 'borrowed')
            ->latest('borrow_date')
            ->get();

        return $transactions->flatMap(function ($tx) {
            return ($tx->details ?? collect())->map(function ($detail) use ($tx) {
                return [
                    'equipment_code' => $detail->equipment?->code,
                    'equipment_type' => $detail->equipment?->type?->name,
                    'borrow_date' => $tx->borrow_date?->toIso8601String(),
                    'borrow_time' => $tx->borrow_time,
                    'status' => 'borrowed'
                ];
            });
        })->values()->toArray();
    }

    public function getCurrentUserActivitySummary($userId): array{
        try {
            $result = DB::select('CALL sp_get_user_activity_summary(?, NULL, NULL)', [$userId]);
            return $result ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getOfficerSummary(int $officerId): array
    {
        $today = Carbon::today();

        $borrowingsToday = BorrowingTransaction::where('officer_id', $officerId)
            ->whereDate('borrow_date', $today)
            ->count();

        $returnsToday = ReturnTransaction::where('receiver_officer_id', $officerId)
            ->whereDate('return_date', $today)
            ->count();

        return [
            'borrowings_today' => $borrowingsToday,
            'returns_today' => $returnsToday,
            'available_equipment' => Equipment::where('status_id', 1)->count(),
            'damaged_equipment' => Equipment::where('status_id', 3)->count(),
            'borrowed_equipment' => Equipment::where('status_id', 2)->count()
        ];
    }

    private function getOfficerTodayEquipmentStatus(int $officerId): array
    {
        $today = Carbon::today();

        $borrowings = BorrowingTransaction::with(['details.equipment', 'borrower'])
            ->where('officer_id', $officerId)
            ->whereDate('borrow_date', $today)
            ->latest('borrow_date')
            ->get()
            ->map(function ($tx) {
                $codes = ($tx->details ?? collect())
                    ->map(fn($detail) => $detail->equipment?->code)
                    ->filter()
                    ->values();

                $visibleCodes = $codes->take(4)->implode(', ');
                if ($codes->count() > 4) {
                    $visibleCodes .= ' +';
                }

                $datePart = $tx->borrow_date?->toDateString();
                $timePart = $tx->borrow_time ?: '00:00:00';
                $activityAt = $datePart
                    ? Carbon::createFromFormat('Y-m-d H:i:s', "{$datePart} {$timePart}", 'Asia/Jakarta')
                    : null;

                return [
                    'equipment_codes' => $visibleCodes ?: '-',
                    'borrower_name' => $tx->borrower?->name ?? '-',
                    'borrow_date' => $tx->borrow_date?->toIso8601String(),
                    'borrow_time' => $tx->borrow_time,
                    'equipment_condition' => 'borrowed',
                    'activity_at' => $activityAt?->toIso8601String(),
                ];
            });

        $returns = ReturnTransaction::with([
                'borrowingTransaction.borrower',
                'details.equipment',
                'details.transferredToUser'
            ])
            ->where('receiver_officer_id', $officerId)
            ->whereDate('return_date', $today)
            ->latest('return_date')
            ->get()
            ->flatMap(fn($returnTx) => $this->buildReturnRows($returnTx));

        return $borrowings
            ->concat($returns)
            ->sortByDesc(function ($row) {
                return $row['activity_at'] ?? '';
            })
            ->take(10)
            ->values()
            ->map(function ($row) {
                unset($row['activity_at']);
                return $row;
            })
            ->toArray();
    }

    private function resolveReturnCondition(ReturnTransaction $returnTx): string
    {
        $details = $returnTx->details ?? collect();
        $conditions = $details
            ->map(fn($detail) => strtolower((string) ($detail->returned_condition ?? '')))
            ->filter();

        if ($conditions->contains('lost')) {
            return 'lost';
        }

        if ($conditions->contains('damaged') || $details->contains(fn($detail) => (bool) ($detail->is_damaged ?? false))) {
            return 'damaged';
        }

        return 'returned';
    }

    private function buildReturnRows(ReturnTransaction $returnTx)
    {
        $rows = collect();
        $details = $returnTx->details ?? collect();
        $activityAt = $this->buildActivityAt($returnTx->return_date, $returnTx->return_time);
        $activityAtIso = $activityAt?->toIso8601String();

        $returnedDetails = $details
            ->filter(fn($detail) => strtolower((string) ($detail->returned_condition ?? '')) !== 'not_returned')
            ->values();

        if ($returnedDetails->isNotEmpty()) {
            $codes = $returnedDetails
                ->map(fn($detail) => $detail->equipment?->code)
                ->filter()
                ->values();

            $rows->push([
                'equipment_codes' => $this->formatVisibleCodes($codes) ?: '-',
                'borrower_name' => $returnTx->borrowingTransaction?->borrower?->name ?? '-',
                'borrow_date' => $returnTx->return_date?->toIso8601String(),
                'borrow_time' => $returnTx->return_time,
                'equipment_condition' => $this->resolveReturnCondition($returnTx),
                'activity_at' => $activityAtIso,
            ]);
        }

        $transferGroups = $details
            ->filter(fn($detail) => strtolower((string) ($detail->returned_condition ?? '')) === 'not_returned')
            ->groupBy(fn($detail) => (string) ($detail->transferred_to_user_id ?? '0'));

        foreach ($transferGroups as $group) {
            $codes = $group
                ->map(fn($detail) => $detail->equipment?->code)
                ->filter()
                ->values();

            if ($codes->isEmpty()) {
                continue;
            }

            $newBorrowerName = $group->first()?->transferredToUser?->name ?? '-';

            $rows->push([
                'equipment_codes' => $this->formatVisibleCodes($codes) ?: '-',
                'borrower_name' => $newBorrowerName,
                'borrow_date' => $returnTx->return_date?->toIso8601String(),
                'borrow_time' => $returnTx->return_time,
                'equipment_condition' => 'borrowed',
                'activity_at' => $activityAtIso,
            ]);
        }

        return $rows;
    }

    private function formatVisibleCodes($codes): string
    {
        $codes = collect($codes)->filter()->values();
        $visibleCodes = $codes->take(4)->implode(', ');

        if ($codes->count() > 4) {
            $visibleCodes .= ' +';
        }

        return $visibleCodes;
    }

    private function buildActivityAt($date, $time): ?Carbon
    {
        $datePart = $date?->toDateString();
        $timePart = $time ?: '00:00:00';

        return $datePart
            ? Carbon::createFromFormat('Y-m-d H:i:s', "{$datePart} {$timePart}", 'Asia/Jakarta')
            : null;
    }
}
