<?php

namespace App\Console\Commands;

use App\Jobs\WpMsgShiftCloseJob;
use Illuminate\Console\Command;

class WpMsgShiftCloseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shift:message';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a WhatsApp message for the pending shift in close';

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
        WpMsgShiftCloseJob::dispatch();
    }
}
