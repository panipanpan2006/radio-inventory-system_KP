<?php

namespace App\Http\Controllers;

use App\Models\BorrowingTransaction;
use App\Models\ReturnDetail;
use App\Models\ReturnTransaction;
use App\Models\User;
use App\Models\Equipment;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        return view('notifications.index');
    }

    public function list(Request $request): JsonResponse
    {
        $user = Auth::user();
        $role = $user?->role?->name;
        $since = $request->query('since');

        $notifications = [];

        $push = function (array $item) use (&$notifications) {
            if (!empty($item['created_at'])) {
                $notifications[] = $item;
            }
        };

        $borrowingQuery = BorrowingTransaction::with(['borrower', 'details.equipment'])
            ->latest('borrow_date')
            ->limit(10);

        if ($role === 'Pekerja' && $user) {
            $borrowingQuery->where('borrower_id', $user->id);
        }

        $borrowings = $borrowingQuery->get();
        foreach ($borrowings as $tx) {
            $codes = $tx->details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ');
            $push([
                'type' => 'borrowing',
                'title' => 'Peminjaman Berhasil',
                'message' => "Transaksi {$tx->transaction_code} tersimpan" . ($codes ? " ({$codes})" : ''),
                'created_at' => $tx->borrow_date?->toIso8601String(),
                'icon' => 'fa-check-circle',
                'color' => 'green'
            ]);
        }

        $returnQuery = ReturnTransaction::with(['borrowingTransaction.borrower', 'borrowingTransaction.details.equipment'])
            ->latest('return_date')
            ->limit(10);

        if ($role === 'Pekerja' && $user) {
            $returnQuery->whereHas('borrowingTransaction', function ($q) use ($user) {
                $q->where('borrower_id', $user->id);
            });
        }

        $returns = $returnQuery->get();
        foreach ($returns as $tx) {
            $codes = $tx->borrowingTransaction?->details
                ? $tx->borrowingTransaction->details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ')
                : '';
            $push([
                'type' => 'return',
                'title' => 'Pengembalian Berhasil',
                'message' => "Transaksi {$tx->transaction_code} - Status alat diperbarui" . ($codes ? " ({$codes})" : ''),
                'created_at' => $tx->return_date?->toIso8601String(),
                'icon' => 'fa-undo',
                'color' => 'blue'
            ]);
        }

        $issues = ReturnDetail::with(['returnTransaction.borrowingTransaction.borrower', 'equipment'])
            ->whereIn('returned_condition', ['damaged', 'lost', 'other'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        foreach ($issues as $detail) {
            $borrowerName = $detail->returnTransaction?->borrowingTransaction?->borrower?->name ?? '-';
            $equipmentCode = $detail->equipment?->code ?? '-';
            $condition = $detail->returned_condition;
            $titleMap = [
                'damaged' => 'Alat Rusak Dilaporkan',
                'lost' => 'Alat Hilang Dilaporkan',
                'other' => 'Status Lainnya Dilaporkan'
            ];
            $push([
                'type' => 'issue',
                'title' => $titleMap[$condition] ?? 'Laporan Status Alat',
                'message' => "{$equipmentCode} - Penanggung jawab: {$borrowerName}",
                'created_at' => $detail->created_at?->toIso8601String(),
                'icon' => 'fa-triangle-exclamation',
                'color' => 'red'
            ]);
        }

        if (in_array($role, ['Admin', 'Manager', 'Petugas'], true)) {
            $overdue = BorrowingTransaction::with(['borrower', 'details.equipment'])
                ->where('status', 'borrowed')
                ->where('borrow_date', '<=', now()->subHours(10))
                ->latest('borrow_date')
                ->limit(10)
                ->get();

            foreach ($overdue as $tx) {
                $codes = $tx->details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ');
                $borrowerName = $tx->borrower?->name ?? '-';
                $push([
                    'type' => 'overdue',
                    'title' => 'Alert Alat Lama Dipinjam',
                    'message' => "{$codes} - Peminjam: {$borrowerName}",
                    'created_at' => $tx->borrow_date?->toIso8601String(),
                    'icon' => 'fa-clock',
                    'color' => 'orange'
                ]);
            }
        }

        $newEquipments = Equipment::latest('created_at')->limit(10)->get();
        foreach ($newEquipments as $eq) {
            $push([
                'type' => 'admin_update',
                'title' => 'Update dari Admin',
                'message' => "Alat baru ditambahkan: {$eq->code} - {$eq->name}",
                'created_at' => $eq->created_at?->toIso8601String(),
                'icon' => 'fa-boxes',
                'color' => 'purple'
            ]);
        }

        $newWorkers = User::with('role')
            ->whereHas('role', fn($q) => $q->where('name', 'Pekerja'))
            ->latest('created_at')
            ->limit(10)
            ->get();

        foreach ($newWorkers as $u) {
            $push([
                'type' => 'admin_update',
                'title' => 'Update dari Admin',
                'message' => "Pekerja baru ditambahkan: {$u->name} ({$u->nik})",
                'created_at' => $u->created_at?->toIso8601String(),
                'icon' => 'fa-user-plus',
                'color' => 'purple'
            ]);
        }

        $systemUpdates = AuditLog::with('user')
            ->where('operation', 'UPDATE')
            ->latest('created_at')
            ->limit(10)
            ->get();

        foreach ($systemUpdates as $log) {
            $push([
                'type' => 'admin_update',
                'title' => 'Update dari Admin',
                'message' => "Perubahan sistem pada {$log->table_name}",
                'created_at' => $log->created_at?->toIso8601String(),
                'icon' => 'fa-gear',
                'color' => 'purple'
            ]);
        }

        $cutoff = Carbon::now()->subDay();
        $notifications = array_filter($notifications, function ($item) use ($cutoff) {
            if (empty($item['created_at'])) {
                return false;
            }
            try {
                return Carbon::parse($item['created_at'])->gte($cutoff);
            } catch (\Exception $e) {
                return false;
            }
        });

        if ($since) {
            try {
                $sinceTime = Carbon::parse($since);
                $notifications = array_filter($notifications, function ($item) use ($sinceTime) {
                    if (empty($item['created_at'])) {
                        return false;
                    }
                    try {
                        return Carbon::parse($item['created_at'])->gt($sinceTime);
                    } catch (\Exception $e) {
                        return false;
                    }
                });
            } catch (\Exception $e) {
            }
        }

        usort($notifications, function ($a, $b) {
            return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
        });

        return response()->json([
            'success' => true,
            'data' => array_values($notifications)
        ]);
    }
}
