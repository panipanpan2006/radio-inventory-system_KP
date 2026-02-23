<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PurgeOldAuditLogs extends Command
{
    protected $signature = 'system-logs:purge-old';

    protected $description = 'Delete system logs from previous months';

    public function handle(): int
    {
        $startOfCurrentMonth = Carbon::now()->startOfMonth();

        $deleted = AuditLog::where('created_at', '<', $startOfCurrentMonth)->delete();

        $this->info("Deleted {$deleted} old system logs.");

        return self::SUCCESS;
    }
}
