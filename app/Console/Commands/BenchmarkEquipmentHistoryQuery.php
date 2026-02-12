<?php

namespace App\Console\Commands;

use App\Models\BorrowingDetail;
use App\Models\Equipment;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BenchmarkEquipmentHistoryQuery extends Command
{
    protected $signature = 'benchmark:equipment-history
        {equipment_id? : Equipment ID (optional, auto-pick most active if empty)}
        {--per-page=10 : Pagination size}
        {--page=1 : Page number}
        {--iterations=10 : Number of benchmark runs}
        {--warmup=2 : Warm-up runs before measuring}';

    protected $description = 'Benchmark equipment borrowing history query (legacy vs optimized)';

    public function handle(): int
    {
        $equipmentId = $this->resolveEquipmentId();
        if (!$equipmentId) {
            $this->error('Tidak ada data borrowing_details untuk diprofiling.');
            return self::FAILURE;
        }

        $equipment = Equipment::find($equipmentId);
        if (!$equipment) {
            $this->error("Equipment #{$equipmentId} tidak ditemukan.");
            return self::FAILURE;
        }

        $perPage = max(1, min((int) $this->option('per-page'), 50));
        $page = max(1, (int) $this->option('page'));
        $iterations = max(1, (int) $this->option('iterations'));
        $warmup = max(0, (int) $this->option('warmup'));

        $this->info("Profiling equipment #{$equipment->id} ({$equipment->code} - {$equipment->name})");
        $this->line("per_page={$perPage}, page={$page}, iterations={$iterations}, warmup={$warmup}");

        for ($i = 0; $i < $warmup; $i++) {
            $this->runLegacy($equipmentId, $perPage, $page);
            $this->runOptimizedNoCache($equipmentId, $perPage, $page);
        }

        $legacyTimes = [];
        $optimizedTimes = [];
        $cacheMissTimes = [];
        $cacheHitTimes = [];

        for ($i = 0; $i < $iterations; $i++) {
            $legacyTimes[] = $this->measure(fn () => $this->runLegacy($equipmentId, $perPage, $page));
            $optimizedTimes[] = $this->measure(fn () => $this->runOptimizedNoCache($equipmentId, $perPage, $page));

            $cacheKey = sprintf('bench:equipment:%d:history:page:%d:per:%d:%d', $equipmentId, $page, $perPage, $i);
            Cache::forget($cacheKey);

            $cacheMissTimes[] = $this->measure(fn () => $this->runOptimizedWithCache($equipmentId, $perPage, $page, $cacheKey));
            $cacheHitTimes[] = $this->measure(fn () => $this->runOptimizedWithCache($equipmentId, $perPage, $page, $cacheKey));
        }

        $this->newLine();
        $this->table(
            ['Scenario', 'avg (ms)', 'p95 (ms)', 'min (ms)', 'max (ms)'],
            [
                $this->formatStats('Legacy single-query', $legacyTimes),
                $this->formatStats('Optimized no-cache', $optimizedTimes),
                $this->formatStats('Optimized cache-miss', $cacheMissTimes),
                $this->formatStats('Optimized cache-hit', $cacheHitTimes),
            ]
        );

        $legacyAvg = $this->average($legacyTimes);
        $optimizedAvg = $this->average($optimizedTimes);
        $improvement = $legacyAvg > 0 ? (($legacyAvg - $optimizedAvg) / $legacyAvg) * 100 : 0;

        $this->line(sprintf('Improvement (legacy avg -> optimized no-cache avg): %.2f%%', $improvement));
        $this->line('Target check (1-5 detik): lihat avg/p95 optimized no-cache.');

        return self::SUCCESS;
    }

    private function resolveEquipmentId(): ?int
    {
        $input = $this->argument('equipment_id');
        if (!empty($input)) {
            return (int) $input;
        }

        $top = DB::table('borrowing_details')
            ->select('equipment_id', DB::raw('COUNT(*) as total'))
            ->groupBy('equipment_id')
            ->orderByDesc('total')
            ->first();

        return $top?->equipment_id ? (int) $top->equipment_id : null;
    }

    private function runLegacy(int $equipmentId, int $perPage, int $page): void
    {
        $details = BorrowingDetail::query()
            ->where('borrowing_details.equipment_id', $equipmentId)
            ->join('borrowing_transactions', 'borrowing_transactions.id', '=', 'borrowing_details.transaction_id')
            ->leftJoin('users as borrowers', 'borrowers.id', '=', 'borrowing_transactions.borrower_id')
            ->leftJoin('users as officers', 'officers.id', '=', 'borrowing_transactions.officer_id')
            ->leftJoin('return_transactions', 'return_transactions.borrowing_transaction_id', '=', 'borrowing_transactions.id')
            ->leftJoin('return_details', function ($join) use ($equipmentId) {
                $join->on('return_details.return_transaction_id', '=', 'return_transactions.id')
                    ->where('return_details.equipment_id', '=', $equipmentId);
            })
            ->orderByDesc('borrowing_transactions.borrow_date')
            ->orderByDesc('borrowing_transactions.id')
            ->select([
                'borrowing_details.notes',
                'borrowing_details.created_at',
                'borrowing_transactions.borrow_date',
                'borrowing_transactions.borrow_time',
                'borrowing_transactions.status',
                'return_transactions.return_date',
                'return_transactions.return_time',
                'return_details.returned_condition',
                'borrowers.name as borrower_name',
                'officers.name as officer_name',
            ])
            ->paginate($perPage, ['*'], 'page', $page);

        $formatTime = fn ($time, $fallbackDate = null) => $this->formatTime($time, $fallbackDate);

        $details->getCollection()->map(function ($row) use ($formatTime) {
            $borrowDate = $row->borrow_date ? Carbon::parse($row->borrow_date)->format('d M Y') : null;
            $borrowTime = $formatTime($row->borrow_time, $row->borrow_date);
            $returnDate = $row->return_date ? Carbon::parse($row->return_date)->format('d M Y') : null;
            $returnTime = $formatTime($row->return_time, $row->return_date);

            return [
                'borrower_name' => $row->borrower_name,
                'officer_name' => $row->officer_name,
                'borrowed_date' => $borrowDate ? trim($borrowDate . ' ' . ($borrowTime ?: '')) : '-',
                'returned_date' => $returnDate ? trim($returnDate . ' ' . ($returnTime ?: '')) : '-',
                'status' => $row->status,
                'returned_condition' => $row->returned_condition,
                'notes' => $row->notes,
                'created_at' => $row->created_at,
            ];
        })->values();
    }

    private function runOptimizedNoCache(int $equipmentId, int $perPage, int $page): void
    {
        $formatTime = fn ($time, $fallbackDate = null) => $this->formatTime($time, $fallbackDate);

        $details = BorrowingDetail::query()
            ->where('borrowing_details.equipment_id', $equipmentId)
            ->join('borrowing_transactions', 'borrowing_transactions.id', '=', 'borrowing_details.transaction_id')
            ->leftJoin('users as borrowers', 'borrowers.id', '=', 'borrowing_transactions.borrower_id')
            ->leftJoin('users as officers', 'officers.id', '=', 'borrowing_transactions.officer_id')
            ->orderByDesc('borrowing_transactions.borrow_date')
            ->orderByDesc('borrowing_transactions.id')
            ->select([
                'borrowing_details.notes',
                'borrowing_details.created_at',
                'borrowing_transactions.id as transaction_id',
                'borrowing_transactions.borrow_date',
                'borrowing_transactions.borrow_time',
                'borrowing_transactions.status',
                'borrowers.name as borrower_name',
                'officers.name as officer_name',
            ])
            ->paginate($perPage, ['*'], 'page', $page);

        $transactionIds = collect($details->items())
            ->pluck('transaction_id')
            ->filter()
            ->values();

        $returnsByTransaction = collect();

        if ($transactionIds->isNotEmpty()) {
            $returnsByTransaction = DB::table('return_transactions')
                ->leftJoin('return_details', function ($join) use ($equipmentId) {
                    $join->on('return_details.return_transaction_id', '=', 'return_transactions.id')
                        ->where('return_details.equipment_id', '=', $equipmentId);
                })
                ->whereIn('return_transactions.borrowing_transaction_id', $transactionIds)
                ->select([
                    'return_transactions.borrowing_transaction_id',
                    'return_transactions.return_date',
                    'return_transactions.return_time',
                    'return_details.returned_condition',
                ])
                ->get()
                ->keyBy('borrowing_transaction_id');
        }

        collect($details->items())->map(function ($row) use ($formatTime, $returnsByTransaction) {
            $borrowDate = $row->borrow_date ? Carbon::parse($row->borrow_date)->format('d M Y') : null;
            $borrowTime = $formatTime($row->borrow_time, $row->borrow_date);

            $returnInfo = $returnsByTransaction->get($row->transaction_id);
            $returnDate = $returnInfo?->return_date ? Carbon::parse($returnInfo->return_date)->format('d M Y') : null;
            $returnTime = $formatTime($returnInfo?->return_time, $returnInfo?->return_date);

            return [
                'borrower_name' => $row->borrower_name,
                'officer_name' => $row->officer_name,
                'borrowed_date' => $borrowDate ? trim($borrowDate . ' ' . ($borrowTime ?: '')) : '-',
                'returned_date' => $returnDate ? trim($returnDate . ' ' . ($returnTime ?: '')) : '-',
                'status' => $row->status,
                'returned_condition' => $returnInfo?->returned_condition,
                'notes' => $row->notes,
                'created_at' => $row->created_at,
            ];
        })->values();
    }

    private function runOptimizedWithCache(int $equipmentId, int $perPage, int $page, string $cacheKey): void
    {
        Cache::remember($cacheKey, now()->addSeconds(30), function () use ($equipmentId, $perPage, $page) {
            $this->runOptimizedNoCache($equipmentId, $perPage, $page);
            return true;
        });
    }

    private function formatTime($time, $fallbackDate = null): ?string
    {
        if ($time) {
            return substr((string) $time, 0, 5);
        }

        if ($fallbackDate) {
            try {
                return Carbon::parse($fallbackDate)->format('H:i');
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }

    private function measure(callable $callback): float
    {
        $start = microtime(true);
        $callback();
        $end = microtime(true);

        return round(($end - $start) * 1000, 3);
    }

    private function formatStats(string $label, array $times): array
    {
        sort($times);
        $count = count($times);
        $p95Index = (int) ceil($count * 0.95) - 1;
        $p95Index = max(0, min($p95Index, $count - 1));

        return [
            $label,
            number_format($this->average($times), 3),
            number_format($times[$p95Index] ?? 0, 3),
            number_format(min($times), 3),
            number_format(max($times), 3),
        ];
    }

    private function average(array $times): float
    {
        $count = count($times);
        if ($count === 0) {
            return 0;
        }

        return array_sum($times) / $count;
    }
}
