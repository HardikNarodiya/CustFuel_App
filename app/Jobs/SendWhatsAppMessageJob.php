<?php

namespace App\Jobs;

use App\Helper\APIHelper;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $type;
    protected $datawp;

    /**
     * Create a new job instance.
     */
    public function __construct($type, $datawp)
    {
        $this->type = $type;
        $this->datawp = $datawp;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        //execute whatsapp api to send message about (order,shift etc)..
        $whatsAppService = APIHelper::SendWPMessage($this->type, $this->datawp);
    }
}
