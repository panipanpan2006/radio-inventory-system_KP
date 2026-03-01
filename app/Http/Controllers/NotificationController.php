<?php

namespace App\Http\Controllers;

use App\Models\BorrowingTransaction;
use App\Models\ReturnDetail;
use App\Models\ReturnTransaction;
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
            ->whereIn('returned_condition', ['damaged', 'lost', 'not_returned'])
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
                'not_returned' => 'Alat Belum Dikembalikan'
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

        if (in_array($role, ['Admin', 'Manager'], true)) {
            $auditLogs = AuditLog::with('user')
                ->whereIn('table_name', ['equipment', 'users'])
                ->whereIn('operation', ['INSERT', 'UPDATE', 'DELETE'])
                ->latest('created_at')
                ->limit(20)
                ->get();

            foreach ($auditLogs as $log) {
                $actorName = $log->user?->name ?? 'Sistem';
                $actionMap = [
                    'INSERT' => 'menambahkan',
                    'UPDATE' => 'memperbarui',
                    'DELETE' => 'menghapus'
                ];
                $action = $actionMap[$log->operation] ?? 'mengubah';
                $targetType = $log->table_name === 'equipment' ? 'alat' : 'pengguna';

                $payload = is_array($log->new_value) ? $log->new_value : [];
                $identifier = $log->record_id ? "ID #{$log->record_id}" : '-';

                if ($log->table_name === 'equipment') {
                    $code = $payload['code'] ?? null;
                    $name = $payload['name'] ?? null;
                    if ($code && $name) {
                        $identifier = "{$code} - {$name}";
                    } elseif ($code) {
                        $identifier = $code;
                    } elseif ($name) {
                        $identifier = $name;
                    }
                }

                if ($log->table_name === 'users') {
                    $name = $payload['name'] ?? null;
                    $nik = $payload['nik'] ?? null;
                    if ($name && $nik) {
                        $identifier = "{$name} ({$nik})";
                    } elseif ($name) {
                        $identifier = $name;
                    } elseif ($nik) {
                        $identifier = $nik;
                    }
                }

                $iconMap = [
                    'INSERT' => 'fa-user-plus',
                    'UPDATE' => 'fa-pen-to-square',
                    'DELETE' => 'fa-trash'
                ];
                $colorMap = [
                    'INSERT' => 'green',
                    'UPDATE' => 'blue',
                    'DELETE' => 'red'
                ];

                $push([
                    'type' => 'admin_update',
                    'title' => "Update dari {$actorName}",
                    'message' => "{$actorName} {$action} {$targetType}: {$identifier}",
                    'created_at' => $log->created_at?->toIso8601String(),
                    'icon' => $iconMap[$log->operation] ?? 'fa-gear',
                    'color' => $colorMap[$log->operation] ?? 'purple'
                ]);
            }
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
