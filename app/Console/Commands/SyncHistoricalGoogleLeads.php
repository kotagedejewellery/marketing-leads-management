<?php

namespace App\Console\Commands;

use App\Services\GoogleSheetSyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SyncHistoricalGoogleLeads extends Command
{
    protected $signature = 'leads:sync-historical-google-sheets';

    protected $description = 'Read registered historical monthly spreadsheets without automatically archiving leads';

    public function handle(GoogleSheetSyncService $sync): int
    {
        $failed = false;
        $sources = DB::table('branch_monthly_sheets')->where('period', '<', now('Asia/Jakarta')->format('Y-m'))->orderBy('id')->get(['id', 'branch_id']);
        foreach ($sources as $source) {
            try {
                $summary = $sync->syncMonthly(null, (int) $source->branch_id, (int) $source->id);
                $failed = $failed || $summary['failed'] > 0 || $summary['partial'] > 0;
            } catch (RuntimeException $exception) {
                $this->error($exception->getMessage());
                $failed = true;
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
