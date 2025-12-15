<?php

namespace App\Jobs;

use App\ORM_Model\ConnectionStatus\Methods\ConnectionInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use App\Helper\DateTimeHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LastConnectionCheckJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, OtherTrait;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // Log::info('Cron Job Started '  . date('Y-m-d H:i:s'));
            $sitelistRepo = resolve(SiteListInterface::class);
            $connectionRepo = resolve(ConnectionInterface::class);
            $site = $sitelistRepo->GetSiteWithConnection();
            $issaved = true;
            $wantreturn = false;
            for ($i = 0; $i < count($site); $i++) {
                $connection = $site[$i]['connection'];
                if ($connection == null) {
                } else {
                    $lastconnectiontime = '';
                    if (!empty($connection['lastConnection']) || $connection['lastConnection'] != null) {
                        $lastconnectiontime = $connection['lastConnection'];
                        //exceptional Project Required chnage date time
                        // $currentdatetime = date('Y-m-d H:i:s', strtotime('-3 hours -30 minutes'));

		       $currentdatetime = DateTimeHelper::ZambiaDateTime();
                        $diff = abs(strtotime($currentdatetime) - strtotime($lastconnectiontime));
                        if ($diff > 600) {    // 10 min
                            $params = [
                                'Sid' => $site[$i]['id'],
                                'Status' => 0
                            ];
                            $connectionRepo->Update($connection['id'], $params, $issaved, $wantreturn);
                            // if (!$issaved) {
                            //     throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $connection['id'] . " connection status update failed");
                            // }
                        }
                    } else {
                        $params = [
                            'Sid' => $site[$i]['id'],
                            'Status' => 0
                        ];
                        $connectionRepo->Update($connection['id'], $params, $issaved, $wantreturn);
                        // if (!$issaved) {
                        //     throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $connection['id'] . " connection status update failed");
                        // }
                    }
                }
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
        }
    }
}
