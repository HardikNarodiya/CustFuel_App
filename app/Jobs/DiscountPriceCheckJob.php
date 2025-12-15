<?php

namespace App\Jobs;

use App\Helper\EmailHelper;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DiscountPriceCheckJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    use OtherTrait;
    private $customerRepo;
    private $siteListRepo;
    public function __construct() {}

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(
        CustomerDetailsInterface $customerDetailsInterface,
        SiteListInterface $siteListInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->siteListRepo = $siteListInterface;
        try {
            $finalArray = [];
            $isfound = true;
            $day = date('d'); // get day of month (01, 02, ..., 31)            

            //if you want to get result of today then just put current day in this array.
            if (in_array($day, ['01', '02', '15', '28'])) {
                $sitelist = $this->siteListRepo->SelectAll($isfound);
                if ($sitelist) {
                    foreach ($sitelist as $key => $site) {
                        $DiscountArray = $this->customerRepo->VerifyCustDiscountPrice($site, $isfound);
                        if (!empty($DiscountArray)) {
                            $DiscountArray = json_decode(json_encode($DiscountArray), true);
                            if (is_array($DiscountArray)) {
                                $finalArray = array_merge($finalArray, $DiscountArray);
                            } else {
                                $finalArray[] = $DiscountArray;
                            }
                        }
                    }
                    if (!empty($finalArray)) {
                        $SendArray = [];
                        $type = 6; // to send mail to  relcon users to verify discount price validation
                        $SendArray['emails'] = ['patelgaurav0754@gmail.com', 'hardik.narodiya@relconsystems.com', 'drashtifaldu55@gmail.com'];
                        $SendArray['finalarray'] = $finalArray;
                        $SendArray['template'] = 'emails.relcon.discountpricecheck';
                        $ExecuteEmail = EmailHelper::SendEmaildata($type, $SendArray);
                        if ($ExecuteEmail == null) {
                            echo ('Mail Send successfully');
                        } else {
                            // Log::alert($ExecuteEmail);
                            echo ($ExecuteEmail);
                        }
                    }
                }
            } else {
                echo ('Day is not match :- ' . $day);
                // Log::alert('Day is not match :- ' . $day);
            }
        } catch (Exception $ex) {
            $msg = $ex->getMessage();
            // Log::alert($msg);
            //$this->StoreException($ex);
        }
    }
}
