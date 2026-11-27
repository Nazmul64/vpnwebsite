<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FreePublicServerSyncService;

class SyncFreeServersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vpn:sync-free-servers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync live free worldwide public VPN test servers into the database';

    /**
     * Execute the console command.
     */
    public function handle(FreePublicServerSyncService $syncService)
    {
        $this->info('Starting sync of worldwide free public VPN servers...');
        $result = $syncService->sync();

        $this->info("Successfully synced {$result['total_synced']} public servers:");
        foreach ($result['servers'] as $srv) {
            $this->line("  ✓ {$srv}");
        }

        if (!empty($result['errors'])) {
            $this->warn("Warnings/Errors encountered:");
            foreach ($result['errors'] as $err) {
                $this->error("  ✗ {$err}");
            }
        }

        return Command::SUCCESS;
    }
}
