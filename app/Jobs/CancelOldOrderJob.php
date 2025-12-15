<?php

namespace App\Jobs;

use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Tools\OtherTrait;
use Exception;

class CancelOldOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, OtherTrait;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    use OtherTrait;
    private $ordermasterRepo;
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(
        OrderMasterInterface $orderMasterInterface
    ) {
        try {
            $issaved = true;
            $this->ordermasterRepo = $orderMasterInterface;

            $canceloldorder = $this->ordermasterRepo->CancelOlderOrdersBycron($issaved);
        } catch (Exception $ex) {
            $this->StoreException($ex);
        }
    }
}
