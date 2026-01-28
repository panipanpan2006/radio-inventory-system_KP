<?php

namespace App\Services;

use App\Models\BorrowingTransaction;
use App\Models\ReturnTransaction;
use App\Models\ReturnDetail;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use App\Models\AuditLog;

class ReportService{
    public function generateReport($reportType, $startDate, $endDate): array{
        try {
            $isEn = session('locale') === 'en';

            switch ($reportType) {
                case 'borrowing':
                    return ['success' => true, 'data' => $this->buildBorrowingReport($startDate, $endDate, $isEn)];
                case 'return':
                    return ['success' => true, 'data' => $this->buildReturnReport($startDate, $endDate, $isEn)];
                case 'inventory':
                    return ['success' => true, 'data' => $this->buildInventoryReport($isEn)];
                case 'damage':
                    return ['success' => true, 'data' => $this->buildDamageReport($startDate, $endDate, $isEn)];
                case 'audit':
                    return ['success' => true, 'data' => $this->buildAuditReport($startDate, $endDate, $isEn)];
                case 'user_activity':
                    return ['success' => true, 'data' => $this->buildUserActivityReport($startDate, $endDate, $isEn)];
                default:
                    return ['success' => false, 'message' => 'Invalid report type'];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    public function getBorrowingReport($startDate, $endDate): array{
        return $this->generateReport('borrowing', $startDate, $endDate);
    }

    public function getReturnReport($startDate, $endDate): array{
        return $this->generateReport('return', $startDate, $endDate);
    }

    public function getDamageReport($startDate, $endDate): array{
        return $this->generateReport('damage', $startDate, $endDate);
    }

    public function getInventoryReport(): array{
        return $this->generateReport('inventory', null, null);
    }

    public function exportReport($reportType, $startDate, $endDate, $format = 'csv'){
        try {
            $data = $this->generateReport($reportType, $startDate, $endDate);
            if (!$data['success']) {
                return $data;
            }

            // Format data untuk export
            if ($format === 'csv') {
                return $this->exportToCSV($data['data'], $reportType);
            } elseif ($format === 'excel') {
                return $this->exportToExcel($data['data'], $reportType);
            }

            return $data;
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    private function exportToCSV($data, $reportType){
        try {
            $fileName = 'laporan_' . $reportType . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
            $filePath = storage_path('app/exports/' . $fileName);

            // Create exports directory if not exists
            if (!file_exists(storage_path('app/exports'))) {
                mkdir(storage_path('app/exports'), 0755, true);
            }

            $file = fopen($filePath, 'w');
            if (count($data) > 0) {
                // Write headers
                fputcsv($file, array_keys((array) $data[0]));

                // Write data
                foreach ($data as $row) {
                    fputcsv($file, (array) $row);
                }
            }

            fclose($file);
            return [
                'success' => true,
                'message' => 'Laporan berhasil diekspor',
                'file' => $fileName,
                'path' => $filePath
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    private function exportToExcel($data, $reportType){
        // TODO: Implement Excel export using Laravel Excel
        return [
            'success' => false,
            'message' => 'Excel export belum diimplementasikan'
        ];
    }

    private function buildBorrowingReport($startDate, $endDate, $isEn): array
    {
        $query = BorrowingTransaction::with(['borrower', 'officer', 'details.equipment']);
        if (!empty($startDate)) {
            $query->whereDate('borrow_date', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('borrow_date', '<=', $endDate);
        }

        $rows = $query->latest('borrow_date')->get()->map(function ($tx, $index) use ($isEn) {
            $equipmentNames = $tx->details->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
            $statusLabel = $tx->status === 'returned'
                ? ($isEn ? 'Returned' : 'Dikembalikan')
                : ($isEn ? 'Borrowed' : 'Dipinjam');

            return [
                $index + 1,
                $tx->transaction_code,
                $tx->borrower?->name ?? '-',
                $tx->officer?->name ?? '-',
                optional($tx->borrow_date)->toDateString() ?? '-',
                optional($tx->expected_return_date)->toDateString() ?? '-',
                $statusLabel,
                $equipmentNames ?: '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Transaction Code' : 'Kode Transaksi',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Officer' : 'Petugas',
                $isEn ? 'Borrow Date' : 'Tanggal Pinjam',
                $isEn ? 'Due Date' : 'Tanggal Kembali',
                $isEn ? 'Status' : 'Status',
                $isEn ? 'Equipment' : 'Alat'
            ],
            'rows' => $rows
        ];
    }

    private function buildReturnReport($startDate, $endDate, $isEn): array
    {
        $query = ReturnTransaction::with(['borrowingTransaction.borrower', 'receiverOfficer', 'details.equipment']);
        if (!empty($startDate)) {
            $query->whereDate('return_date', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('return_date', '<=', $endDate);
        }

        $rows = $query->latest('return_date')->get()->map(function ($tx, $index) use ($isEn) {
            $equipmentNames = $tx->details->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
            $condition = $tx->details->map(fn($d) => $d->returned_condition)->filter()->implode(', ');

            return [
                $index + 1,
                $tx->transaction_code,
                $tx->borrowingTransaction?->transaction_code ?? '-',
                $tx->borrowingTransaction?->borrower?->name ?? '-',
                $tx->receiverOfficer?->name ?? '-',
                optional($tx->return_date)->toDateString() ?? '-',
                $tx->status ?? '-',
                $equipmentNames ?: '-',
                $condition ?: '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Return Code' : 'Kode Pengembalian',
                $isEn ? 'Borrowing Code' : 'Kode Peminjaman',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Receiver' : 'Penerima',
                $isEn ? 'Return Date' : 'Tanggal Kembali',
                $isEn ? 'Status' : 'Status',
                $isEn ? 'Equipment' : 'Alat',
                $isEn ? 'Condition' : 'Kondisi'
            ],
            'rows' => $rows
        ];
    }

    private function buildInventoryReport($isEn): array
    {
        $rows = Equipment::with(['type', 'status'])
            ->latest('created_at')
            ->get()
            ->map(function ($eq, $index) {
                return [
                    $index + 1,
                    $eq->code,
                    $eq->name,
                    $eq->type->name ?? '-',
                    $eq->status->status_name ?? '-',
                    $eq->location ?? '-',
                    $eq->serial_number ?? '-'
                ];
            })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Code' : 'Kode',
                $isEn ? 'Equipment Name' : 'Nama Alat',
                $isEn ? 'Type' : 'Tipe',
                $isEn ? 'Status' : 'Status',
                $isEn ? 'Location' : 'Lokasi',
                $isEn ? 'Serial Number' : 'Nomor Seri'
            ],
            'rows' => $rows
        ];
    }

    private function buildDamageReport($startDate, $endDate, $isEn): array
    {
        $query = ReturnDetail::with(['equipment', 'returnTransaction.borrowingTransaction.borrower']);
        $query->where('is_damaged', true);

        if (!empty($startDate) || !empty($endDate)) {
            $query->whereHas('returnTransaction', function ($q) use ($startDate, $endDate) {
                if (!empty($startDate)) {
                    $q->whereDate('return_date', '>=', $startDate);
                }
                if (!empty($endDate)) {
                    $q->whereDate('return_date', '<=', $endDate);
                }
            });
        }

        $rows = $query->latest('created_at')->get()->map(function ($detail, $index) {
            $returnTx = $detail->returnTransaction;
            return [
                $index + 1,
                $detail->equipment?->name ?? '-',
                $returnTx?->borrowingTransaction?->borrower?->name ?? '-',
                optional($returnTx?->return_date)->toDateString() ?? '-',
                $detail->damage_description ?? '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Equipment' : 'Alat',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Return Date' : 'Tanggal Kembali',
                $isEn ? 'Damage Description' : 'Deskripsi Kerusakan'
            ],
            'rows' => $rows
        ];
    }

    private function buildUserActivityReport($startDate, $endDate, $isEn): array
    {
        $borrowings = BorrowingTransaction::with(['borrower', 'details.equipment'])
            ->when(!empty($startDate), fn($q) => $q->whereDate('borrow_date', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('borrow_date', '<=', $endDate))
            ->get()
            ->map(function ($tx) use ($isEn) {
                $equipmentNames = $tx->details->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
                return [
                    'date' => optional($tx->borrow_date)->toDateString() ?? '-',
                    'user' => $tx->borrower?->name ?? '-',
                    'activity' => $isEn ? 'Borrowed' : 'Peminjaman',
                    'equipment' => $equipmentNames ?: '-',
                    'status' => $tx->status ?? '-'
                ];
            });

        $returns = ReturnTransaction::with(['borrowingTransaction.borrower', 'details.equipment'])
            ->when(!empty($startDate), fn($q) => $q->whereDate('return_date', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('return_date', '<=', $endDate))
            ->get()
            ->map(function ($tx) use ($isEn) {
                $equipmentNames = $tx->details->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
                return [
                    'date' => optional($tx->return_date)->toDateString() ?? '-',
                    'user' => $tx->borrowingTransaction?->borrower?->name ?? '-',
                    'activity' => $isEn ? 'Returned' : 'Pengembalian',
                    'equipment' => $equipmentNames ?: '-',
                    'status' => $tx->status ?? '-'
                ];
            });

        $rows = $borrowings->merge($returns)
            ->sortByDesc('date')
            ->values()
            ->map(function ($row, $index) {
                return [
                    $index + 1,
                    $row['date'],
                    $row['user'],
                    $row['activity'],
                    $row['equipment'],
                    $row['status']
                ];
            })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Date' : 'Tanggal',
                $isEn ? 'User' : 'Pengguna',
                $isEn ? 'Activity' : 'Aktivitas',
                $isEn ? 'Equipment' : 'Alat',
                $isEn ? 'Status' : 'Status'
            ],
            'rows' => $rows
        ];
    }

    private function buildAuditReport($startDate, $endDate, $isEn): array
    {
        $query = AuditLog::with('user');
        if (!empty($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $rows = $query->latest('created_at')->get()->map(function ($log, $index) {
            return [
                $index + 1,
                $log->user?->name ?? '-',
                $log->operation ?? '-',
                $log->table_name ?? '-',
                $log->record_id ?? '-',
                optional($log->created_at)->format('Y-m-d H:i') ?? '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'User' : 'Pengguna',
                $isEn ? 'Operation' : 'Operasi',
                $isEn ? 'Table' : 'Tabel',
                $isEn ? 'Record ID' : 'ID Data',
                $isEn ? 'Date Time' : 'Waktu'
            ],
            'rows' => $rows
        ];
    }

    public function getUserActivitySummary($userId, $startDate = null, $endDate = null): array{
        try {
            $result = DB::select('CALL sp_get_user_activity_summary(?, ?, ?)', [
                $userId,
                $startDate,
                $endDate
            ]);

            return [
                'success' => true,
                'data' => $result
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
}
