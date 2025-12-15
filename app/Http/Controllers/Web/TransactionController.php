<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $transactionsRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        TransactionsInterface $transactionsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->transactionsRepo = $transactionsInterface;
    }

    public function gettransactions(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            // $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            // $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                // if ($params['Start_Date'] > $params['End_Date']) {
                //     return response($this->GenerateResponse(442, [], 'Start Date Can Not Be Greater Than End Date'), 442);
                // }
                $result = $this->transactionsRepo->FindTxnByDate($params, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function gettransactionsbyorderno($orderno)
    {
        try {
            $isfound = true;
            $result = $this->transactionsRepo->FindTxnByOrderNo($orderno, $isfound);

            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, $result, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //for irregular transaction report
    public function getirregulartransactions(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));

            $result = $this->transactionsRepo->FindirregularTxnByDate($params, $isfound);
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            // $data = $result['data'];
            $data = $result;
            // Get the total number of elements in the array
            $totalElements = count($data);

            // Initialize a variable to store the previous data
            $previousData = null;
            $previousSite = null;
            $previousPump = null;
            $previousNozzle = null;

            $missingTotalizer = [];
            $changeValue = array();
            // Loop through the data
            foreach ($data as $key => $currentData) {

                $Start_Totalizer = $currentData['Start_Totalizer'];
                $CurrentSid = $currentData['Sid'];
                $CurrentPump = $currentData['Pump_No'];
                $CurrentNozzle = $currentData['Nozzle_No'];
                if ($previousSite !== $CurrentSid) {
                    $previousData = null;
                }
                if ($previousPump !== $CurrentPump) {
                    $previousData = null;
                }
                if ($previousNozzle !== $CurrentNozzle) {
                    $previousData = null;
                }
                if ($previousData !== null) {
                    $End_Totalizer = $currentData['End_Totalizer'];
                    $temp_end = $previousData - $End_Totalizer;
                    // Perform your comparison logic here, e.g., comparing specific keys
                    if ($temp_end > 1) {
                        $changeValue['id'] =   $currentData['id'];
                        $changeValue['Pump_No'] =   $currentData['Pump_No'];
                        $changeValue['Nozzle_No'] =   $currentData['Nozzle_No'];
                        $changeValue['Product_Name'] =   $currentData['Product_Name'];
                        $changeValue['Sid'] =   $currentData['Sid'];
                        $changeValue['Site_Name'] =   $currentData['Site_Name'];
                        $changeValue['Site_Id'] = $currentData['Site_Id'];
                        $changeValue['Transaction_Date'] = $currentData['Transaction_Date'];
                        $changeValue['PreviusEndTotalizer'] = $previousData;
                        $changeValue['TodayStartTotalizer'] =  $End_Totalizer;
                        $changeValue['diffrenceTotalizer'] = number_format($temp_end, 2, '.', '');

                        $missingTotalizer[] = $changeValue;
                    } else {
                    }
                }
                $previousPump = $currentData['Pump_No'];
                $previousNozzle = $currentData['Nozzle_No'];
                $previousSite = $currentData['Sid'];
                // Update the previous data for the next iteration
                $previousData = $Start_Totalizer;
            }
            return response($this->GenerateResponse(200, ['missingTotalizer' => $missingTotalizer], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
