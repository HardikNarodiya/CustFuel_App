<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\TransactionRequest;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Support\Facades\Redis;

class ROTransactionsController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $transactionsRepo;
    private $pumpListRepo;
    private $syncRecordRepo;
    private $shiftEndManualRepo;
    private $ordermasterRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        TransactionsInterface $transactionsInterface,
        PumpListInterface $pumpListInterface,
        SyncRecordInterface $syncRecordInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        OrderMasterInterface $orderMasterInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->pumpListRepo = $pumpListInterface;
        $this->syncRecordRepo = $syncRecordInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->ordermasterRepo = $orderMasterInterface;
    }

    /**
     * Store Transactions
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-transaction/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROTransaction", 
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="array",
     *                 @OA\Items(
     *                     title="Transactions",
     *                     type="object",
     *                     @OA\Property(property="Transaction_Id", type="string", example=1),
     *                     @OA\Property(property="Transaction_Date", type="string", example="2022-02-15 14:31:25"),
     *                     @OA\Property(property="Pump_No", type="integer", example=1),
     *                     @OA\Property(property="Nozzle_No", type="integer", example=1),
     *                     @OA\Property(property="Tank_No",type="integer",example=1),
     *                     @OA\Property(property="Product_Name", type="string", example="HSD"),
     *                     @OA\Property(property="Unit_Price", type="number", example=100),	 
     *                     @OA\Property(property="Volume", type="number", example=5),	 
     *                     @OA\Property(property="Amount", type="number", example=500),	 
     *                     @OA\Property(property="Start_Totalizer", type="number", example=0),	 
     *                     @OA\Property(property="End_Totalizer", type="number", example=5),	 
     *                     @OA\Property(property="MOP", type="string", example="Cash"),	 
     *                     @OA\Property(property="DSM_No", type="integer", example=7),	 
     *                     @OA\Property(property="Preset_Type", type="integer", example=2),	 
     *                     @OA\Property(property="Preset_Value", type="number", example=5),	 
     *                     @OA\Property(property="Vehicle_No", type="string", example="GJ06AB1234"),
     *                     @OA\Property(property="Depo_No", type="string", example="SITE001"),
     *                     @OA\Property(property="Driver_Id", type="string", example="1"),
     *                     @OA\Property(property="Route_Id", type="string", example="1"),
     *                     @OA\Property(property="Route_Id2", type="string", example="2"),
     *                     @OA\Property(property="Route_Id3", type="string", example="3"),
     *                     @OA\Property(property="TotalRouteKm", type="string", example="10"),
     *                     @OA\Property(property="Tag_Id", type="string", example="0"),
     *                     @OA\Property(property="Odometer", type="number", example=0),
     *                     @OA\Property(property="Previous_Odometer", type="number", example=0),	 
     *                     @OA\Property(property="Mobile_No", type="string", example="9999999999"),	 
     *                     @OA\Property(property="Vat_Amount", type="number", example=50),	
     *                     @OA\Property(property="Sale_Tax", type="number", example=20),	
     *                     @OA\Property(property="Vehicle_Type", type="integer", example=2)
     *                 )
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="success",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Success")
     *          )
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="invalid",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Fail"),
     *          )
     *      )
     * )
     */

    function storetransactions(TransactionRequest $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            // $redisput = Redis::set('FetchFccData', 'gaurav');
          //  $redis = Redis::get('FetchFccData1');
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $data = $params[$i];
                    $data['Sid'] = $site['id'];
                    $data['Site_Id'] = $rocode;

                    // new development (20112024)
                    // find last shift_id to store trx from which shift (if it's working then keep it other wise remove)
                    $findShiftData = [
                        'Sid' => $site['id'],
                        'Transaction_Date' => $data['Transaction_Date']
                    ];
                    //find shift id based on transaction date
                    //using transaction date between shift open time and close time find shift id (09062025)
                    $FindLastShiftId = $this->shiftEndManualRepo->GetShiftIdByTrxDate($findShiftData, $isfound);
                    if ($FindLastShiftId != null) {
                        $data['Shift_Id'] = $FindLastShiftId['Shift_Id'];
                    }
                    $finddata = [
                        'Sid' => $site['id'],
                        'Transaction_Id' => $data['Transaction_Id']
                    ];
                    //Find only MOP of CREDIT Order Trx and check Order is from Relcon Side or Karan Side(28022025)
                    if (strtoupper($data['MOP']) === 'CREDIT') {
                        $isfound = true;
                        $data['MOP_Data3'] = 2; //Sotre Order IsLocal(Relcon's) or Karan's (1=>local, 2=>karan) (28022025)                        
                        $findOrer = ['Site_Id' => $data['Site_Id'], 'Order_No' => $data['Depo_No']];
                        $existingdatacheck = $this->ordermasterRepo->FindOrderWithCustDiscount($findOrer, $isfound);
                        if (count($existingdatacheck) > 0) {
                            $existingdatacheck = json_decode(json_encode($existingdatacheck), true);
                            $data['Discount_Value'] = (int)$existingdatacheck[0]['customer_discount'];
                            $data['MOP_Data3'] = 1; //Sotre Order IsLocal(Relcon's) or Karan's (1=>local, 2=>karan) (28022025)
                        }
                    }
                    //Find Only CARD Trx For Update If 'TING' to 'TINGG' until settle FCC side (13052025)
                    if (strtoupper($data['MOP']) === 'CARD') {
                        if (strtoupper($data['Depo_No']) == 'TING') {
                            $data['Depo_No'] = 'TINGG';
                        }
                    }
                    $result = $this->transactionsRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Transaction_Id ' . $data['Transaction_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        $MOP = strtoupper($result['MOP']);
                        //if existing trx's MOP is CREDTI then do not update it, just skip and send 200 response(issue from Fcc side so we just do it...)(Gaurav(02042025))
                        if ($MOP != "CREDIT") {
                            // update Transaction
                            // $data['Modified_Date'] = date('Y-m-d H:i:s');
                            $update = $this->transactionsRepo->Update($result['id'], $data, $issaved, $wantreturn);
                            if (!$issaved) {
                                $code = 501;
                                $message = "Model Exception : " . __METHOD__ . " exception for Transaction id : " .  $data['Transaction_Id'] . " Transaction update failed";
                                break;
                            }
                        }
                        $message = "Transaction Updated Successfully";
                    } else {
                        //save Transaction
                        // $data['Created_Date'] = date('Y-m-d H:i:s');
                        $save = $this->transactionsRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Transaction";
                            break;
                        }
                        $message = "Transaction Saved Successfully";
                    }

                    // Sync Record -
                    // If Transaction done on other depo/site (Site Depo no and Transaction Depo no is different then save to sync record)-
                    // if ($data['Depo_No'] != "") {
                    //     if ($site['Depo_No'] != $data['Depo_No']) {
                    //         //find site id by depo no-
                    //         $finddata = [
                    //             'Depo_No' => $data['Depo_No']
                    //         ];
                    //         $destSite = $this->siteListRepo->FindFirstByArgument($finddata, $isfound);
                    //         if (!$isfound) {
                    //             $code = 442;
                    //             $message = 'SyncTxnStoreStatus: Depo No ' . $data['Depo_No'] . ' find failed';
                    //             break;
                    //         } else if (count($destSite) == 0 && $isfound) {
                    //             $code = 442;
                    //             $message = 'SyncTxnStoreStatus: Depo No ' . $data['Depo_No'] . ' not found';
                    //             break;
                    //         }

                    //         $savedata = [
                    //             'Sid' => $site['id'],
                    //             'Source_SiteId' => $site['Site_Id'],
                    //             'Record_Type' => 2,                 // 2 for transaction, 1 for driver, 0 for vehicle, 3 for route, 4 for depo
                    //             'Record_Id' => $data['Transaction_Id'],
                    //             'Dest_SiteId' => $destSite['Site_Id'],
                    //             'Sync' => 0,
                    //             'ReceivedDate' => date('Y-m-d H:i:s')
                    //         ];
                    //         $save = $this->syncRecordRepo->Save($savedata, $issaved, $wantreturn);
                    //         if ($save === null && !$issaved || !$issaved) {
                    //             $code = 501;
                    //             $message = "Model Exception : " . __METHOD__ . " exception saving sync transaction record";
                    //             break;
                    //         }
                    //     }
                    // }
                }
                if ($code == 200) {
                    return response($this->GenerateResponse(200, [], $message), 200);
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
