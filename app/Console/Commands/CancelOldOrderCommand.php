<?php

namespace App\Console\Commands;

use App\Jobs\CancelOldOrderJob;
use Illuminate\Console\Command;

class CancelOldOrderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cancel:oldorders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'using this command cancel orders that are older than 5 days';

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
       CancelOldOrderJob::dispatch();
    }
}
