<?php

namespace App\Services;

use App\Models\BorrowingTransaction;
use App\Models\ReturnTransaction;
use App\Models\ReturnDetail;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Storage;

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
                    return ['success' => true, 'data' => $this->buildInventoryReport([], $isEn)];
                case 'damage':
                    return ['success' => true, 'data' => $this->buildDamageReport($startDate, $endDate, $isEn)];
                case 'lost':
                    return ['success' => true, 'data' => $this->buildLostReport($startDate, $endDate, $isEn)];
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

    public function getInventoryReportWithFilters(array $filters): array{
        try {
            $isEn = session('locale') === 'en';
            return ['success' => true, 'data' => $this->buildInventoryReport($filters, $isEn)];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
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
        $query = BorrowingTransaction::with(['borrower', 'officer', 'details.equipment.type']);
        if (!empty($startDate)) {
            $query->whereDate('borrow_date', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('borrow_date', '<=', $endDate);
        }

        $rows = $query->latest('borrow_date')->get()->map(function ($tx, $index) {
            $details = $tx->details ?? collect();
            $equipmentCodes = $details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ');
            $borrowTime = $tx->borrow_time;
            $borrowTime = $borrowTime ? substr((string) $borrowTime, 0, 8) : (optional($tx->borrow_date)->format('H:i:s') ?? '-');

            return [
                $index + 1,
                $tx->transaction_code ?? '-',
                $tx->borrower?->name ?? '-',
                $tx->officer?->name ?? '-',
                optional($tx->borrow_date)->toDateString() ?? '-',
                $borrowTime,
                $equipmentCodes ?: '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Transaction Code' : 'Kode Transaksi',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Officer' : 'Petugas',
                $isEn ? 'Borrow Date' : 'Tanggal Pinjam',
                $isEn ? 'Time' : 'Waktu',
                $isEn ? 'Equipment Code' : 'Kode Alat'
            ],
            'rows' => $rows
        ];
    }

    private function buildReturnReport($startDate, $endDate, $isEn): array
    {
        $query = ReturnTransaction::with(['borrowingTransaction.borrower', 'receiverOfficer', 'details.equipment.type']);
        if (!empty($startDate)) {
            $query->whereDate('return_date', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('return_date', '<=', $endDate);
        }

        $rows = $query->latest('return_date')->get()->map(function ($tx, $index) use ($isEn) {
            $details = $tx->details ?? collect();
            $equipmentCodes = $details->map(fn($d) => $d->equipment?->code)->filter()->implode(', ');
            $condition = $details
                ->map(fn($d) => $this->getReturnConditionLabel($d->returned_condition, $isEn))
                ->filter()
                ->unique()
                ->implode(', ');
            $returnTime = $tx->return_time;
            $returnTime = $returnTime ? substr((string) $returnTime, 0, 8) : (optional($tx->return_date)->format('H:i:s') ?? '-');

            return [
                $index + 1,
                $tx->transaction_code ?? '-',
                $tx->borrowingTransaction?->borrower?->name ?? '-',
                $tx->receiverOfficer?->name ?? '-',
                optional($tx->return_date)->toDateString() ?? '-',
                $returnTime,
                $condition ?: '-',
                $equipmentCodes ?: '-'
            ];
        })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Return Code' : 'Kode Transaksi',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Officer' : 'Petugas',
                $isEn ? 'Return Date' : 'Tanggal Kembali',
                $isEn ? 'Time' : 'Waktu',
                $isEn ? 'Status' : 'Status Alat',
                $isEn ? 'Equipment Code' : 'Kode Alat'
            ],
            'rows' => $rows
        ];
    }

    private function normalizeReturnCondition(?string $condition): ?string
    {
        return match ($condition) {
            'good', 'returned' => 'returned',
            'damaged' => 'damaged',
            'lost' => 'lost',
            'other', 'not_returned' => 'not_returned',
            default => null,
        };
    }

    private function getReturnConditionLabel(?string $condition, bool $isEn): string
    {
        $normalized = $this->normalizeReturnCondition($condition);

        return match ($normalized) {
            'returned' => 'Dikembalikan',
            'damaged' => 'Rusak',
            'lost' => 'Hilang',
            'not_returned' => 'Belum Dikembalikan',
            default => '-',
        };
    }

    private function buildInventoryReport(array $filters, $isEn): array
    {
        $query = Equipment::with(['type', 'status']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%')
                    ->orWhere('serial_number', 'like', '%' . $search . '%')
                    ->orWhereHas('type', function ($typeQuery) use ($search) {
                        $typeQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($filters['type_id'])) {
            $query->where('type_id', $filters['type_id']);
        }

        if (!empty($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        $rows = $query->latest('created_at')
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
        $query = ReturnDetail::with([
            'equipment.type',
            'returnTransaction.borrowingTransaction.borrower',
            'returnTransaction.receiverOfficer'
        ]);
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

        $rowsMeta = $query->latest('created_at')->get()->map(function ($detail) {
            $returnTx = $detail->returnTransaction;
            $borrowTx = $returnTx?->borrowingTransaction;
            $photoPaths = [];
            if (is_string($detail->damage_photo_path)) {
                $decoded = json_decode($detail->damage_photo_path, true);
                $photoPaths = is_array($decoded) ? $decoded : [$detail->damage_photo_path];
            } elseif (is_array($detail->damage_photo_path)) {
                $photoPaths = $detail->damage_photo_path;
            }
            $firstPhoto = $photoPaths[0] ?? null;
            $photoUrl = $firstPhoto ? Storage::url($firstPhoto) : null;
            $borrowDate = optional($borrowTx?->borrow_date)->toDateString() ?? '-';
            $borrowTime = $borrowTx?->borrow_time;
            $borrowTime = $borrowTime ? substr((string) $borrowTime, 0, 8) : (optional($borrowTx?->borrow_date)->format('H:i:s') ?? '-');
            $returnTime = $returnTx?->return_time;
            $returnTime = $returnTime ? substr((string) $returnTime, 0, 8) : (optional($returnTx?->return_date)->format('H:i:s') ?? '-');
            $damageDateTime = optional($returnTx?->return_date)->format('d M Y H:i:s') ?? '-';
            return [
                'equipment_name' => $detail->equipment?->name ?? '-',
                'equipment_code' => $detail->equipment?->code ?? '-',
                'equipment_type' => $detail->equipment?->type?->name ?? '-',
                'borrower' => $returnTx?->borrowingTransaction?->borrower?->name ?? '-',
                'officer' => $returnTx?->receiverOfficer?->name ?? '-',
                'damage_description' => $detail->damage_description ?? '-',
                'damage_photo_url' => $photoUrl,
                'return_date' => optional($returnTx?->return_date)->toDateString() ?? '-',
                'borrow_date' => $borrowDate,
                'borrow_time' => $borrowTime,
                'return_time' => $returnTime,
                'damage_date_time' => $damageDateTime
            ];
        })->toArray();

        $rows = array_map(function ($row) {
            return [
                $row['equipment_name'],
                $row['equipment_code'],
                $row['equipment_type'],
                $row['borrower'],
                $row['officer'],
                '-'
            ];
        }, $rowsMeta);

        return [
            'columns' => [
                $isEn ? 'Equipment Name' : 'Nama Alat',
                $isEn ? 'Equipment Code' : 'Kode Alat',
                $isEn ? 'Equipment Type' : 'Tipe Alat',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Officer' : 'Petugas',
                $isEn ? 'Action' : 'Aksi'
            ],
            'rows' => $rows,
            'rows_meta' => $rowsMeta
        ];
    }

    private function buildLostReport($startDate, $endDate, $isEn): array
    {
        $query = ReturnDetail::with([
            'equipment.type',
            'returnTransaction.borrowingTransaction.borrower',
            'returnTransaction.receiverOfficer'
        ])
            ->where('returned_condition', 'lost')
            ->whereNotNull('lost_form_path');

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

        $rowsMeta = $query->latest('created_at')->get()->map(function ($detail) {
            $returnTx = $detail->returnTransaction;
            $borrowTx = $returnTx?->borrowingTransaction;
            $returnDate = $returnTx?->return_date;
            $returnTime = $returnTx?->return_time;
            $timePart = $returnTime ? substr((string) $returnTime, 0, 8) : ($returnDate ? $returnDate->format('H:i:s') : '-');
            $lossDateTime = $returnDate
                ? $returnDate->locale(app()->getLocale())->translatedFormat('d M Y') . ' ' . $timePart
                : '-';
            $lostFormPath = $detail->lost_form_path;
            $lostFormUrl = $lostFormPath ? Storage::url($lostFormPath) : null;

            return [
                'equipment_name' => $detail->equipment?->name ?? '-',
                'equipment_code' => $detail->equipment?->code ?? '-',
                'equipment_type' => $detail->equipment?->type?->name ?? '-',
                'borrower' => $borrowTx?->borrower?->name ?? '-',
                'officer' => $returnTx?->receiverOfficer?->name ?? '-',
                'loss_date_time' => $lossDateTime,
                'lost_form_url' => $lostFormUrl,
                'lost_form_name' => $lostFormPath ? basename($lostFormPath) : null
            ];
        })->toArray();

        $rows = array_map(function ($row) {
            return [
                $row['equipment_name'],
                $row['equipment_code'],
                $row['equipment_type'],
                $row['borrower'],
                $row['officer'],
                $row['loss_date_time'],
                '-'
            ];
        }, $rowsMeta);

        return [
            'columns' => [
                $isEn ? 'Equipment Name' : 'Nama Alat',
                $isEn ? 'Equipment Code' : 'Kode Alat',
                $isEn ? 'Equipment Type' : 'Tipe Alat',
                $isEn ? 'Borrower' : 'Peminjam',
                $isEn ? 'Officer' : 'Petugas',
                $isEn ? 'Loss Date Time' : 'Tanggal & Waktu Kehilangan',
                $isEn ? 'Form' : 'Formulir'
            ],
            'rows' => $rows,
            'rows_meta' => $rowsMeta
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
                $isEn ? 'User' : 'Pekerja',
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

    public function getUserActivitySummaryReport($userId, $startDate = null, $endDate = null): array{
        try {
            return [
                'success' => true,
                'data' => $this->buildWorkerActivityReport($userId, $startDate, $endDate, session('locale') === 'en')
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    private function buildWorkerActivityReport($userId, $startDate, $endDate, $isEn): array
    {
        $borrowings = BorrowingTransaction::with(['borrower', 'details.equipment'])
            ->where('borrower_id', $userId)
            ->when(!empty($startDate), fn($q) => $q->whereDate('borrow_date', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('borrow_date', '<=', $endDate))
            ->get()
            ->map(function ($tx) use ($isEn) {
                $equipmentNames = ($tx->details ?? collect())->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
                return [
                    'date' => optional($tx->borrow_date)->toDateString() ?? '-',
                    'activity' => $isEn ? 'Borrowed' : 'Peminjaman',
                    'equipment' => $equipmentNames ?: '-',
                    'status' => $tx->status ?? '-'
                ];
            });

        $returns = ReturnTransaction::with(['borrowingTransaction.borrower', 'details.equipment'])
            ->whereHas('borrowingTransaction', fn($q) => $q->where('borrower_id', $userId))
            ->when(!empty($startDate), fn($q) => $q->whereDate('return_date', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('return_date', '<=', $endDate))
            ->get()
            ->map(function ($tx) use ($isEn) {
                $equipmentNames = ($tx->details ?? collect())->map(fn($d) => $d->equipment?->name)->filter()->implode(', ');
                return [
                    'date' => optional($tx->return_date)->toDateString() ?? '-',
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
                    $row['activity'],
                    $row['equipment'],
                    $row['status']
                ];
            })->toArray();

        return [
            'columns' => [
                $isEn ? 'No' : 'No',
                $isEn ? 'Date' : 'Tanggal',
                $isEn ? 'Activity' : 'Aktivitas',
                $isEn ? 'Equipment' : 'Alat',
                $isEn ? 'Status' : 'Status'
            ],
            'rows' => $rows
        ];
    }

    private function buildDynamicTable(array $rows): array{
        if (empty($rows)) {
            return [
                'columns' => [],
                'rows' => []
            ];
        }

        $firstRow = (array) $rows[0];
        $columns = array_map(function ($key) {
            return ucwords(str_replace('_', ' ', (string) $key));
        }, array_keys($firstRow));

        $dataRows = array_map(function ($row) {
            return array_values((array) $row);
        }, $rows);

        return [
            'columns' => $columns,
            'rows' => $dataRows
        ];
    }
}
