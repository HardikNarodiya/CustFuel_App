<?php

namespace App\Console\Commands;

use App\Jobs\PriceScheduleJob;
use Illuminate\Console\Command;

class PriceScheduleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'price:schedule';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'using this command Price update on schedule date time';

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
        PriceScheduleJob::dispatch();
    }
}
