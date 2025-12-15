<?php

namespace App\Jobs;

use App\Helper\APIHelper;
use App\Helper\DateTimeHelper;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualRepo;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Exception;

class WpMsgShiftCloseJob implements ShouldQueue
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
            $shiftEndManualRepo = resolve(ShiftEndManualRepo::class);
            $siteListRepo = resolve(SiteListInterface::class);
            $userRepo = resolve(UsersInterface::class);
            $datetime = DateTimeHelper::ZambiaDateTime();
            $araytime = explode(" ", $datetime);
            $time = $araytime[1];
            $isfound = true;
            $ismrng = false;
            if ($time == "09:00:00") { // morning msg 
                $ismrng = true;
                $pendingsitesforclosure = $shiftEndManualRepo->GetAllLastOpenShifts($ismrng, $isfound);
                $array_sites = array_column($pendingsitesforclosure, 'Site_Id');
                for ($i = 0; $i < count($pendingsitesforclosure); $i++) {
                    if ($pendingsitesforclosure[$i]['Sid'] == 12) { // Lab site is no more used so skip this
                        continue;
                    }
                    $sitedata = $siteListRepo->FindByROCode($pendingsitesforclosure[$i]['Site_Id'], $isfound);
                    $datawp = [
                        'Site_Id' => $pendingsitesforclosure[$i]['Site_Id'],
                        'Shift_Id' => $pendingsitesforclosure[$i]['Shift_Id'],
                        'Open_Time' => $pendingsitesforclosure[$i]['Open_Time'],
                        'Mobile_No' => $sitedata['Mobile_No']
                    ];
                    //For Send Wp MSG
                    $type = 5; // for shift close
                    if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                        // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                        //New developed using queue send wpmsg(Gaurav (04032025))
                        // Dispatch Wp message job to the queue
                        SendWhatsAppMessageJob::dispatch($type, $datawp);
                    }
                }

                $adminuser = $userRepo->FindKaranMobileNo($isfound);
                $string_sites = implode(',', $array_sites);
                $type = 6; //for admin user msg of all pending sites for closure
                $datawp = [
                    'Site_Id' => $string_sites,
                    'Mobile_No' => $adminuser['Mobile_No']
                ];
                if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                    // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                    //New developed using queue send wpmsg(Gaurav (04032025))
                    // Dispatch Wp message job to the queue
                    SendWhatsAppMessageJob::dispatch($type, $datawp);
                }
            }

            if ($time == "17:00:00") { // evening msg 
                $pendingsitesforclosure = $shiftEndManualRepo->GetAllLastOpenShifts($ismrng, $isfound);
                $array_sites = array_column($pendingsitesforclosure, 'Site_Id');
                for ($i = 0; $i < count($pendingsitesforclosure); $i++) {
                    if ($pendingsitesforclosure[$i]['Sid'] == 12) { // Lab site is no more used so skip this
                        continue;
                    }
                    $sitedata = $siteListRepo->FindByROCode($pendingsitesforclosure[$i]['Site_Id'], $isfound);
                    $datawp = [
                        'Site_Id' => $pendingsitesforclosure[$i]['Site_Id'],
                        'Shift_Id' => $pendingsitesforclosure[$i]['Shift_Id'],
                        'Open_Time' => $pendingsitesforclosure[$i]['Open_Time'],
                        'Mobile_No' => $sitedata['Mobile_No']
                    ];
                    //For Send Wp MSG
                    $type = 5; // for shift close
                    if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                        // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                        //New developed using queue send wpmsg(Gaurav (04032025))
                        // Dispatch Wp message job to the queue
                        SendWhatsAppMessageJob::dispatch($type, $datawp);
                    }
                }

                $adminuser = $userRepo->FindKaranMobileNo($isfound);
                $string_sites = implode(',', $array_sites);
                $type = 6; //for admin user msg of all pending sites for closure
                $datawp = [
                    'Site_Id' => $string_sites,
                    'Mobile_No' => $adminuser['Mobile_No']
                ];
                if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                    // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                    //New developed using queue send wpmsg(Gaurav (04032025))
                    // Dispatch Wp message job to the queue
                    SendWhatsAppMessageJob::dispatch($type, $datawp);
                }
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
        }
    }
}
