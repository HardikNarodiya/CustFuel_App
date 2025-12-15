<?php

namespace App\Console\Commands;

use App\Jobs\TallySalesDataJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TallyDataSaveCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'save:tallydata';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Save Tally Sales Data in DB';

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
        TallySalesDataJob::dispatch();
    }
}
