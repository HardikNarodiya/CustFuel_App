<?php

namespace App\Console\Commands;

use App\Jobs\DiscountPriceCheckJob;
use Illuminate\Console\Command;

class DiscountPriceCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'discount:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command is use to check(verify) that current plant price and customer discount price are match or not';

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
        DiscountPriceCheckJob::dispatch();
    }
}
