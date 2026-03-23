<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Profile;
use Throwable;

class SyncProfiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:profiles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize profiles with remote API and mark synced records.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       //pull here 
    }

    /**
     * Log message with timestamp.
     */
    protected function logMessage($log, $message)
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        fwrite($log, "[$timestamp] $message" . PHP_EOL);
    }
}
