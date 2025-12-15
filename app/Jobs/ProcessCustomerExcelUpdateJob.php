<?php

namespace App\Jobs;

use App\Http\Controllers\Web\CustomerController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class ProcessCustomerExcelUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
   
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $request = new Request();
        $request->replace($this->data);

        // Now call the controller method that processes the update
        app(CustomerController::class)->Updatecustomerwithexcel($request);
    }
}
