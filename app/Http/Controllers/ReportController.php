<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller{
    protected $reportService;
    public function __construct(ReportService $reportService){
        $this->reportService = $reportService;
    }

    public function generate(Request $request): JsonResponse{
        $reportType = $request->type ?? $request->report_type;
        $startDate = $request->start_date ?? $request->date_from;
        $endDate = $request->end_date ?? $request->date_to;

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

        $result = $this->reportService->generateReport($reportType, $startDate, $endDate);
        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 400);
        }

        if ($format === 'pdf') {
            return view('reports.pdf.generic', [
                'title' => $this->getReportTitle($reportType),
                'data' => $result['data'],
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        }

        $extension = $format === 'excel' ? 'xlsx' : 'csv';
        $filename = 'report_' . $reportType . '_' . now()->format('Y-m-d_H-i-s') . '.' . $extension;
        $csv = $this->buildCsv($result['data']);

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
        return view('reports.index');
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
            'user_activity' => $isEn ? 'User Activity Report' : 'Laporan Aktivitas Pengguna',
            'audit' => $isEn ? 'Audit Log Report' : 'Laporan Log Audit',
            default => $isEn ? 'Report' : 'Laporan',
        };
    }
}
