<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;
use App\Models\EquipmentType;
use App\Models\EquipmentStatus;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller{
    protected $reportService;
    public function __construct(ReportService $reportService){
        $this->reportService = $reportService;
    }

    public function generate(Request $request): JsonResponse{
        $reportType = $request->type ?? $request->report_type;
        $startDate = $request->start_date ?? $request->date_from;
        $endDate = $request->end_date ?? $request->date_to;

        if ($reportType === 'audit' && Auth::user()?->role?->name !== 'Admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk laporan audit'
            ], 403);
        }

        if ($reportType === 'lost' && !in_array(Auth::user()?->role?->name, ['Admin', 'Manager'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk laporan kehilangan'
            ], 403);
        }

        if ($reportType === 'inventory') {
            $filters = $request->only(['search', 'type_id', 'status_id']);
            $result = $this->reportService->getInventoryReportWithFilters($filters);

            return response()->json([
                'success' => $result['success'],
                'data' => $result['data'] ?? null,
                'message' => $result['message'] ?? null
            ], $result['success'] ? 200 : 400);
        }

        $result = $this->reportService->generateReport(
            $reportType,
            $startDate,
            $endDate
        );

        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function export(Request $request){
        $reportType = $request->type ?? $request->report_type;
        $startDate = $request->start_date ?? $request->date_from;
        $endDate = $request->end_date ?? $request->date_to;
        $format = $request->format ?? 'csv';

        if ($reportType === 'audit' && Auth::user()?->role?->name !== 'Admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk laporan audit'
            ], 403);
        }

        if ($reportType === 'lost' && !in_array(Auth::user()?->role?->name, ['Admin', 'Manager'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk laporan kehilangan'
            ], 403);
        }

        if ($reportType === 'inventory') {
            $filters = $request->only(['search', 'type_id', 'status_id']);
            $result = $this->reportService->getInventoryReportWithFilters($filters);
            if (!$result['success']) {
                return response()->json(['success' => false, 'message' => $result['message']], 400);
            }

            $request->merge(['start_date' => null, 'end_date' => null]);
            $data = $result['data'];
        } else {
            $result = $this->reportService->generateReport($reportType, $startDate, $endDate);
            if (!$result['success']) {
                return response()->json(['success' => false, 'message' => $result['message']], 400);
            }
            $data = $result['data'];
        }

        if ($format === 'pdf') {
            $title = $this->getReportTitle($reportType);
            $html = view('reports.pdf.generic', [
                'title' => $title,
                'data' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ])->render();

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $filename = 'report_' . $reportType . '_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
        }

        if ($format === 'excel') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            if (!empty($data['columns'])) {
                $sheet->fromArray($data['columns'], null, 'A1');
            }

            if (!empty($data['rows'])) {
                $sheet->fromArray($data['rows'], null, 'A2');
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'report_' . $reportType . '_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]);
        }

        $filename = 'report_' . $reportType . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $csv = $this->buildCsv($data);

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => $format === 'excel'
                ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                : 'text/csv; charset=UTF-8',
        ]);
    }

    public function borrowingReport(Request $request): JsonResponse{
        $result = $this->reportService->getBorrowingReport(
            $request->start_date ?? now()->subMonth()->toDateString(),
            $request->end_date ?? now()->toDateString()
        );

        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null,
            'message' => $result['message'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function returnReport(Request $request): JsonResponse{
        $result = $this->reportService->getReturnReport(
            $request->start_date ?? now()->subMonth()->toDateString(),
            $request->end_date ?? now()->toDateString()
        );

        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null,
            'message' => $result['message'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function damageReport(Request $request): JsonResponse{
        $result = $this->reportService->getDamageReport(
            $request->start_date ?? now()->subMonth()->toDateString(),
            $request->end_date ?? now()->toDateString()
        );

        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null,
            'message' => $result['message'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function inventoryReport(): JsonResponse{
        $result = $this->reportService->getInventoryReport();
        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null,
            'message' => $result['message'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function index()
    {
        $equipmentTypes = EquipmentType::orderBy('name')->get();
        $equipmentStatuses = EquipmentStatus::orderBy('status_name')->get();
        return view('reports.index', compact('equipmentTypes', 'equipmentStatuses'));
    }

    public function borrowingPdf(\Illuminate\Http\Request $request)
    {
        $result = $this->reportService->generateReport('borrowing', $request->date_from, $request->date_to);
        return view('reports.pdf.generic', [
            'title' => $this->getReportTitle('borrowing'),
            'data' => $result['data'] ?? ['columns' => [], 'rows' => []],
            'startDate' => $request->date_from,
            'endDate' => $request->date_to
        ]);
    }

    public function inventoryPdf(\Illuminate\Http\Request $request)
    {
        $result = $this->reportService->generateReport('inventory', null, null);
        return view('reports.pdf.generic', [
            'title' => $this->getReportTitle('inventory'),
            'data' => $result['data'] ?? ['columns' => [], 'rows' => []],
            'startDate' => null,
            'endDate' => null
        ]);
    }

    public function auditLogs(\Illuminate\Http\Request $request)
    {
        $logs = \App\Models\AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('reports.audit-logs', compact('logs'));
    }

    public function systemLogsView()
    {
        return view('system-logs.index');
    }

    public function systemLogsData(Request $request): JsonResponse
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $perPage = (string) $request->query('per_page', '10');

        $query = AuditLog::with('user:id,name')
            ->when(!empty($startDate), fn($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('created_at', '<=', $endDate))
            ->orderByDesc('created_at');

        if ($perPage === 'all') {
            $logs = $query->get();
            $rows = $logs->values()->map(function ($log, $index) {
                return [
                    'no' => $index + 1,
                    'user_name' => $log->user?->name ?? '-',
                    'operation' => $log->operation ?? '-',
                    'table_name' => $log->table_name ?? '-',
                    'time' => optional($log->created_at)?->format('d/m/Y, H.i.s') ?? '-',
                    'time_iso' => optional($log->created_at)?->toIso8601String()
                ];
            })->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $rows,
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 'all',
                    'total' => count($rows)
                ]
            ]);
        }

        $perPageValue = (int) $perPage;
        if ($perPageValue <= 0) {
            $perPageValue = 10;
        }

        $logs = $query->paginate($perPageValue);
        $first = (int) ($logs->firstItem() ?? 1);

        $logs->getCollection()->transform(function ($log, $index) use ($first) {
            return [
                'no' => $first + $index,
                'user_name' => $log->user?->name ?? '-',
                'operation' => $log->operation ?? '-',
                'table_name' => $log->table_name ?? '-',
                'time' => optional($log->created_at)?->format('d/m/Y, H.i.s') ?? '-',
                'time_iso' => optional($log->created_at)?->toIso8601String()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    public function systemLogsExport(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $format = $request->query('format', 'excel');

        $logs = AuditLog::with('user:id,name')
            ->when(!empty($startDate), fn($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when(!empty($endDate), fn($q) => $q->whereDate('created_at', '<=', $endDate))
            ->orderByDesc('created_at')
            ->get();

        $data = [
            'columns' => ['No', 'Pengguna', 'Operasi', 'Tabel', 'Waktu'],
            'rows' => $logs->values()->map(function ($log, $index) {
                return [
                    $index + 1,
                    $log->user?->name ?? '-',
                    $log->operation ?? '-',
                    $log->table_name ?? '-',
                    optional($log->created_at)?->format('d/m/Y, H.i.s') ?? '-'
                ];
            })->toArray()
        ];

        if ($format === 'pdf') {
            $html = view('reports.pdf.generic', [
                'title' => 'Log Sistem',
                'data' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ])->render();

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $filename = 'system_logs_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
        }

        if ($format === 'excel') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->fromArray($data['columns'], null, 'A1');
            $sheet->fromArray($data['rows'], null, 'A2');

            $writer = new Xlsx($spreadsheet);
            $filename = 'system_logs_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]);
        }

        $filename = 'system_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $csv = $this->buildCsv($data);

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function userActivitySummary(Request $request): JsonResponse
    {
        $userId = (int) $request->query('user_id');
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak valid'
            ], 400);
        }

        $startDate = $request->start_date ?? null;
        $endDate = $request->end_date ?? null;

        $result = $this->reportService->getUserActivitySummaryReport($userId, $startDate, $endDate);
        return response()->json([
            'success' => $result['success'],
            'data' => $result['data'] ?? null,
            'message' => $result['message'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function exportUserActivity(Request $request)
    {
        $userId = (int) $request->query('user_id');
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak valid'
            ], 400);
        }

        $startDate = $request->start_date ?? null;
        $endDate = $request->end_date ?? null;
        $format = $request->format ?? 'csv';

        $result = $this->reportService->getUserActivitySummaryReport($userId, $startDate, $endDate);
        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 400);
        }

        $userName = User::find($userId)?->name ?? 'Pengguna';
        $title = 'Laporan Aktivitas Pengguna - ' . $userName;

        if ($format === 'pdf') {
            $html = view('reports.pdf.generic', [
                'title' => $title,
                'data' => $result['data'],
                'startDate' => $startDate,
                'endDate' => $endDate
            ])->render();

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $filename = 'report_user_activity_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
        }

        if ($format === 'excel') {
            $data = $result['data'];
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            if (!empty($data['columns'])) {
                $sheet->fromArray($data['columns'], null, 'A1');
            }

            if (!empty($data['rows'])) {
                $sheet->fromArray($data['rows'], null, 'A2');
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'report_user_activity_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]);
        }

        $filename = 'report_user_activity_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $csv = $this->buildCsv($result['data']);

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildCsv(array $data): string
    {
        $handle = fopen('php://temp', 'r+');
        if (!empty($data['columns'])) {
            fputcsv($handle, $data['columns']);
        }

        foreach ($data['rows'] ?? [] as $row) {
            $values = is_array($row) ? $row : array_values((array) $row);
            fputcsv($handle, $values);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        return $csv ?: '';
    }

    private function getReportTitle(string $reportType): string
    {
        $isEn = session('locale') === 'en';
        return match ($reportType) {
            'borrowing' => $isEn ? 'Borrowing Report' : 'Laporan Peminjaman',
            'return' => $isEn ? 'Return Report' : 'Laporan Pengembalian',
            'inventory' => $isEn ? 'Inventory Report' : 'Laporan Inventaris',
            'damage' => $isEn ? 'Damage Report' : 'Laporan Kerusakan',
            'lost' => $isEn ? 'Loss Report' : 'Laporan Kehilangan',
            'user_activity' => $isEn ? 'Worker Activity Report' : 'Laporan Aktivitas Pekerja',
            'audit' => $isEn ? 'Audit Log Report' : 'Laporan Log Audit',
            default => $isEn ? 'Report' : 'Laporan',
        };
    }
}
