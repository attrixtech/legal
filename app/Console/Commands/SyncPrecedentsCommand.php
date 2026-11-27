<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AwsJudgmentSyncService;

class SyncPrecedentsCommand extends Command
{
    protected $signature = 'precedents:sync {--year=2025} {--limit=25}';
    protected $description = 'Sync public Supreme Court judgments metadata from AWS Open Data S3';

    public function handle(AwsJudgmentSyncService $syncService): int
    {
        $year = (int) $this->option('year');
        $limit = (int) $this->option('limit');

        $this->info("Syncing up to {$limit} judgments from AWS Open Data (Year: {$year})...");

        try {
            $result = $syncService->syncSupremeCourt($year, $limit);
            $this->info("Done! Synced: {$result['synced']}, Skipped: {$result['skipped']}");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Sync failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
