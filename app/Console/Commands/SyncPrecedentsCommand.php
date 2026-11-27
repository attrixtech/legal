<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AwsJudgmentSyncService;

class SyncPrecedentsCommand extends Command
{
    protected $signature = 'precedents:sync {--court=supreme_court} {--year=2025} {--limit=25} {--type=} {--keyword=}';
    protected $description = 'Sync public Supreme Court or State High Court judgments metadata from AWS Open Data S3';

    public function handle(AwsJudgmentSyncService $syncService): int
    {
        $court = (string) $this->option('court');
        $year = (int) $this->option('year');
        $limit = (int) $this->option('limit');
        $type = $this->option('type') ?: null;
        $keyword = $this->option('keyword') ?: null;

        $this->info("Syncing up to {$limit} judgments from AWS Open Data (Court: {$court}, Year: {$year})...");

        try {
            $result = $syncService->sync($court, $year, $limit, $type, $keyword);
            $this->info("Done! Synced: {$result['synced']}, Skipped: {$result['skipped']}");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Sync failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
