<?php

namespace App\Console\Commands;

use App\Jobs\LastConnectionCheckJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ValidateSiteConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'site:connection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Log::info("Cron is working fine!");
        LastConnectionCheckJob::dispatch();
    }
}
