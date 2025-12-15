<?php

namespace App\Http\Controllers\Web;

use App\Helper\APIHelper;
use App\Helper\CommonHelper;
use App\Helper\DateTimeHelper;
use App\Helper\ImageHelper;
use App\Helper\SessionHelper;
use App\Helper\TransactionNoHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Maintenance\TallyDataMaintainController;
use App\Jobs\SendWhatsAppMessageJob;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\ORM_Model\TankChart\Methods\TankChartInterface;

use App\Tools\OtherTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class OperationController extends Controller
{

    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $shiftEndManualRepo;
    private $transactionsRepo;
    private $nozzlelistRepo;
    private $pumplistRepo;
    private $productlistRepo;
    private $UsermasterRepo;
    private $tankListRepo;
    private $tallyDataRepo;
    private $auditTrailsRepo;
    private $ordermasterRepo;
    private $customerRepo;
    private $vehicleDetailsRepo;
    private $customerledgerRepo;
    private $shiftInventoryRepo;
    private $userRepo;
    private $tankChartRepo;
    private $priceChangeRepo;
    private $divisionListRepo;
    private $deliveryDataManualRepo;
    private $invoicedataRepo;

    public function __construct(
        SiteListInterface $siteListInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        TransactionsInterface $transactionsInterface,
        NozzleListInterface $nozzleListInterface,
        ProductListInterface $productListInterface,
        UserMasterInterface $userMasterInterface,
        TallyDataInterface $tallyDataInterface,
        TankListInterface $tankListInterface,
        AuditTrailsInterface $auditTrailsInterface,
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        VehicleDetailsInterface $vehicleDetailsInterface,
        CustomerLedgerInterface $customerLedgerInterface,
        ShiftInventoryInterface $shiftInventoryInterface,
        UsersInterface $userInterface,
        TankChartInterface $tankChartInterface,
        PriceChangeInterface $priceChangeInterface,
        DivisionListInterface $divisionListInterface,
        PumpListInterface $pumpListInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        InvoiceDataInterface $invoiceDataInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->nozzlelistRepo = $nozzleListInterface;
        $this->productlistRepo = $productListInterface;
        $this->UsermasterRepo = $userMasterInterface;
        $this->tallyDataRepo = $tallyDataInterface;
        $this->tankListRepo = $tankListInterface;
        $this->auditTrailsRepo =  $auditTrailsInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->vehicleDetailsRepo =  $vehicleDetailsInterface;
        $this->customerledgerRepo = $customerLedgerInterface;
        $this->shiftInventoryRepo = $shiftInventoryInterface;
        $this->userRepo = $userInterface;
        $this->tankChartRepo = $tankChartInterface;
        $this->priceChangeRepo = $priceChangeInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->pumplistRepo = $pumpListInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->invoicedataRepo = $invoiceDataInterface;
    }
    // Auto sites Shift-end functions=====================================================================================================
    //Working from (16092024)
    public function GetSiteShiftData($siteId)
    {
        try {
            $message = '';
            $isfound = true;
            $ShiftData = [];
            $ShiftList = [];
            //Fcc Side Redis Live data
            $site = $this->siteListRepo->FindByROCode($siteId, $this->issuccess);
            //check if site is in manual mode or not  from sitelist
            if ($site['isManual'] == 0) {
                //Find Shift Available list from db
                $ShiftList = $this->shiftEndManualRepo->GetClosedShiftBySite($siteId, $isfound);
                $ShiftDetailsKey = 'KARANSHIFT_' . $siteId;
                if (Redis::connection()->isConnected()) {
                    $Shiftjson = Redis::get($ShiftDetailsKey);
                    if ($Shiftjson != null) {
                        $ShiftArray = json_decode($Shiftjson, true);
                        $RedisDate = date("Y-m-d H:i:s", strtotime($ShiftArray['updatedDate']));
                        $currentDateTime = date("Y-m-d H:i:s");
                        $interval = abs(strtotime($RedisDate) - strtotime($currentDateTime));
                        if ($interval < 30) { // check 30 sec interval
                            $shiftOpenTime  = $ShiftArray['shiftOpenTime'];
                            $shiftdate = date("Y-m-d H:i:s", strtotime($shiftOpenTime));
                            $ShiftData[0] = [
                                'Sid' => $site['id'],
                                'Site_Id' => $siteId,
                                'Shift_Id' => $ShiftArray['shiftNo'], //Add (+ 1) For Generate New Shift
                                'Shift_No' => $ShiftArray['shiftDayNo'],
                                'Open_Time' =>  $shiftdate, //$params['Close_Time'],
                                'Close_Time' => null,
                                'Status' => 0
                            ];
                        }
                    }
                    //Fcc Side Shift data finish
                    if ($ShiftData === null || $ShiftData === []) {
                        return response($this->GenerateResponse(200, ['isManual' => $site['isManual'], 'LatestShift' => $ShiftData, 'ShiftList' => $ShiftList, 'message' => 'Latest Shift Data Not Availble'], '', true), 200);
                    }
                    return response($this->GenerateResponse(200, ['isManual' => $site['isManual'], 'LatestShift' => $ShiftData, 'ShiftList' => $ShiftList, 'message' => ''], '', true), 200);
                } else {
                    $ShiftList = $this->shiftEndManualRepo->GetClosedShiftBySite($siteId, $isfound);
                    return response($this->GenerateResponse(200, ['isManual' => $site['isManual'], 'LatestShift' => $ShiftData, 'ShiftList' => $ShiftList, 'message' => 'Latest Shift Data Not Available'], '', true), 200);
                }
            } else {
                // site  is in Manual Mode                
                $ShiftData = $this->shiftEndManualRepo->GetShiftBySite($siteId, $isfound);
                $ShiftList = $this->shiftEndManualRepo->GetClosedShiftBySite($siteId, $isfound);
                return response($this->GenerateResponse(200, ['isManual' => $site['isManual'], 'LatestShift' => $ShiftData, 'ShiftList' => $ShiftList, 'message' => ''], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Working from (16092024) (This is for According to  Redis Data save)
    public function RedisShiftEndSave(Request $request)
    {
        try {
            // $isfound = true;
            $params = $request->except('_method', '_token');

            $currentTimestamp = Carbon::now()->getTimestampMs();
            $ShiftDetailsKey = 'KARANSHIFTEND_' . $params['Site_Id'] . '_' . $currentTimestamp;
            $sitedata = [
                'site_id' => $params['Site_Id'],
                'date' => date('Y-m-d H:i:s'),
            ];
            $RedisData = json_encode($sitedata);
            $redis = Redis::set($ShiftDetailsKey, $RedisData);
            return response($this->GenerateResponse(200, [], 'Shift End Successfully...'), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Manual site shift-end function =======================================================================================================

    //Working from (18092024) (This is for According to  Manually Data save)
    public function NewShiftStartManualSave(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            //check if site is in manual mode or not  from sitelist
            if ($site['isManual'] === 1) {
                //Find Pump and Tank Details from Nozzle List
                $FindData = ['Site_Id' => $params['Site_Id']];
                $FindPumpTankData = $this->nozzlelistRepo->FindByArgument($FindData, $isfound);
                //Set Pump and Tank Array
                $pumplist = [];
                $tanklist = [];
                $tankNoSet = []; // This will keep track of unique Tank_No values
                foreach ($FindPumpTankData as $row) {
                    // Pump array
                    $pumpArray = [
                        'DU_No' => $row['DU_No'],
                        'Pump_No' => $row['Pump_No'],
                        'Nozzle_No' => $row['Nozzle_No'],
                        'Product_No' => $row['Product_No'],
                        'Start_Totalizer' => '', // 
                        'End_Totalizer' => '',    // 
                        'isStartReadonly' => false, //This is for start Tot textbox enable/disable
                        'isEndReadonly' => true //This is for end Tot textbox enable/disable
                    ];
                    $pumplist[] = $pumpArray;

                    //Tank Array
                    // Check for duplicate Tank_No and store only if not already added
                    if (!in_array($row['Tank_No'], $tankNoSet)) {
                        $tankArray = [
                            'Tank_No' => $row['Tank_No'],
                            'Ini_Volume' => '',  // You can set an initial volume if needed
                            'Ini_Final_Volume' => '',  // You can set an initial Final volume if needed ()
                            'Start_Volume' => '',
                            'End_Volume' => '',
                            'isStartReadOnly' => false, //This is for textbox enable/disable
                            'isEndReadOnly' => true //This is for textbox enable/disable
                        ];
                        $tanklist[] = $tankArray;
                        $tankNoSet[] = $row['Tank_No']; // Add to set to prevent duplicates
                    }
                }
                return response($this->GenerateResponse(200, ['Pumplist' => $pumplist, 'Tanklist' => $tanklist, 'Site_Id' => $params['Site_Id']], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function FetchSiteShiftByRowId(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $ShiftRowData = [];
            $AttendantList = [];
            $data = ['Site_Id' => $params['Site_Id']];
            $user = Auth::guard('admin')->user();
            $AttendantList = $this->UsermasterRepo->FindByArgument($data, $isfound);
            if ($AttendantList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }

            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            //if manual site first shift start
            if ($params['Row_Id'] == 0) {
                //Execute When site is in Maual Mode
                $isfound = true;
                //check if site is in manual mode or not  from sitelist
                if ($site['isManual'] === 1) {
                    //Find Pump and Tank Details from Nozzle List                    
                    $FindPumpTankData = $this->nozzlelistRepo->GetSitePumpDetails($params['Site_Id'], $isfound);
                    //Set Pump and Tank Array
                    $pumplist = [];
                    $tanklist = [];
                    $tankNoSet = []; // This will keep track of unique Tank_No values
                    foreach ($FindPumpTankData as $row) {
                        // Pump array
                        $pumpArray = [
                            'DU_No' => $row['DU_No'],
                            'Pump_No' => $row['Pump_No'],
                            'Nozzle_No' => $row['Nozzle_No'],
                            'Product_No' => $row['Product_No'],
                            'Product_Name' => ucfirst($row['Product_Name']),
                            'Start_Totalizer' => '', // 
                            'End_Totalizer' => '',    // 
                            'Difference_Tot' => '',    // (End_Tot - Start-Tot) 
                            'Attendant' => '',    // 
                            'isStartReadonly' => false, //This is for start Tot textbox enable/disable
                            'isEndReadonly' => true //This is for end Tot textbox enable/disable
                        ];
                        $pumplist[] = $pumpArray;
                    }
                    //Tank Array (change logi of find tank)(07012025)
                    $tankData = $this->tankListRepo->GetTankBySiteId($params['Site_Id'], $isfound);
                    // Check for duplicate Tank_No and store only if not already added
                    foreach ($tankData as $row) {
                        if (!in_array($row['Tank_No'], $tankNoSet)) {
                            $tankArray = [
                                'Tank_No' => $row['Tank_No'],
                                'Ini_Volume' => '',  // You can set an initial volume if needed ()
                                'Ini_Final_Volume' => '',  // You can set an initial Final volume if needed ()
                                'Start_Volume' => '',
                                'End_Volume' => '',
                                'Product_No' => $row['Product_No'],
                                'Product_Name' => ucfirst($row['Product_Name']),
                                'isStartReadonly' => false, //This is for textbox enable/disable
                                'isEndReadonly' => true //This is for textbox enable/disable
                            ];
                            $tanklist[] = $tankArray;
                            $tankNoSet[] = $row['Tank_No']; // Add to set to prevent duplicates
                        }
                    }
                    // }
                    //find pump test for site -- add logic if needed
                    // $siteid = $params['Site_Id'];
                    // $isfound = true;
                    // $ispumptest = $this->siteListRepo->GetPumptestBySiteid($siteid, $isfound);
                    // if (count($ispumptest) > 0) {
                    //     $pumptest = $ispumptest[0]['isPumptest'];
                    // }
                    //find dip arrays for tanks
                    $sid = $site['id'];
                    $diplistalltank = $this->tankChartRepo->GetTankChartAllTankBySid($sid, $isfound);
                    $array_alltankdiplist = [];
                    for ($l = 0; $l < count($diplistalltank); $l++) {
                        $array_alltankdiplist[$l] = json_decode(json_encode($diplistalltank[$l]), true);
                    }
                    return response($this->GenerateResponse(200, ['isManual' => $site['isManual'], 'isTankchartAvl' => $site['isTankchartAvl'],  'Pumplist' => $pumplist, 'Tanklist' => $tanklist, 'Site_Id' => $params['Site_Id'], 'Sid' => $site['id'], 'AttendantList' => $AttendantList, 'diplistalltank' => $array_alltankdiplist], '', true), 200);
                }
            } else {

                //if manual site shift End (identify by if row id is available =>it means already shift start )
                $FindData = ['id' => $params['Row_Id']];
                $ShiftRowData = $this->shiftEndManualRepo->FindByArgument($FindData, $isfound);
                if ($ShiftRowData === null || $ShiftRowData == []) {
                    return response($this->GenerateResponse(442, [], "Ro Data Not Availble"), 442);
                }
                // Decode the existing Pump_Json
                $existingPumpJson = json_decode($ShiftRowData[0]['Pump_Json'], true);
                $existingTankJson = json_decode($ShiftRowData[0]['Tank_Json'], true);
                // This logic is build for if New Tank Or Pump add  then this new item add in to existing array (23102024)
                // ======================================================================================================
                //Find Pump and Tank Details from Nozzle List (it is use if New Pump or tank added)                   
                $FindNewPump = $this->nozzlelistRepo->GetSitePumpDetails($params['Site_Id'], $isfound);
                $FindNewTank = $this->tankListRepo->GetTankBySiteId($params['Site_Id'], $isfound);

                //Add new pump into existing Pump array
                foreach ($FindNewPump as $newPump) {
                    $isNewPump = true;

                    // Check if this new pump already exists in the existing pump list
                    foreach ($existingPumpJson as $existingPump) {
                        if (
                            $newPump['DU_No'] === $existingPump['DU_No'] &&
                            $newPump['Pump_No'] === $existingPump['Pump_No'] &&
                            $newPump['Nozzle_No'] === $existingPump['Nozzle_No'] &&
                            $newPump['Product_No'] === $existingPump['Product_No']
                        ) {
                            $isNewPump = false;
                            break;
                        }
                    }
                    // If the pump does not exist in the existing list, add it to the updated list
                    if ($isNewPump) {
                        $pumpArray = [
                            'DU_No' => $newPump['DU_No'],
                            'Pump_No' => $newPump['Pump_No'],
                            'Nozzle_No' => $newPump['Nozzle_No'],
                            'Product_No' => $newPump['Product_No'],
                            'Product_Name' => ucfirst($newPump['Product_Name']),
                            'Start_Totalizer' => '0.00',
                            'End_Totalizer' => null,
                            'isStartReadonly' => false, // This is for textbox enable/disable 
                            'isEndReadonly' => true // This is for textbox enable/disable
                        ];

                        $existingPumpJson[] = $pumpArray;
                    }
                }

                //Add new tank into existing tank array
                $existingTankNos = array_column($existingTankJson, 'Tank_No');
                // Loop through new tanks
                foreach ($FindNewTank as $row) {
                    // Check if the current Tank_No from $FindNewTank is not in $existingTankJson
                    if (!in_array($row['Tank_No'], $existingTankNos)) {
                        // Add the new tank to $tanklist
                        $tankArray = [
                            'Tank_No' => $row['Tank_No'],
                            'Ini_Volume' => '0.00',
                            'Start_Volume' => '0.00',
                            'End_Volume' => null,
                            'Product_No' => $row['Product_No'],
                            'Product_Name' => ucfirst($row['Product_Name']),
                            'isStartReadonly' => false, // This is for textbox enable/disable
                            'isEndReadonly' => true // This is for textbox enable/disable
                        ];
                        $existingTankJson[] = $tankArray;
                    }
                }
                // ============================================================================
                // Iterate over the array and alternate between the fields
                foreach ($existingPumpJson as &$item) {
                    //this is for only SuperAdmin user
                    if ($user->id === 1) {
                        $item['End_Totalizer'] = $item['Start_Totalizer']; //this is for set same reading as starttot to endtot
                    }
                    $item['isStartReadonly'] = true;
                    $item['isEndReadonly'] = false;
                }
                // Iterate over the array and alternate between the fields
                foreach ($existingTankJson as &$item) {
                    //this is for only SuperAdmin user
                    if ($user->id === 1) {
                        $item['End_Volume'] = $item['Start_Volume']; //this is for set same reading as startvol to endvol
                        if (array_key_exists('Open_Dip', $item)) {
                            $item['Close_Dip'] = $item['Open_Dip']; //this is for set same reading as startvol to endvol
                        }
                    }
                    $item['isStartReadonly'] = true;
                    $item['isEndReadonly'] =  false;
                }
                // Encode the updated Pump array back to JSON
                $updatedPumpJson = json_encode($existingPumpJson);
                // Update the ShiftRowData array with the new Pump_Json
                $ShiftRowData[0]['Pump_Json'] = $updatedPumpJson;

                // Encode the updated Tank array back to JSON
                $updatedTankJson = json_encode($existingTankJson);
                // Update the ShiftRowData array with the new Tank_Json
                $ShiftRowData[0]['Tank_Json'] = $updatedTankJson;

                //find pump test for site
                $siteid = $params['Site_Id'];
                $isfound = true;
                $ispumptest = $this->siteListRepo->GetPumptestBySiteid($siteid, $isfound);
                if (count($ispumptest) > 0) {
                    $pumptest = $ispumptest[0]['isPumptest'];

                    if ($pumptest == 1) {
                        $pumptest = true;
                    } else {
                        $pumptest = false;
                    }
                }
                $sid = $site['id'];
                $diplistalltank = $this->tankChartRepo->GetTankChartAllTankBySid($sid, $isfound);
                $array_alltankdiplist = [];
                for ($l = 0; $l < count($diplistalltank); $l++) {
                    $array_alltankdiplist[$l] = json_decode(json_encode($diplistalltank[$l]), true);
                }
                return response($this->GenerateResponse(200, ['ShiftRowData' => $ShiftRowData, 'AttendantList' => $AttendantList, 'PumpTest' => $pumptest, 'isTankchartAvl' => $site['isTankchartAvl'], 'diplistalltank' => $array_alltankdiplist], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Working from (16092024) Shift (start/end, manual)  Data update/save existing   (For manual site Shift end update/save function)
    public function ShiftDataSave(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $isupdate = true;
            $issaved = true;
            $IsTallySave = false;
            $wantreturn = false;
            $ShiftEnd = false; //It Should be true for shift end function execute....
            $params = $request->except('_method', '_token');
            $currentDateTime = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            for ($a = 0; $a < count($params['TankReading']); $a++) {
                unset($params['TankReading'][$a]['dip_values']);
            }

            if ($params['Rowid'] === 0) {
                //it means New shift start by manual
                //If Site Shift Record is unavailable then store new record with 1st shift
                $findSite = $this->siteListRepo->FindByROCode($params['Site_Id'], $isfound);
                if ($findSite) {
                    //After update Record set new Row For New Shift
                    $NewShiftData = [
                        'Sid' => $findSite['id'],
                        'Site_Id' => $findSite['Site_Id'],
                        'Shift_Id' =>  1, //For Generate New Shift
                        'Shift_No' =>  1, //For Generate New Shift
                        'Open_Time' =>  DateTimeHelper::ZambiaDateTime(), //$params['Close_Time'],
                        'Pump_Json' => json_encode($params['PumpReading']), //Add new Pump json with new shift
                        'Tank_Json' => json_encode($params['TankReading']), //Add new Tank json with new shift (Fetch Tank Json Array  from Redis),
                        // 'Shift_Json' => json_encode($Shift_Json), //Default Data Will Save
                        'Create_By' => Auth::guard('admin')->user()->Name,
                        'Create_Date' => date('Y-m-d H:i:s'),
                    ];
                    $saveNewShift = $this->shiftEndManualRepo->Save($NewShiftData, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for save Sid: " . $findSite['Sd'] . " and ShiftId: " . $NewShiftData['Shift_Id'] . "  ShiftEnd Manual save failed"), 501);
                    }
                    if ($issaved) {
                        $auditarray = [
                            'Sid' => $findSite['id'],
                            'Site_Id' => $findSite['Site_Id'],
                            'Module' =>  'Shift Start',
                            'Operation' => 'Save',
                            'Created_By' => $user->Name,
                            'Created_Date' => $currentDateTime,
                            'Old_Value' => '',
                            'New_Value' => ''
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        DB::commit();
                        return response($this->GenerateResponse(200, [], 'New Shift Start Successfully...'), 200);
                    }
                }
            } else {
                // it means Shift end by manual
                $FindData = ['id' => $params['Rowid']];

                $findCurrentShift = $this->shiftEndManualRepo->FindFirstByArgument($FindData, $isfound);
                if (count($findCurrentShift) == 0) {
                    //If Site Shift Record is unavailable then store new record with 1st shift
                    return response($this->GenerateResponse(442, [], 'Shift Data Not Found...'), 442);
                } else {
                    // ********************************************************************************************************************                    
                    //before new shift store check if found then update it (it is exceptional case but we need to check it compulsory) (01032025)
                    $FindNewShiftdata = ['Site_Id' => $findCurrentShift['Site_Id'], 'Shift_Id' => $findCurrentShift['Shift_Id'] + 1];
                    $FindNewShift = $this->shiftEndManualRepo->FindFirstByArgument($FindNewShiftdata, $isfound);
                    if ($FindNewShift) {
                        return response($this->GenerateResponse(200, [], 'Pump & Tank Reading Already Saved...'), 200);
                    }
                    // ********************************************************************************************************************
                    //Get price details from product list
                    $productprice = $this->productlistRepo->FetchProductBySite($findCurrentShift['Site_Id'], $isfound);
                    // ******************************************************************************************************************
                    // find old price for closed shift(27032025)(this is for when user wants to add old trx in old closed shift then use different price except current)
                    $findprice = ['Shift_Id' => ['Open_Time' => $findCurrentShift['Open_Time'], 'Site_Id' => $findCurrentShift['Site_Id']]];
                    $price = $this->priceChangeRepo->FetchLastPriceForManualSale($findprice, $isfound);
                    // Log::alert($price);
                    if (count($price) > 0) {
                        // Convert price changes to a key-value map for quick lookup
                        $priceChangesMap = collect($price)->keyBy('Product_No');

                        // Update the main products array with the new price
                        foreach ($productprice as &$productwise) {
                            if (isset($priceChangesMap[$productwise['Product_No']])) {
                                $productwise['Price'] = $priceChangesMap[$productwise['Product_No']]['New_Price'];
                            }
                        }
                    }
                    // ******************************************************************************************************************
                    //get Attendant and  Product Wise sum of Difference Tot while shift End                
                    $attendantProductSums = [];
                    foreach ($params['PumpReading'] as $reading) {
                        // this condition is for cash counting value that consider which array has 'isELCSelected' key 'True' found
                        /*  Important Condition for Cash Counting (modified on (09012025)) */
                        if (!isset($reading['isELCSelected']) || !$reading['isELCSelected']) {
                            continue;
                        }
                        $attendantName = $reading['Attendant_Name'];
                        $productName = $reading['Product_Name'];
                        if (!array_key_exists('Difference_Tot', $reading)) {
                            $reading['Difference_Tot'] = 0.0;
                        }
                        $differenceTot = (float)$reading['Difference_Tot'];

                        if (!isset($attendantProductSums[$attendantName])) {
                            $attendantProductSums[$attendantName] = [];
                        }

                        if (!isset($attendantProductSums[$attendantName][$productName])) {
                            $attendantProductSums[$attendantName][$productName] = 0;
                        }
                        $attendantProductSums[$attendantName][$productName] += $differenceTot;
                    }
                    //before Shift Close get trx of (card,credit) volume 
                    $Findtrx = ['Open_Time' => $findCurrentShift['Open_Time'], 'Close_Time' => $params['Close_Time'], 'Sid' => $findCurrentShift['Sid'], 'Shift_Id' => $findCurrentShift['Shift_Id']];
                    $ShiftTRX = $this->transactionsRepo->FetchManualSiteTrxForShiftEnd($Findtrx, $isfound);

                    // New logic (save trx cash attendant and product wise)(26102024)                    
                    // foreach ($attendantProductSums as $attendantName  => $productData) {
                    //     $FinalPetrolVol = 0;
                    //     $FinalDieselVol = 0;
                    //     $FinalPetrolPrice = 0;
                    //     $FinalDieselPrice = 0;
                    //     $FinalPetrolAmt = 0;
                    //     $FinalDieselAmt = 0;
                    //     $trxsave = [];
                    //     //    $keys = array_column($ShiftTRX, $attendantName );
                    //     $index = array_search($attendantName, array_column($ShiftTRX, 'Attendant_Name'));
                    //     if ($index !== false) {
                    //         //Save  Attendant CASH TRX With subtract (Card and Credit)
                    //         // $NewUpdate = $ShiftTRX[$index];
                    //         if (isset($attendantProductSums[$attendantName]['Petrol'])) {
                    //             $TotalSalePetrol = $attendantProductSums[$attendantName]['Petrol'];
                    //             $Total_Card_credit = $ShiftTRX[$index]['petrol_vol'];
                    //             $FinalPetrolVol = $TotalSalePetrol - $Total_Card_credit;
                    //             $FinalPetrolPrice = $productprice['Petrol']['Price'];
                    //             $PetrolAmt = $FinalPetrolVol * $FinalPetrolPrice;
                    //             $FinalPetrolAmt = (float) number_format($PetrolAmt, 2, '.', "");
                    //             $ZambiacurrentDate = $findCurrentShift['Open_Time']; // Get Open Time for trx save
                    //             $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiacurrentDate))); // Subtract 10 minutes
                    //             $trxsave[] = [
                    //                 'Sid' => $findCurrentShift['Sid'],
                    //                 'Site_Id' => $findCurrentShift['Site_Id'],
                    //                 'Transaction_Id' => date('ymdHis') . substr(microtime(), 2, 3),
                    //                 'Transaction_Date' => $trxDate,
                    //                 'Product_Name' => 'Petrol',
                    //                 'MOP' => 'CASH',
                    //                 'Volume' => $FinalPetrolVol,
                    //                 'Amount' => $FinalPetrolAmt,
                    //                 'Unit_Price' => $FinalPetrolPrice,
                    //                 'ReceivedDate' => date('Y-m-d H:i:s'),
                    //                 'Route_Id2' => $attendantName,
                    //                 'Shift_Id' => $findCurrentShift['Shift_Id'],
                    //                 'MOP_Para2' => 'AutoCASH' //Set Auto If CASH Generate After ShiftReading Save
                    //             ];
                    //         }
                    //         if (isset($attendantProductSums[$attendantName]['Diesel'])) {
                    //             $TotalSaleDiesel = $attendantProductSums[$attendantName]['Diesel'];
                    //             $Total_Card_credit = $ShiftTRX[$index]['diesel_vol'];
                    //             $FinalDieselVol = $TotalSaleDiesel - $Total_Card_credit;
                    //             $FinalDieselPrice = $productprice['Diesel']['Price'];
                    //             $DieselAmt = $FinalDieselVol * $FinalDieselPrice;
                    //             $FinalDieselAmt = (float) number_format($DieselAmt, 2, '.', "");
                    //             $ZambiacurrentDate = $findCurrentShift['Open_Time']; // Get Open Time for trx save
                    //             $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiacurrentDate))); // Subtract 10 minutes
                    //             $trxsave[] = [
                    //                 'Sid' => $findCurrentShift['Sid'],
                    //                 'Site_Id' => $findCurrentShift['Site_Id'],
                    //                 'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                    //                 'Transaction_Date' => $trxDate,
                    //                 'Product_Name' => 'Diesel',
                    //                 'MOP' => 'CASH',
                    //                 'Volume' => $FinalDieselVol,
                    //                 'Amount' => $FinalDieselAmt,
                    //                 'Unit_Price' => $FinalDieselPrice,
                    //                 'ReceivedDate' => date('Y-m-d H:i:s'),
                    //                 'Route_Id2' => $attendantName,
                    //                 'Shift_Id' => $findCurrentShift['Shift_Id'],
                    //                 'MOP_Para2' => 'AutoCASH' //Set Auto If CASH Generate After ShiftReading Save
                    //             ];
                    //         }

                    //         //for Log Print and verify....
                    //         // ===============================================================================================
                    //         // $message = "\n=======================*ShiftClose*=================================================================================\n";
                    //         // $message .= "Save " . $findCurrentShift['Site_Id'] . "_" . $findCurrentShift['Shift_Id'] . " Trx While Shift Close (Save Attendant CASH TRX With subtract (Card and Credit))\n";
                    //         // $message .= "===================================================================================================================\n";
                    //         // $message .= "" . json_encode($trxsave) . "\n";
                    //         // $message .= "======================================================================================================================\n";
                    //         // Log::alert($message);

                    //         $savetrx = $this->transactionsRepo->SaveManualTrx($trxsave, $issaved, $wantreturn);
                    //         if ($savetrx === null && !$issaved || !$issaved) {
                    //             $message = "Model Exception : " . __METHOD__ . " exception saving TRX detail";
                    //             return response($this->GenerateResponse(501, [], $message), 501);
                    //         }
                    //     } else {
                    //         //Save Other Attendant CASH TRX
                    //         foreach ($productData as $productKey  => $Volume) {
                    //             $FinalPrice = $productprice[$productKey]['Price'];
                    //             $Amt = $Volume * $FinalPrice;
                    //             $FinalAmt = (float) number_format($Amt, 2, '.', "");
                    //             $ZambiacurrentDate = $findCurrentShift['Open_Time']; // Get Open Time for trx save
                    //             $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiacurrentDate))); // Subtract 10 minutes
                    //             if ($FinalAmt != 0 && $Volume != 0) {
                    //                 $trxsave[] = [
                    //                     'Sid' => $findCurrentShift['Sid'],
                    //                     'Site_Id' => $findCurrentShift['Site_Id'],
                    //                     'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                    //                     'Transaction_Date' =>  $trxDate,
                    //                     'Product_Name' => $productKey,
                    //                     'MOP' => 'CASH',
                    //                     'Volume' => $Volume,
                    //                     'Amount' => $FinalAmt,
                    //                     'Unit_Price' => $FinalPrice,
                    //                     'ReceivedDate' => date('Y-m-d H:i:s'),
                    //                     'Route_Id2' => $attendantName,
                    //                     'Shift_Id' => $findCurrentShift['Shift_Id'],
                    //                     'MOP_Para2' => 'AutoCASH' //Set Auto If CASH Generate After ShiftReading Save
                    //                 ];
                    //             }
                    //         }

                    //         //for Log Print and verify....
                    //         // ******************************************************************************************************************************************
                    //         // $message = "\n=======================*ShiftClose*=================================================================================\n";
                    //         // $message .= "Save " . $findCurrentShift['Site_Id'] . "_" . $findCurrentShift['Shift_Id'] . " Trx While Shift Close (Save Other Attendant CASH TRX)\n";
                    //         // $message .= "===================================================================================================================\n";
                    //         // $message .= "" . json_encode($trxsave) . "\n";
                    //         // $message .= "======================================================================================================================\n";
                    //         // Log::alert($message);
                    //         // *******************************************************************************************************************************************


                    //         $savetrx = $this->transactionsRepo->SaveManualTrx($trxsave, $issaved, $wantreturn);
                    //         if ($savetrx === null && !$issaved || !$issaved) {
                    //             $message = "Model Exception : " . __METHOD__ . " exception saving TRX detail";
                    //             return response($this->GenerateResponse(501, [], $message), 501);
                    //         }
                    //     }
                    // }
                    // New logic (save trx cash attendant and product wise)(20032025)       
                    $productNames = ['Petrol', 'Diesel', 'Kerosene', 'Blend']; //Set Product dynamically here set new and remove from it..
                    foreach ($attendantProductSums as $attendantName => $productData) {
                        $trxsave = [];
                        $index = array_search($attendantName, array_column($ShiftTRX, 'Attendant_Name'));

                        if ($index !== false) {
                            // Loop through each product dynamically
                            foreach ($productNames as $product) {
                                if (isset($attendantProductSums[$attendantName][$product])) {
                                    $totalSale = $attendantProductSums[$attendantName][$product];
                                    $totalCardCredit = $ShiftTRX[$index][strtolower($product) . '_vol'] ?? 0;
                                    $finalVolume = $totalSale - $totalCardCredit;
                                    $finalPrice = $productprice[$product]['Price'];
                                    $finalAmount = (float) number_format($finalVolume * $finalPrice, 2, '.', "");

                                    if ($finalAmount != 0 && $finalVolume != 0) {
                                        $ZambiaCurrentDate = $findCurrentShift['Open_Time'];
                                        $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiaCurrentDate)));

                                        $trxsave[] = [
                                            'Sid'             => $findCurrentShift['Sid'],
                                            'Site_Id'         => $findCurrentShift['Site_Id'],
                                            'Transaction_Id'  => TransactionNoHelper::GenerateTrxNumber(),
                                            'Transaction_Date' => $trxDate,
                                            'Product_Name'    => $product,
                                            'MOP'             => 'CASH',
                                            'Volume'          => $finalVolume,
                                            'Amount'          => $finalAmount,
                                            'Unit_Price'      => $finalPrice,
                                            'ReceivedDate'    => date('Y-m-d H:i:s'),
                                            'Route_Id2'       => $attendantName,
                                            'Shift_Id'        => $findCurrentShift['Shift_Id'],
                                            'MOP_Para2'       => 'AutoCASH'
                                        ];
                                    }
                                }
                            }
                            // //for Log Print and verify....
                            // // ==================================================================================================================================================
                            // $message = "\n=======================*ShiftClose*=================================================================================\n";
                            // $message .= "Save " . $findCurrentShift['Site_Id'] . "_" . $findCurrentShift['Shift_Id'] . " Trx While Shift Close (Save Attendant CASH TRX With subtract (Card and Credit))\n";
                            // $message .= "===================================================================================================================\n";
                            // $message .= "" . json_encode($trxsave) . "\n";
                            // $message .= "======================================================================================================================\n";
                            // Log::alert($message);
                            // // *******************************************************************************************************************************************
                        } else {
                            // Handle other attendants
                            foreach ($productData as $productKey => $volume) {
                                $finalPrice = $productprice[$productKey]['Price'];
                                $finalAmount = (float) number_format($volume * $finalPrice, 2, '.', "");

                                if ($finalAmount != 0 && $volume != 0) {
                                    $ZambiaCurrentDate = $findCurrentShift['Open_Time'];
                                    $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiaCurrentDate)));

                                    $trxsave[] = [
                                        'Sid'             => $findCurrentShift['Sid'],
                                        'Site_Id'         => $findCurrentShift['Site_Id'],
                                        'Transaction_Id'  => TransactionNoHelper::GenerateTrxNumber(),
                                        'Transaction_Date' => $trxDate,
                                        'Product_Name'    => $productKey,
                                        'MOP'             => 'CASH',
                                        'Volume'          => $volume,
                                        'Amount'          => $finalAmount,
                                        'Unit_Price'      => $finalPrice,
                                        'ReceivedDate'    => date('Y-m-d H:i:s'),
                                        'Route_Id2'       => $attendantName,
                                        'Shift_Id'        => $findCurrentShift['Shift_Id'],
                                        'MOP_Para2'       => 'AutoCASH'
                                    ];
                                }
                            }
                            // //for Log Print and verify....
                            // // ******************************************************************************************************************************************
                            // $message = "\n=======================*ShiftClose*=================================================================================\n";
                            // $message .= "Save " . $findCurrentShift['Site_Id'] . "_" . $findCurrentShift['Shift_Id'] . " Trx While Shift Close (Save Other Attendant CASH TRX)\n";
                            // $message .= "===================================================================================================================\n";
                            // $message .= "" . json_encode($trxsave) . "\n";
                            // $message .= "======================================================================================================================\n";
                            // Log::alert($message);
                            // // *******************************************************************************************************************************************
                        }

                        // Save transaction
                        $savetrx = $this->transactionsRepo->SaveManualTrx($trxsave, $issaved, $wantreturn);
                        if ($savetrx === null && !$issaved) {
                            $message = "Model Exception : " . __METHOD__ . " exception saving TRX detail";
                            return response($this->GenerateResponse(501, [], $message), 501);
                        }
                    }

                    //New Logic For Pump Test  [_pt -> pumptest](By Drashti)
                    // -----------------------------------------------------------------------------------------------------------
                    $attendantProductSums_pt = [];

                    foreach ($params['PumpReading'] as $reading) {
                        if (array_key_exists("PumpTest_Value", $reading)) {
                            // Condition for Cash Counting (modified on 09-01-2025)
                            if (!isset($reading['isELCSelected']) || !$reading['isELCSelected']) {
                                continue;
                            }
                            $attendantName_pt = $reading['Attendant_Name'];
                            $productName_pt = $reading['Product_Name'];
                            $pt_value = (float)$reading['PumpTest_Value'];

                            if (!isset($attendantProductSums_pt[$attendantName_pt])) {
                                $attendantProductSums_pt[$attendantName_pt] = [];
                            }
                            if (!isset($attendantProductSums_pt[$attendantName_pt][$productName_pt])) {
                                $attendantProductSums_pt[$attendantName_pt][$productName_pt] = 0;
                            }
                            $attendantProductSums_pt[$attendantName_pt][$productName_pt] += $pt_value;
                        }
                    }

                    foreach ($attendantProductSums_pt as $attendantName_pt => $productData_pt) {
                        $trxsave = [];
                        foreach ($productData_pt as $productName => $volume) {
                            if ($volume != 0 && isset($productprice[$productName]['Price'])) {
                                $unitPrice = $productprice[$productName]['Price'];
                                $amount = (float) number_format($volume * $unitPrice, 2, '.', "");

                                $ZambiacurrentDate = $findCurrentShift['Open_Time'];
                                $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($ZambiacurrentDate)));

                                $trxsave[] = [
                                    'Sid' => $findCurrentShift['Sid'],
                                    'Site_Id' => $findCurrentShift['Site_Id'],
                                    'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                                    'Transaction_Date' => $trxDate,
                                    'Product_Name' => $productName,
                                    'MOP' => 'PUMPTEST',
                                    'Volume' => $volume,
                                    'Amount' => $amount,
                                    'Unit_Price' => $unitPrice,
                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                    'Route_Id2' => $attendantName_pt,
                                    'Shift_Id' => $findCurrentShift['Shift_Id']
                                ];
                            }
                        }
                        // //for Log Print and verify....
                        // //********************************************************************************************************************************* */
                        // $message = "\n=======================*ShiftClose*=================================================================================\n";
                        // $message .= "Save " . $findCurrentShift['Site_Id'] . "_" . $findCurrentShift['Shift_Id'] . " Trx While Shift Close (Save Pump Test)\n";
                        // $message .= "===================================================================================================================\n";
                        // $message .= "" . json_encode($trxsave) . "\n";
                        // $message .= "======================================================================================================================\n";
                        // Log::alert($message);
                        // // *************************************************************************************************************************************
                        $savetrx = $this->transactionsRepo->SaveManualTrx($trxsave, $issaved, $wantreturn);
                        if ($savetrx === null && !$issaved || !$issaved) {
                            $message = "Model Exception : " . __METHOD__ . " exception saving TRX detail";
                            return response($this->GenerateResponse(501, [], $message), 501);
                        }
                    }
                    // ------------------------------------------------------------------------------------------------------------
                    // pump trasaction over
                    // ************************************************************************************************************************************                   
                    // Add Count of Pump and Tank in Shift_Json and Add Status (if User update value of Pump and Tank)(10022025)
                    $Pumpcount = count(array_filter($params['PumpReading'], function ($item) {
                        return !empty($item['isELCSelected']); // Ensures it exists and is truthy
                    })); //currently only count of total pump(extracting same pump)
                    // $Pumpcount = count(array_filter($params['PumpReading'], fn($item) => $item['isELCSelected'] ?? false)); //currently only count of total pump(extracting same pump)(Working in Local but not in prod.)
                    $TankCount = count($params['TankReading']); //currently only count of total tank
                    $PumpStatusCount = count(array_filter($params['PumpReading'], function ($item) {
                        return isset($item['Difference_Tot'], $item['isELCSelected'])
                            && (float) $item['Difference_Tot'] > 0
                            && $item['isELCSelected'] === true;
                    }));

                    $TankStatusCount = count(array_filter($params['TankReading'], function ($item) {
                        return isset($item['Start_Volume'], $item['End_Volume'])
                            && (float) $item['Start_Volume'] !== (float) $item['End_Volume'];
                    }));
                    $ShiftJson = [
                        'Pump_Status' => $PumpStatusCount,
                        'Tank_Status' => $TankStatusCount,
                        'PumpData_Count' => $Pumpcount,
                        'TankData_Count' => $TankCount,
                    ];
                    $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($findCurrentShift['id'], $ShiftJson, $isupdate);
                    if (!$isupdate) {
                        DB::rollback();
                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findCurrentShift['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                    }
                    // ************************************************************************************************************************************
                    $updateData = [
                        'Sid' => $findCurrentShift['Sid'],
                        'Close_Time' => $params['Close_Time'],
                        'Status' => 1, //1 for close shift
                        'Pump_Json' => json_encode($params['PumpReading']), //Replce old pump json to new with End Tot. Value
                        'Tank_Json' => json_encode($params['TankReading']), //Replce old tank json to new with Value                        
                        'Modified_By' => Auth::guard('admin')->user()->Name,
                        'Modified_Date' => date('Y-m-d H:i:s'),
                    ];
                    $update = $this->shiftEndManualRepo->Update($findCurrentShift['id'], $updateData, $isupdate, $wantreturn);
                    if (!$isupdate) {
                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findCurrentShift['id'] . " ShiftEnd Manual update failed"), 501);
                    }
                    //New Pump Reading
                    $newPumpReading = array_map(function ($item) {
                        //Here we are make new pumpreading array where (old End_Tol place at New Start_Tot)
                        $item['Start_Totalizer'] = $item['End_Totalizer'];
                        $item['End_Totalizer'] = null;
                        $item['Difference_Tot'] = null;
                        $item['Attendant'] = null; //attendant will be null when new shift generate
                        $item['Attendant_Name'] = null; //attendant will be null when new shift generate
                        // $item['isStartReadonly'] = true; //start should be always read only when shift close 
                        // $item['isEndReadonly'] = false; // or set end tot enable (change if needed)
                        $item['PumpTest_Value'] = null;
                        return $item;
                    }, $params['PumpReading']);
                    //New Tank Reading
                    $newTankReading = array_map(function ($item) {
                        //Here we are make new pumpreading array where (old End_Tol place at New Start_Tot)
                        $item['Start_Volume'] = $item['End_Volume'];
                        $item['Ini_Volume'] =  $item['Start_Volume'];  //  set an initial volume as Start_vol from(25102024)
                        if (array_key_exists('Close_Dip', $item)) {
                            $item['Open_Dip'] = $item['Close_Dip'];
                            $item['Close_Dip'] = null;
                        }

                        $item['End_Volume'] = null;
                        $item['Ini_Final_Volume'] = null;
                        // $item['isStartReadonly'] = true; //start should be always read only when shift close 
                        // $item['isEndReadonly'] = false; // or set end vol enable (change if needed)                        
                        return $item;
                    }, $params['TankReading']);
                    // $datetime = date("Y-m-d", strtotime(DateTimeHelper::ZambiaDateTime())); // temp close (26022025)

                    //this is in use until manually date time select for end datetime
                    $datetime = date("Y-m-d", strtotime($params['Close_Time'])); // temp in use (26022025)
                    $newopentime = date("Y-m-d", strtotime($findCurrentShift['Open_Time']));

                    $ShiftNo = 1;
                    if ($datetime == $newopentime) {
                        //Shift no is increment if shift close in same day other wise start with 1
                        $ShiftNo = $findCurrentShift['Shift_No'] + 1;
                    }
                    //After update Record set new Row For New Shift
                    $NewShiftData = [
                        'Sid' => $findCurrentShift['Sid'],
                        'Site_Id' => $findCurrentShift['Site_Id'],
                        'Shift_Id' => $findCurrentShift['Shift_Id'] + 1, //Add (+ 1) For Generate New Shift
                        'Shift_No' => $ShiftNo,
                        'Open_Time' =>  $params['Close_Time'], //$params['Close_Time'],
                        // 'Open_Time' =>  DateTimeHelper::ZambiaDateTime(), //$params['Close_Time'],
                        'Pump_Json' => json_encode($newPumpReading), //Add new Pump json with new shift
                        'Tank_Json' => json_encode($newTankReading), //Add new Tank json with new shift
                        // 'Shift_Json' => json_encode($Shift_Json), //Default Data Will Save
                        'Create_By' => Auth::guard('admin')->user()->Name,
                        'Create_Date' => date('Y-m-d H:i:s'),
                    ];
                    $saveNewShift = $this->shiftEndManualRepo->Save($NewShiftData, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for save Sid: " . $findCurrentShift['Sid'] . " and ShiftId: " . $NewShiftData['Shift_Id'] . "  ShiftEnd Manual save failed"), 501);
                    }
                    if ($issaved && $isupdate) {
                        //after shift close save tally data for manual site (call it's different controller and function)
                        //Call  function of Other Controller
                        // (It will disable From Tally Report Get from directly to trx table)(10022025)
                        // $TallyController = app(TallyDataMaintainController::class);
                        // $response = $TallyController->SaveManualSiteTallyData($findCurrentShift);
                        //add in audit trails table
                        $auditarray = [
                            'Sid' => $findCurrentShift['Sid'],
                            'Site_Id' => $findCurrentShift['Site_Id'],
                            'Module' =>  'Shift End',
                            'Operation' => 'Save',
                            'Created_By' => $user->Name,
                            'Created_Date' => $currentDateTime,
                            'Old_Value' => 'ShiftId_' . $findCurrentShift['Shift_Id'],
                            'New_Value' => 'ShiftId_' . $NewShiftData['Shift_Id']
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);

                        //send wp msg when shift close - 30122024
                        $sitedata = $this->siteListRepo->FindByROCode($findCurrentShift['Site_Id'], $isfound);
                        $adminMobileNo = $this->userRepo->FindKaranMobileNo($isfound); //Send Wp Msg to Admin as well
                        $datawp = [
                            'Site_Id' => $findCurrentShift['Site_Id'],
                            'Shift_Id' => $findCurrentShift['Shift_Id'],
                            'Shift_Close_Time' => $params['Close_Time'],
                            'Mobile_No' => [$sitedata['Mobile_No'], $adminMobileNo['Mobile_No']]
                        ];
                        //For Send Wp MSG
                        $type = 4; // for shift close
                        if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                            // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                            //New developed using queue send wpmsg(Gaurav (04032025))
                            // Dispatch Wp message job to the queue
                            SendWhatsAppMessageJob::dispatch($type, $datawp);
                        }

                        //save tank data into Shift_Inventory
                        $issaved = true;
                        $isreturn = true;
                        for ($a = 0; $a < count($params['TankReading']); $a++) {

                            $data_shiftinv = [
                                'Sid' => $findCurrentShift['Sid'],
                                'RO_Code' => $findCurrentShift['Site_Id'],
                                'Shift_Id' => $findCurrentShift['Shift_Id'],
                                'Tank_No' => $params['TankReading'][$a]['Tank_No'],
                                'Ini_Volume' => $params['TankReading'][$a]['Start_Volume'],
                                'Ini_Final_Volume' => $params['TankReading'][$a]['End_Volume']
                            ];
                            $save_shiftinv = $this->shiftInventoryRepo->Save($data_shiftinv, $issaved, $isreturn);
                        }
                    }
                    DB::commit();
                    return response($this->GenerateResponse(200, [], 'Pump & Tank Reading Stored Successfully...'), 200);
                }
                // } else {
                //     return response($this->GenerateResponse(442, [], 'Try After Some Time...'), 442);
                // }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //==============================================================================================================================================
    //Attendent Balancing Module
    public function FetchAttendentShift(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $Shiftlist = [];
            $Shiftlist = $this->shiftEndManualRepo->GetShiftByOpenTime($params, $isfound);
            if ($Shiftlist === null) {
                return response($this->GenerateResponse(442, [], "Ro Data Not Availble"), 442);
            }
            return response($this->GenerateResponse(200, ['Shiftlist' => $Shiftlist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function FetchAttendentShiftTransactions(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $ShiftTrxData = [];
            $ShiftEndManualData = $this->shiftEndManualRepo->GetDSMDepositData($params, $isfound);
            $array_ShiftData = json_decode(json_encode($ShiftEndManualData), true);
            $AttendantDataTrn = $this->transactionsRepo->GetDailyTrnDSMData($params, $isfound);
            $array_AttendantDataTrn = json_decode(json_encode($AttendantDataTrn), true);

            $newData = [];
            // foreach ($array_ShiftData as $item) {
            //     $key = $item['key'];
            //     $value = json_decode($item['value'], true);
            //     if ($value != null) {
            //         // Handle the transformation based on key
            //         if ($key === 'Card') {
            //             foreach ($value['shiftdata_dsm'] as $dsmData) {
            //                 $newData[] = [
            //                     'shift_id' => $dsmData['Shift_Id'],
            //                     'cash' => $dsmData['Cash_Amount'],
            //                     'credit' => $dsmData['Credit_Amount'],
            //                     'card' => $dsmData['Card_Amount'],
            //                     'online' => $dsmData['Online_Amount'],
            //                     'mobilepay' => isset($dsmData['MobilePay']) ? $dsmData['MobilePay'] : 0,
            //                     // 'cash_deposit' => $dsmData['Total_Amount'],
            //                     'cash_deposit' => ($dsmData['Total_Amount'] == 0) ? $dsmData['Deposit_Amount'] : $dsmData['Total_Amount'],
            //                     // 'difference' => (float)$dsmData['Total_Amount'] == 0.00
            //                     //     ? 0.00
            //                     //     : (float)$dsmData['Deposit_Amount'] - (float)$dsmData['Cash_Amount'],
            //                     // 'difference' => (float)$dsmData['Total_Amount'] === 0.00
            //                     //     ? (float)$dsmData['Deposit_Amount'] - (float)$dsmData['Cash_Amount']
            //                     //     : (float)$dsmData['Total_Amount'] - (float)$dsmData['Cash_Amount'],

            //                     'difference' =>  $dsmData['Total_difference'],
            //                     // cash_deposit - cash
            //                     'dsm_name' => $dsmData['User_Name'],
            //                     'temp_difference' => $dsmData['Total_difference'],
            //                 ];
            //             }
            //         }
            //     }
            // }
            foreach ($array_ShiftData as $item) {
                $key = $item['key'];
                $value = json_decode($item['value'], true);

                if ($value != null) {
                    if ($key === 'Card') {
                        foreach ($value['shiftdata_dsm'] as $dsmData) {
                            $dsmName = $dsmData['User_Name'];

                            // Search matching record in $array_AttendantDataTrn
                            $matchedData = null;
                            foreach ($array_AttendantDataTrn as $attendant) {
                                if (trim($attendant['DSM_Name']) === trim($dsmName)) {
                                    $matchedData = $attendant;
                                    break;
                                }
                            }

                            // Fallback to original values if not matched
                            $newData[] = [
                                'shift_id' => $dsmData['Shift_Id'],
                                'cash' => $matchedData ? $matchedData['Cash'] : $dsmData['Cash_Amount'],
                                'credit' => $matchedData ? $matchedData['Credit'] : $dsmData['Credit_Amount'],
                                'card' => $matchedData ? $matchedData['Card'] : $dsmData['Card_Amount'],
                                'online' => $matchedData ? $matchedData['Online'] : $dsmData['Online_Amount'],
                                'mobilepay' => $matchedData ? $matchedData['MobilePay'] : $dsmData['MobilePay'],
                                'cash_deposit' => ($dsmData['Total_Amount'] == 0) ? $dsmData['Deposit_Amount'] : $dsmData['Total_Amount'],
                                'difference' => $dsmData['Total_difference'],
                                'dsm_name' => $dsmName,
                                'temp_difference' => $dsmData['Total_difference'],
                            ];
                        }
                    }
                }
            }
            if ($newData == []) {
                $newData = $this->transactionsRepo->GetTrxForAttendentBal($params, $isfound);
            }
            if ($newData === []) {
                return response($this->GenerateResponse(442, [], "Ro Data Not Availble"), 442);
            }

            return response($this->GenerateResponse(200, ['ShiftTrxData' => $newData], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Old Working (20052025)
    // public function SaveAttendentShiftBalance(Request $request)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $isfound = true;
    //         $issaved = true;
    //         $wantreturn = false;
    //         $user = Auth::guard('admin')->user();
    //         $params = $request->except('_method', '_token');
    //         $AttendentData = json_decode($params['AttendentData'], true);

    //         $FindData = [
    //             'Sid' => $AttendentData['Sid'],
    //             'Site_Id' => $AttendentData['Site_Id'],
    //             'Shift_Id' => $AttendentData['Shift_Id'],
    //             'Shift_No' => $AttendentData['Shift_No'],
    //         ];

    //         $FoundRowData = $this->shiftEndManualRepo->FindFirstByArgument($FindData, $isfound);

    //         $FinalData['Card'] = [];
    //         $FinalData['Deposit'] = [];
    //         $FinalData['MobilePay_Amount'] = isset($AttendentData['MobilePay_Amount']) ? $AttendentData['MobilePay_Amount'] : 0;
    //         $FinalData['PettyCash_Amount'] = isset($AttendentData['PettyCash_Amount']) ? $AttendentData['PettyCash_Amount'] : 0;
    //         $FinalData['PettyCash_Remark'] = isset($AttendentData['PettyCash_Remark']) ? $AttendentData['PettyCash_Remark'] : null;
    //         if ($FoundRowData != null) {
    //             $FoundRowdecord = json_decode($FoundRowData['DSM_Deposit_Json']);
    //             $CardData = json_decode(json_encode($FoundRowdecord), true);
    //             if ($AttendentData['Type'] == 'Card') {
    //                 $DepositData = json_decode(json_encode($FoundRowdecord), true);

    //                 $FinalData['Deposit'] = isset($CardData['Deposit']) ? $CardData['Deposit'] : '';
    //             } else {
    //                 $FinalData['Card'] = isset($CardData['Card']) ? $CardData['Card'] : '';
    //             }
    //         }
    //         if ($FoundRowData != null) {
    //             if ($AttendentData['Type'] == 'Card') { // only one type pass with two values (card & deposite)(20022025)
    //                 $DSM_image = [];
    //                 if (isset($params['Card_Slip_File'])) {
    //                     foreach ($params['Card_Slip_File'] as $index => $Card_Slip_File) {
    //                         $AttendentData['Image_Type'] = 'card';
    //                         $DSM_card = ImageHelper::ImageUpload($AttendentData, $Card_Slip_File);
    //                         $DSM_image['card'][] = $DSM_card;
    //                     }
    //                 } else {
    //                     $DSM_image['card'] = [];
    //                 }
    //                 if ($CardData != null && isset($CardData['Card']['shiftdata_dsm'])) {
    //                     $shiftdata_dsm = array_map(function ($BalanceData) use ($FoundRowData, $AttendentData, $CardData) {
    //                         // Get the Deposit data for the same DSM_Name
    //                         $depositAmount = 0;
    //                         foreach ($CardData['Card']['shiftdata_dsm'] as $deposit) {
    //                             if ($deposit['User_Name'] === $BalanceData['dsm_name']) {
    //                                 $depositAmount = ($deposit['Total_Amount'] == 0.00) ? $deposit['Deposit_Amount'] : $deposit['Total_Amount'];
    //                                 break;
    //                             }
    //                         }

    //                         // Determine Total_Amount based on the match condition
    //                         if (($BalanceData['cash_deposit'] ?? 0) !== $depositAmount) {
    //                             // If not the same, add cash_deposit to depositAmount
    //                             $totalAmount = $depositAmount + ($BalanceData['cash_deposit'] ?? 0);
    //                         } else {
    //                             // If the same, Total_Amount equals Deposit_Amount
    //                             $totalAmount = $depositAmount;
    //                         }

    //                         return [
    //                             "Dsm_No" => $BalanceData['DSM_No'] ?? '',
    //                             "Shift_Id" => $FoundRowData['Shift_Id'],
    //                             "Shift_No" => $FoundRowData['Shift_No'],
    //                             "User_Name" => $BalanceData['dsm_name'],
    //                             "Card_Amount" => $BalanceData['card'],
    //                             "Cash_Amount" => $BalanceData['cash'],
    //                             "Total_difference" => $BalanceData['difference'],
    //                             "Total_Amount" => $totalAmount,
    //                             "Credit_Amount" => $BalanceData['credit'],
    //                             "Online_Amount" => $BalanceData['online'],
    //                             "MobilePay" => $BalanceData['mobilepay'],
    //                             "Deposit_Amount" => (float)$BalanceData['cash_deposit']
    //                         ];
    //                     }, $AttendentData['BalanceData']);
    //                 } else {
    //                     $shiftdata_dsm = array_map(function ($BalanceData) use ($FoundRowData) {
    //                         return [
    //                             "Dsm_No" => $BalanceData['DSM_No'] ?? '',
    //                             "Shift_Id" => $FoundRowData['Shift_Id'],
    //                             "Shift_No" => $FoundRowData['Shift_No'],
    //                             "User_Name" => $BalanceData['dsm_name'],
    //                             "Card_Amount" => $BalanceData['card'],
    //                             "Cash_Amount" => $BalanceData['cash'],
    //                             "Total_difference" => $BalanceData['difference'],
    //                             "Total_Amount" => 0,
    //                             "Credit_Amount" => $BalanceData['credit'],
    //                             "Online_Amount" => $BalanceData['online'],
    //                             "MobilePay" => $BalanceData['mobilepay'],
    //                             "Deposit_Amount" => $BalanceData['cash_deposit']
    //                         ];
    //                     }, $AttendentData['BalanceData']);
    //                 }
    //                 $FinalData['Card'] = ['image' => $DSM_image, 'shiftdata_dsm' => $shiftdata_dsm];
    //                 // }  
    //                 // if ($AttendentData['Type'] == 'Deposit') {
    //                 $deposit_slip = [];

    //                 if (isset($params['Deposit_Slip_File'])) {
    //                     foreach ($params['Deposit_Slip_File'] as $index => $Deposit_Slip_File) {
    //                         $AttendentData['Image_Type'] = 'deposit';
    //                         $DSM_deposit = ImageHelper::ImageUpload($AttendentData, $Deposit_Slip_File);
    //                         $deposit_slip[] = $DSM_deposit;
    //                     }
    //                 } else {
    //                     $deposit_slip = [];
    //                 }
    //                 $FinalData['Deposit'] = [
    //                     'Deposit_Slip' => [
    //                         'Deposit' => $deposit_slip,
    //                         'Deposit_Slip_Amount' => $AttendentData['Deposite_Slip_Amount']
    //                     ]
    //                 ];
    //             }
    //             // Update database
    //             $updateData = [
    //                 'Sid' => $FoundRowData['Sid'],
    //                 'DSM_Deposit_Json' => json_encode($FinalData),
    //                 'Modified_By' => Auth::guard('admin')->user()->Name,
    //                 'Modified_Date' => date('Y-m-d H:i:s'),
    //             ];

    //             $update = $this->shiftEndManualRepo->Update($FoundRowData['id'], $updateData, $issaved, $wantreturn);
    //             // ************************************************************************************************************************************ 
    //             // update petty cash in sitelist
    //             if ($AttendentData['PettyCash_Amount'] != null || $AttendentData['PettyCash_Amount'] != 0) {

    //                 $FindSiteData = ['id' => $AttendentData['Sid'], 'Site_Id' => $AttendentData['Site_Id']];
    //                 $FoundSiteRowData = $this->siteListRepo->FindFirstByArgument($FindSiteData, $isfound);
    //                 if ($FoundSiteRowData) {
    //                     $isreturn = false;
    //                     $NewSitePettyCash = $FoundSiteRowData['Petty_Cash'] - $AttendentData['PettyCash_Amount'];
    //                     $updateSitedata = ['Petty_Cash' => $NewSitePettyCash];
    //                     $updateSitePettycash = $this->siteListRepo->Update($FindSiteData['id'], $updateSitedata, $issaved, $isreturn);
    //                     if (!$issaved) {
    //                         DB::rollback();
    //                         return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $FindSiteData['id'] . " Site petty cash update failed"), 501);
    //                     }
    //                     $auditarray = [
    //                         'Sid' =>  $AttendentData['Sid'],
    //                         'Site_Id' => $AttendentData['Site_Id'],
    //                         'Module' =>  'Attendant Balancing(PettyCash)',
    //                         'Operation' => 'Update',
    //                         'Created_By' => $user->Name,
    //                         'Created_Date' => date('Y-m-d H:i:s'),
    //                         'Old_Value' => 'ShiftId_' . $AttendentData['Shift_Id'],
    //                         'New_Value' => 'Avail_' . $FoundSiteRowData['Petty_Cash'] . '_subtract_' . $AttendentData['PettyCash_Amount'],
    //                     ];
    //                     $isreturn = true;
    //                     $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
    //                 }
    //             }

    //             // ************************************************************************************************************************************ 
    //             // it means Shift end by manual(10022025)                
    //             $isupdate = true;
    //             // Add Count of Offloading count and Status (if user save offloading)(10022025)                                                                    
    //             $CashSaleAmount =  isset($shiftdata_dsm) ? array_sum(array_column($shiftdata_dsm, 'Cash_Amount')) : 0; //get actual CASH sum of all attan..
    //             $CollectedAmount = isset($shiftdata_dsm) ? array_sum(array_column($shiftdata_dsm, 'Deposit_Amount')) : 0; // get collected amount sum
    //             $DepositeSaleAmount = isset($AttendentData['Deposite_Slip_Amount']) ? (float)$AttendentData['Deposite_Slip_Amount'] : 0;
    //             $PettyCashAmount = isset($AttendentData['PettyCash_Amount']) ? (float)$AttendentData['PettyCash_Amount'] : 0;
    //             $PettyCashRemark = isset($AttendentData['PettyCash_Remark']) ? $AttendentData['PettyCash_Remark'] : null;
    //             $DepositeSlipAttached = isset($params['Deposit_Slip_File']) ? 1 : '';
    //             $ShiftJson = [
    //                 "CASHSale_Amount" => $CashSaleAmount,
    //                 "Collected_Amount" => $CollectedAmount,
    //                 "DepositSale_Amount" => $DepositeSaleAmount,
    //                 "PettyCashAmount" => $PettyCashAmount,
    //                 "PettyCashRemark" => $PettyCashRemark,
    //                 "DepositSlip_Attached" => $DepositeSlipAttached,
    //             ];
    //             // Unset keys with empty or null values
    //             foreach ($ShiftJson as $key => $value) {
    //                 if (empty($value) && $value !== 0) { // Keep value 0 but unset empty or null
    //                     unset($ShiftJson[$key]);
    //                 }
    //             }
    //             $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($FoundRowData['id'], $ShiftJson, $isupdate);
    //             if (!$isupdate) {
    //                 DB::rollback();
    //                 return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $FoundRowData['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
    //             }
    //             // ************************************************************************************************************************************
    //             if (!$issaved) {
    //                 return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for Update Sid: " . $FoundRowData['id'] . " and ShiftId: " . $FoundRowData['Shift_Id'] . "  ShiftEnd Manual update failed"), 501);
    //             }
    //             $auditarray = [
    //                 'Sid' =>  $AttendentData['Sid'],
    //                 'Site_Id' => $AttendentData['Site_Id'],
    //                 'Module' =>  'Attendant Balancing',
    //                 'Operation' => 'Save',
    //                 'Created_By' => $user->Name,
    //                 'Created_Date' => date('Y-m-d H:i:s'),
    //                 'Old_Value' => 'ShiftId_' . $AttendentData['Shift_Id'],
    //             ];
    //             $isreturn = true;
    //             $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
    //         }
    //         DB::commit();
    //         return response($this->GenerateResponse(200, [], 'Attendent Balance Save Successfully..'), 200);
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         $this->StoreException($e);
    //         return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
    //     }
    // }

    // New logic (20052025)
    public function SaveAttendentShiftBalance(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $AttendentData = json_decode($params['AttendentData'], true);

            $FindData = [
                'Sid' => $AttendentData['Sid'],
                'Site_Id' => $AttendentData['Site_Id'],
                'Shift_Id' => $AttendentData['Shift_Id'],
                'Shift_No' => $AttendentData['Shift_No'],
            ];

            $FoundRowData = $this->shiftEndManualRepo->FindFirstByArgument($FindData, $isfound);

            $FinalData['Card'] = [];
            $FinalData['Deposit'] = [];
            $FinalData['MobilePay_Amount'] =  0;
            $FinalData['PettyCash_Amount'] = 0;
            $FinalData['PettyCash_Remark'] = null;
            if ($FoundRowData != null) {
                $FoundRowdecord = json_decode($FoundRowData['DSM_Deposit_Json']);
                $CardData = json_decode(json_encode($FoundRowdecord), true);
                $FinalData['Card'] = [];
                $FinalData['Deposit'] = [];
                // $FinalData['MobilePay_Amount'] = isset($AttendentData['MobilePay_Amount']) ? (($AttendentData['MobilePay_Amount'] == null || $AttendentData['MobilePay_Amount'] == '') ? $CardData['MobilePay_Amount'] : $AttendentData['MobilePay_Amount']) : 0;
                // $FinalData['PettyCash_Amount'] = isset($AttendentData['PettyCash_Amount']) ? (($AttendentData['PettyCash_Amount'] == null || $AttendentData['PettyCash_Amount'] == '') ? $CardData['PettyCash_Amount'] : $AttendentData['PettyCash_Amount'])  : 0;
                // $FinalData['PettyCash_Remark'] = isset($AttendentData['PettyCash_Remark']) ? (($AttendentData['PettyCash_Remark'] == null || $AttendentData['PettyCash_Remark'] == '') ? $CardData['PettyCash_Remark'] : $AttendentData['PettyCash_Remark']) : null;
                $FinalData['MobilePay_Amount'] = $AttendentData['MobilePay_Amount'] ?? $CardData['MobilePay_Amount'] ?? 0;
                $FinalData['PettyCash_Amount'] = $AttendentData['PettyCash_Amount'] ?? $CardData['PettyCash_Amount'] ?? 0;
                $FinalData['PettyCash_Remark'] = $AttendentData['PettyCash_Remark'] ?? $CardData['PettyCash_Remark'] ?? null;
                // if ($AttendentData['Type'] == 'Card') {
                // $DepositData = json_decode(json_encode($FoundRowdecord), true);

                $FinalData['Deposit'] = isset($CardData['Deposit']) ? $CardData['Deposit'] : '';
                // } else {
                $FinalData['Card'] = isset($CardData['Card']) ? $CardData['Card'] : '';
                // }
            }
            if ($FoundRowData != null) {
                if ($AttendentData['Type'] == 'Card') { // only one type pass with two values (card & deposite)(20022025)
                    $FoundRowdecord = json_decode($FoundRowData['DSM_Deposit_Json']);
                    $CardData = json_decode(json_encode($FoundRowdecord), true);
                    $DSM_image = [];
                    if (isset($params['Card_Slip_File'])) {
                        foreach ($params['Card_Slip_File'] as $index => $Card_Slip_File) {
                            $AttendentData['Image_Type'] = 'card';
                            $DSM_card = ImageHelper::ImageUpload($AttendentData, $Card_Slip_File);
                            $DSM_image['card'][] = $DSM_card;
                        }
                    } else {
                        $DSM_image['card'] = isset($CardData['Card']['image']['card']) ? $CardData['Card']['image']['card'] : [];
                    }
                    if ($CardData != null && isset($CardData['Card']['shiftdata_dsm'])) {
                        $shiftdata_dsm = array_map(function ($BalanceData) use ($FoundRowData, $AttendentData, $CardData) {
                            // Get the Deposit data for the same DSM_Name
                            $depositAmount = 0;
                            foreach ($CardData['Card']['shiftdata_dsm'] as $deposit) {
                                if ($deposit['User_Name'] === $BalanceData['dsm_name']) {
                                    $depositAmount = ($deposit['Total_Amount'] == 0.00) ? $deposit['Deposit_Amount'] : $deposit['Total_Amount'];
                                    break;
                                }
                            }

                            // Determine Total_Amount based on the match condition
                            if (($BalanceData['cash_deposit'] ?? 0) !== $depositAmount) {
                                // If not the same, add cash_deposit to depositAmount
                                $totalAmount = $depositAmount + ($BalanceData['cash_deposit'] ?? 0);
                            } else {
                                // If the same, Total_Amount equals Deposit_Amount
                                $totalAmount = $depositAmount;
                            }

                            return [
                                "Dsm_No" => $BalanceData['DSM_No'] ?? '',
                                "Shift_Id" => $FoundRowData['Shift_Id'],
                                "Shift_No" => $FoundRowData['Shift_No'],
                                "User_Name" => $BalanceData['dsm_name'],
                                "Card_Amount" => $BalanceData['card'],
                                "Cash_Amount" => $BalanceData['cash'],
                                "Total_difference" => $BalanceData['difference'],
                                "Total_Amount" => $totalAmount,
                                "Credit_Amount" => $BalanceData['credit'],
                                "Online_Amount" => $BalanceData['online'],
                                "MobilePay" => $BalanceData['mobilepay'],
                                "Deposit_Amount" => (float)$BalanceData['cash_deposit']
                            ];
                        }, $AttendentData['BalanceData']);
                    } else {
                        $shiftdata_dsm = array_map(function ($BalanceData) use ($FoundRowData) {
                            return [
                                "Dsm_No" => $BalanceData['DSM_No'] ?? '',
                                "Shift_Id" => $FoundRowData['Shift_Id'],
                                "Shift_No" => $FoundRowData['Shift_No'],
                                "User_Name" => $BalanceData['dsm_name'],
                                "Card_Amount" => $BalanceData['card'],
                                "Cash_Amount" => $BalanceData['cash'],
                                "Total_difference" => $BalanceData['difference'],
                                "Total_Amount" => 0,
                                "Credit_Amount" => $BalanceData['credit'],
                                "Online_Amount" => $BalanceData['online'],
                                "MobilePay" => $BalanceData['mobilepay'],
                                "Deposit_Amount" => $BalanceData['cash_deposit']
                            ];
                        }, $AttendentData['BalanceData']);
                    }
                    $FinalData['Card'] = ['image' => $DSM_image, 'shiftdata_dsm' => $shiftdata_dsm];
                    // }  
                    // if ($AttendentData['Type'] == 'Deposit') {
                    $deposit_slip = [];

                    if (isset($params['Deposit_Slip_File'])) {
                        foreach ($params['Deposit_Slip_File'] as $index => $Deposit_Slip_File) {
                            $AttendentData['Image_Type'] = 'deposit';
                            $DSM_deposit = ImageHelper::ImageUpload($AttendentData, $Deposit_Slip_File);
                            $deposit_slip[] = $DSM_deposit;
                        }
                    } else {
                        $deposit_slip = isset($CardData['Deposit']['Deposit_Slip']['Deposit']) ? $CardData['Deposit']['Deposit_Slip']['Deposit'] : [];
                    }
                    $FinalData['Deposit'] = [
                        'Deposit_Slip' => [
                            'Deposit' => $deposit_slip,
                            'Deposit_Slip_Amount' => ($AttendentData['Deposite_Slip_Amount'] == null || $AttendentData['Deposite_Slip_Amount'] == '') ? (isset($CardData['Deposit']['Deposit_Slip']['Deposit_Slip_Amount']) ? $CardData['Deposit']['Deposit_Slip']['Deposit_Slip_Amount'] : null) : $AttendentData['Deposite_Slip_Amount']
                        ]
                    ];
                }
                // Update database
                $updateData = [
                    'Sid' => $FoundRowData['Sid'],
                    'DSM_Deposit_Json' => json_encode($FinalData),
                    'Modified_By' => Auth::guard('admin')->user()->Name,
                    'Modified_Date' => date('Y-m-d H:i:s'),
                ];

                $update = $this->shiftEndManualRepo->Update($FoundRowData['id'], $updateData, $issaved, $wantreturn);
                // ************************************************************************************************************************************ 
                // update petty cash in sitelist
                if ($AttendentData['PettyCash_Amount'] != null || $AttendentData['PettyCash_Amount'] != 0) {

                    $FindSiteData = ['id' => $AttendentData['Sid'], 'Site_Id' => $AttendentData['Site_Id']];
                    $FoundSiteRowData = $this->siteListRepo->FindFirstByArgument($FindSiteData, $isfound);
                    if ($FoundSiteRowData) {
                        $isreturn = false;
                        $NewSitePettyCash = $FoundSiteRowData['Petty_Cash'] - $AttendentData['PettyCash_Amount'];
                        $updateSitedata = ['Petty_Cash' => $NewSitePettyCash];
                        $updateSitePettycash = $this->siteListRepo->Update($FindSiteData['id'], $updateSitedata, $issaved, $isreturn);
                        if (!$issaved) {
                            DB::rollback();
                            return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $FindSiteData['id'] . " Site petty cash update failed"), 501);
                        }
                        $auditarray = [
                            'Sid' =>  $AttendentData['Sid'],
                            'Site_Id' => $AttendentData['Site_Id'],
                            'Module' =>  'Attendant Balancing(PettyCash)',
                            'Operation' => 'Update',
                            'Created_By' => $user->Name,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'ShiftId_' . $AttendentData['Shift_Id'],
                            'New_Value' => 'Avail_' . $FoundSiteRowData['Petty_Cash'] . '_subtract_' . $AttendentData['PettyCash_Amount'],
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    }
                }

                // ************************************************************************************************************************************ 
                // it means Shift end by manual(10022025)                
                $isupdate = true;
                $attendantAmount = $AttendentData['Deposite_Slip_Amount'] ?? null;
                $cardAmount = $CardData['Deposit']['Deposit_Slip']['Deposit_Slip_Amount'] ?? 0;

                $DepositeSaleAmount = ($attendantAmount === null || $attendantAmount === '')
                    ? (float)$cardAmount
                    : (float)$attendantAmount;

                $newpettycashamount = $AttendentData['PettyCash_Amount'] ?? null;
                $oldpettycashamount = $CardData['PettyCash_Amount'] ?? 0;
                $PettyCashAmount = ($newpettycashamount === null || $newpettycashamount === '')
                    ? (float)$oldpettycashamount
                    : (float)$newpettycashamount;


                // Add Count of Offloading count and Status (if user save offloading)(10022025)                                                                    
                $CashSaleAmount =  isset($shiftdata_dsm) ? array_sum(array_column($shiftdata_dsm, 'Cash_Amount')) : 0; //get actual CASH sum of all attan..
                $CollectedAmount = isset($shiftdata_dsm) ? array_sum(array_column($shiftdata_dsm, 'Deposit_Amount')) : 0; // get collected amount sum
                // $DepositeSaleAmount = isset($AttendentData['Deposite_Slip_Amount']) ? (($AttendentData['Deposite_Slip_Amount'] == null || $AttendentData['Deposite_Slip_Amount'] == '') ? (float)$CardData['Deposit']['Deposit_Slip']['Deposit_Slip_Amount'] : (float)$AttendentData['Deposite_Slip_Amount']) : 0;
                // $PettyCashAmount = isset($AttendentData['PettyCash_Amount']) ? (float)$AttendentData['PettyCash_Amount'] : 0;
                $PettyCashRemark = isset($AttendentData['PettyCash_Remark']) ? $AttendentData['PettyCash_Remark'] : null;
                $DepositeSlipAttached = isset($params['Deposit_Slip_File']) ? 1 : '';
                $ShiftJson = [
                    "CASHSale_Amount" => $CashSaleAmount,
                    "Collected_Amount" => $CollectedAmount,
                    "DepositSale_Amount" => $DepositeSaleAmount,
                    "PettyCashAmount" => $PettyCashAmount,
                    "PettyCashRemark" => $PettyCashRemark,
                    "DepositSlip_Attached" => $DepositeSlipAttached,
                ];
                // Unset keys with empty or null values
                foreach ($ShiftJson as $key => $value) {
                    if (empty($value) && $value !== 0) { // Keep value 0 but unset empty or null
                        unset($ShiftJson[$key]);
                    }
                }
                $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($FoundRowData['id'], $ShiftJson, $isupdate);
                if (!$isupdate) {
                    DB::rollback();
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $FoundRowData['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                }
                // ************************************************************************************************************************************
                if (!$issaved) {
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for Update Sid: " . $FoundRowData['id'] . " and ShiftId: " . $FoundRowData['Shift_Id'] . "  ShiftEnd Manual update failed"), 501);
                }
                $auditarray = [
                    'Sid' =>  $AttendentData['Sid'],
                    'Site_Id' => $AttendentData['Site_Id'],
                    'Module' =>  'Attendant Balancing',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'ShiftId_' . $AttendentData['Shift_Id'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            }
            DB::commit();
            return response($this->GenerateResponse(200, [], 'Attendent Balance Save Successfully..'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    private function handleImageUploads($params, $fileKey, $type, &$AttendentData)
    {
        $images = [];
        if (isset($params[$fileKey])) {
            foreach ($params[$fileKey] as $file) {
                $AttendentData['Image_Type'] = $type;
                $uploadedImage = ImageHelper::ImageUpload($AttendentData, $file);
                $images[$type][] = $uploadedImage;
            }
        } else {
            $images[$type] = [];
        }
        return $images;
    }
    // =================**********MOP CHANGE***********===========================================
    //MOP Data fetch by Rocode and Sdate and Edate
    public function FetchMopTrxData(Request $request)
    {
        try {
            $isfound = true;
            $MOPTrxList = [];
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            if ($params['Site_Id'] === -1) {
                $divisionid = [$params['Division_Id']];
                $fetchsites = $this->siteListRepo->FindSiteByDivisionId($divisionid, $isfound);
                if (!empty($fetchsites)) {
                    $params['Sid'] = array_column($fetchsites, 'id');
                }
            } else {
                $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                } elseif (count($site) == 0 && !$this->issuccess) {
                    return response($this->GenerateResponse(500), 500);
                } else {
                    $params['Sid'] = $site['id'];
                }
            }
            // $params['Sid'] = $site['id'];
            if ($params['Start_Date'] > $params['End_Date']) {
                return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
            }
            $MOPTrxList = $this->transactionsRepo->FetchTrxForMOPChange($params, $isfound);
            if ($MOPTrxList === null) {
                return response($this->GenerateResponse(442, [], "MOP Data Not Availble"), 442);
            }
            $resultexcel = $this->transactionsRepo->FindTxnByDateForExcel($params, $isfound);
            if (count($resultexcel) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, ['MOPTrxList' => $MOPTrxList, 'MOPexcel' => $resultexcel], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //update MOP of Trx
    public function UpdateMOPofTrx(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $issuccess = true;
            $wantreturn = true;
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $currentDateTime = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $updateData = [];
            $params = $request->except('_method', '_token');
            $findTrx = ['Sid' => $params['Sid'], 'Transaction_Id' => $params['Transaction_Id']];
            $FindRow = $this->transactionsRepo->FindFirstByArgument($findTrx, $isfound);
            if ($FindRow === null) {
                return response($this->GenerateResponse(442, [], "Transaction Id :-" . $params['Transaction_Id'] . " Not Found"), 442);
            }
            if ($params['MopType'] === 'CASH' || $params['MopType'] === 'ONLINE' || $params['MopType'] === 'PUMPTEST') {
                $updateData = [
                    'Sid' => $params['Sid'],
                    'Transaction_Id' => $params['Transaction_Id'],
                    'MOP' => $params['MopType'],
                    'Depo_No' => null,
                    'Vehicle_No' => null,  //Set value null when cash trx
                    'Driver_Id' => null,   //Driver Name //Set value null when cash trx
                    'Route_Id' => null,    //Cust. No //Set value null when cash trx                                            
                    'Route_Id3' => null, //Cust. Name //Set value null when cash trx                                            
                    'Depo_No' => null,          //Store Order No //Set value null when cash trx
                    'SummaryDate' => date('Y-m-d H:i:s'), //for notify that perticluar row is update on
                ];
                if ($updateData !== null && $updateData !== []) {
                    // when $updateData is filled Array then execute update function
                    $update = $this->transactionsRepo->Update($FindRow['id'], $updateData, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(442, [], "Update Transaction Id :-" . $params['Transaction_Id'] . "Failed"), 442);
                    }
                    //WE DON'T NEED TO SAVE TALLY IN DB (28022025)

                    //New update from (08112024)
                    //For Update Tally Data(We need to delete a perticuler data  after a date  and recall tally cronjob)
                    // $TallyDelete['Date'] = date('Y-m-d', strtotime($FindRow['Transaction_Date']));
                    // $TallyDelete['Site_Id'] = [$FindRow['Site_Id']]; //Site id must be in array
                    // $isDeletedTallyData = $this->tallyDataRepo->DeleteTallyData($TallyDelete, $issuccess);
                    // if ($isDeletedTallyData) {
                    //     // Artisan::call('save:tallydata'); //run tally data save cron after detele old data
                    //     //after change MOP save tally data for site (call it's different controller and function)
                    //     //Call  function of Other Controller
                    //     $TallyController = app(TallyDataMaintainController::class);
                    //     $response = $TallyController->SaveSiteTallyData($TallyDelete['Site_Id']);
                    // }
                    //   $finalData=  $cronjob;
                    //add in audit trails table
                    $auditarray = [
                        'Sid' => $params['Sid'],
                        'Site_Id' => $FindRow['Site_Id'],
                        'Module' =>  'Mop change',
                        'Operation' => 'Save',
                        'Created_By' => $user->Name,
                        'Created_Date' => $currentDateTime,
                        'Old_Value' => $FindRow['MOP'],
                        'New_Value' => $params['MopType'] . '-' . $params['Transaction_Id']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], 'MOP Changed Successfully...'), 200);
                }
            } else if ($params['MopType'] === 'CARD') {
                $updateData = [
                    'Sid' => $params['Sid'],
                    'Transaction_Id' => $params['Transaction_Id'],
                    'MOP' => $params['MopType'],
                    'Depo_No' => $params['Machine_Type'], //Set Machine type in this field(save/update) when Mop is Card
                    'SummaryDate' => date('Y-m-d H:i:s'), //for notify that perticluar row is update on
                ];
                if ($updateData !== null && $updateData !== []) {
                    // when $updateData is filled Array then execute update function
                    $update = $this->transactionsRepo->Update($FindRow['id'], $updateData, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(442, [], "Update Transaction Id :-" . $params['Transaction_Id'] . "Failed"), 442);
                    }
                    //New update from (08112024)
                    // //For Update Tally Data(We need to delete a perticuler data  after a date  and recall tally cronjob)
                    // $trxDate = date('Y-m-d', strtotime($FindRow['Transaction_Date'] . ' -1 day'));
                    // $isDeletedTallyData = $this->tallyDataRepo->DeleteTallyData($trxDate, $issuccess);
                    // if ($isDeletedTallyData) {
                    //     Artisan::call('save:tallydata'); //run tally data save cron after detele old data
                    // }
                    //For Update Tally Data(We need to delete a perticuler data  after a date  and recall tally cronjob)
                    // $TallyDelete['Date'] = date('Y-m-d', strtotime($FindRow['Transaction_Date']));
                    // $TallyDelete['Site_Id'] = [$FindRow['Site_Id']]; //Site id must be in array
                    // $isDeletedTallyData = $this->tallyDataRepo->DeleteTallyData($TallyDelete, $issuccess);
                    // if ($isDeletedTallyData) {
                    //     // Artisan::call('save:tallydata'); //run tally data save cron after detele old data
                    //     //after change MOP save tally data for site (call it's different controller and function)
                    //     //Call  function of Other Controller
                    //     $TallyController = app(TallyDataMaintainController::class);
                    //     $response = $TallyController->SaveSiteTallyData($TallyDelete['Site_Id']);
                    // }

                    //add in audit trails table
                    $auditarray = [
                        'Sid' => $params['Sid'],
                        'Site_Id' => $FindRow['Site_Id'],
                        'Module' =>  'Mop change',
                        'Operation' => 'Save',
                        'Created_By' => $user->Name,
                        'Created_Date' => $currentDateTime,
                        'Old_Value' => $FindRow['MOP'],
                        'New_Value' => $params['MopType'] . '-' . $params['Transaction_Id']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], 'MOP Changed Successfully...'), 200);
                }
            } elseif ($params['MopType'] === 'CREDIT') {

                //From Now Check First Order IsLocal or karan_order(26022025)
                //if found local then we need to follow deduct flow... from customer
                $isfound = true;
                //add site code in params From row of trx
                $params['Site_Id'] = $FindRow['Site_Id'];
                $params['OTP'] = $params['Order_OTP']; //Set Key as we want to find order
                $existingdatacheck = $this->ordermasterRepo->GetOrderByOTPOrderNo($params, $isfound);

                if (count($existingdatacheck) > 0) {
                    $existingdatacheck = json_decode(json_encode($existingdatacheck), true);
                    //if found order in our OrderTable then we need to deduct amount from customer
                    //this is for our local order calculation
                    $Orderdetails = $existingdatacheck[0];
                    //check oredr no, OTP and SiteId
                    if (
                        strtoupper($Orderdetails['Site_Id']) == strtoupper($FindRow['Site_Id']) //we took Trx record siteid for validate.
                        &&
                        strtoupper($Orderdetails['product']) == strtoupper($FindRow['Product_Name'])
                        // $Getorder['product'] == $FindRow['Product_Name']
                    ) {
                        if ($Orderdetails['otp'] === (int)$params['Order_OTP']) {
                            //match OTP
                            if ($Orderdetails['Order_No'] == $params['Order_No']) {
                                //Match Order_No

                                // //check if Order Qty is equal or less than of actual but not grater than the order qty
                                if ($Orderdetails['qty'] >= $FindRow['Volume']) {

                                    // if response Success then update row of trx in db
                                    $updateData = [
                                        'Sid' => $params['Sid'],
                                        'Transaction_Id' => $params['Transaction_Id'],
                                        'MOP' => $params['MopType'],
                                        'Product_Name' => $Orderdetails['product'],
                                        'Unit_Price' => $Orderdetails['unit_price'],
                                        'Amount' => $Orderdetails['unit_price'] * $FindRow['Volume'], //set actual amount 
                                        'Vehicle_No' => preg_replace(['/[\x{00a0}]/u', '/[^\x20-\x7E]/'], ' ', $Orderdetails['vehicle_no']),
                                        'Driver_Id' => $Orderdetails['driver_name'],   //Driver Name
                                        'Route_Id' => $Orderdetails['customer_no'],    //Cust. No                                            
                                        'Route_Id3' => $Orderdetails['customer_name'], //Cust. Name                                            
                                        'Depo_No' => $params['Order_No'],          //Store Order No
                                        'Odometer' => $FindRow['Volume'],          //Store Actual Qty
                                        'SummaryDate' => date('Y-m-d H:i:s'),      //for notify that perticluar row is update on
                                        'Discount_Value' => $Orderdetails['customer_discount'] //Store Customer discount value (it is used in tally)(Gaurav(27092025))
                                    ];
                                    if ($updateData !== null && $updateData !== []) {
                                        // when $updateData is filled Array then execute update function
                                        $update = $this->transactionsRepo->Update($FindRow['id'], $updateData, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            return response($this->GenerateResponse(442, [], "Update Transaction Id :-" . $params['Transaction_Id'] . "Failed"), 442);
                                        }
                                    }
                                    // after upd in trx table deduct actual amount from custmoer amount

                                    $orderId = $Orderdetails['id'];
                                    $updateOrder = [
                                        'Flag' => 1, //for complete
                                        'FuelAmount' =>  $Orderdetails['unit_price'] * $FindRow['Volume'], //Actual Amount
                                        'Data1' => $FindRow['Volume'], // Store Actual Fueled Qty
                                        'Modified_Date' => DateTimeHelper::ZambiaDateTime(), //set Temp Zambia current date(after clearify set date according to them)
                                    ];
                                    //update order flag 0 to 1 for complete
                                    $updateOrd = $this->ordermasterRepo->Update($orderId, $updateOrder, $issaved, $wantreturn);
                                    if (!$issaved) {
                                        return response($this->GenerateResponse(442, [], "Update Order :-" . $params['Order_No'] . "Failed"), 442);
                                    }
                                    //Find customer  for deduction of amount from customer amount
                                    $customer = $this->customerRepo->Search($Orderdetails['Custid'], $isfound);
                                    if (!$isfound) {
                                        throw new Exception("Model Exception : " . __METHOD__ . " customer get/fetch  exception");
                                    }
                                    $cust_ledger = [
                                        'Custid' => $Orderdetails['Custid'],
                                        'EntryType' => 'Debit',                   // Debit  0 and Credit 1
                                        'DateTime' =>  $FindRow['Transaction_Date'],
                                        'Ref_No' => $params['Order_No'],
                                        'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should be deduction of amount from customer amount
                                        'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] - $updateOrder['FuelAmount'],
                                        'Amount' => $updateOrder['FuelAmount'],
                                        'Vehicle_No' => $Orderdetails['vehicle_no'],
                                        'Create_Date' => date('Y-m-d H:i:s')
                                    ];
                                    $custledger = $this->customerledgerRepo->Save($cust_ledger, $issaved, $wantreturn);
                                    if (!$issaved) {
                                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Save Customer Ledger...");
                                    }
                                    $data = ['Customer_Amount' => $customer['Customer_Amount'] - $updateOrder['FuelAmount']]; //We should be deduction of amount from customer amount
                                    $custdetail = $this->customerRepo->Update($customer['id'], $data, $issaved, $wantreturn);
                                    if (!$issaved) {
                                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Update CustomerDetail...");
                                    }
                                } else {
                                    return response($this->GenerateResponse(442, [],  $params['Order_No'] . " Order quantity should not be less than the Actual Quantity"), 442);
                                }
                            } else {
                                return response($this->GenerateResponse(442, [],  $params['Order_No'] . " Order No Does Not Match with Requested Order"), 442);
                            }
                        } else {
                            return response($this->GenerateResponse(442, [],  $params['OTP'] . " OTP Does Not Match with Requested Order"), 442);
                        }
                    } else {
                        return response($this->GenerateResponse(442, [],  " Plant Code Or Product Does Not Match with Requested Order"), 442);
                    }
                } else {
                    $ExecuteGetAPI = '';
                    $ExecuteGetAPI = APIHelper::CallGetAPIByOrderNo($params['Order_No']);
                    if (is_array($ExecuteGetAPI)) {
                        if (!array_key_exists('message', $ExecuteGetAPI)) {
                            $Getorder = $ExecuteGetAPI[0];
                            //check oredr no, OTP and SiteId
                            if (
                                strtoupper($Getorder['plant_code']) == strtoupper($FindRow['Site_Id'])
                                &&
                                strtoupper($Getorder['product']) == strtoupper($FindRow['Product_Name'])
                                // $Getorder['product'] == $FindRow['Product_Name']
                            ) {
                                if ($Getorder['otp'] == $params['Order_OTP']) {
                                    if ($Getorder['order_no'] == $params['Order_No']) {

                                        //check if Order Qty is equal or less than of actual but not grater than the order qty
                                        if ($Getorder['qty'] >= $FindRow['Volume']) {

                                            // if response Success then update row of trx in db
                                            $updateData = [
                                                'Sid' => $params['Sid'],
                                                'Transaction_Id' => $params['Transaction_Id'],
                                                'MOP' => $params['MopType'],
                                                'Product_Name' => $Getorder['product'],
                                                'Unit_Price' => $Getorder['unit_price'],
                                                'Vehicle_No' => preg_replace(['/[\x{00a0}]/u', '/[^\x20-\x7E]/'], ' ', $Getorder['vehicle_no']),
                                                'Driver_Id' => $Getorder['driver_name'],   //Driver Name
                                                'Route_Id' => $Getorder['customer_no'],    //Cust. No                                            
                                                'Route_Id3' => $Getorder['customer_name'], //Cust. Name                                            
                                                'Depo_No' => $params['Order_No'],          //Store Order No
                                                'SummaryDate' => date('Y-m-d H:i:s'),      //for notify that perticluar row is update on
                                            ];
                                            if ($updateData !== null && $updateData !== []) {
                                                // when $updateData is filled Array then execute update function
                                                $update = $this->transactionsRepo->Update($FindRow['id'], $updateData, $issaved, $wantreturn);
                                                if (!$issaved) {
                                                    return response($this->GenerateResponse(442, [], "Update Transaction Id :-" . $params['Transaction_Id'] . "Failed"), 442);
                                                }
                                            }
                                            if ($update != null) {
                                                $difference = $Getorder['qty'] - $FindRow['Volume'];
                                                $SendData[] = [
                                                    "orderNumber" => $params['Order_No'],
                                                    "orderQty" => $Getorder['qty'],
                                                    "actualGiven" => $FindRow['Volume'],
                                                    "diff_qty" => number_format($difference, 2, '.', ''),
                                                    "product" => $Getorder['product'],
                                                    "unit_price" => $Getorder['unit_price'],
                                                    "transactionTime" => $FindRow['Transaction_Date'],
                                                    "attendant" =>  $FindRow['Route_Id2'],
                                                    "shift" => "01",
                                                    "plant_code" => $FindRow['Site_Id'],
                                                    "vehicle_no" => $Getorder['vehicle_no'],
                                                    "driver" => $Getorder['driver_name'],
                                                    "odo" => "0000",
                                                    "rfId" => $FindRow['Tag_Id'],
                                                ];

                                                $PostOrder = APIHelper::CallPostOrderAPI($SendData);
                                                //if response is not proper then rollback it 
                                                if (!is_array($PostOrder)) {
                                                    // if (!array_key_exists('message', $PostOrder)) {
                                                    Log::alert('MOPRollBackOrder_' . $params['Order_No'] . '' . $PostOrder);
                                                    DB::rollback();
                                                    return response($this->GenerateResponse(442, [], "Update MOP Of Transaction Failed Try Again.."), 442);
                                                    // }
                                                }
                                                // Check if the 'message' field exists and matches the 'Not Valid'
                                                if (!isset($PostOrder['message']) || $PostOrder['message'] == 'Not Valid') {
                                                    Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                                    DB::rollback();
                                                    return response($this->GenerateResponse(442, [], "Update MOP Failed Try Again.."), 442);
                                                }
                                                // Check if the 'message' field exists and matches the success message
                                                if (!isset($PostOrder['message']) || $PostOrder['message'] !== 'Order Completed Successfully') {
                                                    Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                                    DB::rollback();
                                                    return response($this->GenerateResponse(442, [], "Update MOP Failed Try Again.."), 442);
                                                }
                                                // Check if 'order_details' exists and is an array with at least one element
                                                // Rollback if 'order_details' is missing or empty
                                                if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0) {
                                                    Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details: ' . print_r($PostOrder, true));
                                                    DB::rollback();
                                                    return response($this->GenerateResponse(442, [], "Update MOP Failed Try Again.."), 442);
                                                }
                                                // Check if 'order_details' inside customer_no is not present exists and is an array
                                                // Rollback if 'customer_no' is missing or empty
                                                if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0 || !isset($PostOrder['order_details'][0]['customer_no'])) {
                                                    Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details or customer_no: ' . print_r($PostOrder, true));
                                                    DB::rollback();
                                                    return response($this->GenerateResponse(442, [], "Update MOP Failed Try Again.."), 442);
                                                }
                                            }
                                        } else {
                                            return response($this->GenerateResponse(442, [],  $params['Order_No'] . " Order quantity should not be less than the Actual Quantity"), 442);
                                        }
                                    } else {
                                        return response($this->GenerateResponse(442, [],  $params['Order_No'] . " Order No Does Not Match with Requested Order"), 442);
                                    }
                                } else {
                                    return response($this->GenerateResponse(442, [],  $params['Order_OTP'] . " OTP Does Not Match with Requested Order"), 442);
                                }
                            } else {
                                return response($this->GenerateResponse(442, [],  " Plant Code Or Product Does Not Match with Requested Order"), 442);
                            }
                        } else {
                            return response($this->GenerateResponse(442, [],  $ExecuteGetAPI['message']), 442);
                        }
                    } else {
                        Log::alert('UpdateMOPRollBackOrder_' . $params['Order_No'] . '__' . print_r($ExecuteGetAPI, true));
                        DB::rollback();
                        return response($this->GenerateResponse(442, [], "Update MOP Of Transaction Failed Try Again.."), 442);
                    }
                }
            }
            if ($params['MopType'] === 'CREDIT') {
                //New update from (08112024)
                //For Update Tally Data(We need to delete a perticuler data  after a date  and recall tally cronjob)
                // $TallyDelete['Date'] = date('Y-m-d', strtotime($FindRow['Transaction_Date']));
                // $TallyDelete['Site_Id'] = [$FindRow['Site_Id']]; //Site id must be in array
                // $isDeletedTallyData = $this->tallyDataRepo->DeleteTallyData($TallyDelete, $issuccess);
                // if ($isDeletedTallyData) {
                // Artisan::call('save:tallydata'); //run tally data save cron after detele old data
                //after change MOP save tally data for site (call it's different controller and function)
                //Call  function of Other Controller
                // $TallyController = app(TallyDataMaintainController::class);
                // $response = $TallyController->SaveSiteTallyData($TallyDelete['Site_Id']);
                // }
                //add in audit trails table
                $auditarray = [
                    'Sid' => $params['Sid'],
                    'Site_Id' => $FindRow['Site_Id'],
                    'Module' =>  'Mop change',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => $currentDateTime,
                    'Old_Value' => $FindRow['MOP'],
                    'New_Value' => $params['MopType'] . '-' . (isset($params['Order_No']) ? $params['Order_No'] : $params['Transaction_Id'])
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], 'MOP Changed Successfully...'), 200);
            }


            // if (array_key_exists('message', $PostOrder)) {
            // if ($updateData !== null && $updateData !== []) {
            // when $updateData is filled Array then execute update function
            // $update = $this->transactionsRepo->Update($FindRow['id'], $updateData, $issaved, $wantreturn);
            // if (!$issaved) {
            //     return response($this->GenerateResponse(442, [], "Update Transaction Id :-" . $params['Transaction_Id'] . "Failed"), 442);
            // }

            // } else {
            //     return response($this->GenerateResponse(442, [], $PostOrder . "<br>Update MOP Failed"), 442);
            // }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // =================================================================================================

    //-------------------For Manual-sale-----------------------------------------------------------------------------
    //Fetch productlist,attendant list 
    public function GetManualSiteRequiredList(Request $request)
    {
        try {
            $isfound = true;
            $ProductList = [];
            $AttendantList = [];
            $attendant = [];
            $params = $request->except('_method', '_token');
            $data = ['Site_Id' => $params['Site_Id']];
            $ProductList = $this->productlistRepo->FindByArgument($data, $isfound);
            if ($ProductList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            // Log::alert($ProductList);
            // ******************************************************************************************************************
            // find old price for closed shift(27032025)(this is for when user wants to add old trx in old closed shift then use different price except current)
            $price = $this->priceChangeRepo->FetchLastPriceForManualSale($params, $isfound);
            // Log::alert($price);
            if (count($price) > 0) {
                // Convert price changes to a key-value map for quick lookup
                $priceChangesMap = collect($price)->keyBy('Product_No');

                // Update the main products array with the new price
                foreach ($ProductList as &$productby) {
                    if (isset($priceChangesMap[$productby['Product_No']])) {
                        $productby['Price'] = $priceChangesMap[$productby['Product_No']]['New_Price'];
                    }
                }
            }
            // ******************************************************************************************************************
            $AttendantList = $this->UsermasterRepo->FindByArgument($data, $isfound);
            if ($AttendantList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $SelectedShift = $this->shiftEndManualRepo->FetchShiftByShiftId($params, $isfound);
            if ($SelectedShift === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if ($SelectedShift != null) {
                $shiftData = json_decode($SelectedShift['Pump_Json'], true);
                $attendant = array_values(array_map(function ($item) {
                    return [
                        "Attendant_Name" => $item["Attendant_Name"],
                        "Attendant" => $item["Attendant"]
                    ];
                }, array_filter($shiftData, function ($item) {
                    return isset($item["isELCSelected"]) && $item["isELCSelected"] === true;
                })));

                $attendant = array_values(array_unique($attendant, SORT_REGULAR));
            }

            return response()->json($this->GenerateResponse(200, ['ProductList' => $ProductList, 'AttendantList' => $AttendantList, 'FilteredAttendant' => $attendant], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Fetch manual site shift data
    public function FetchManualSiteShift(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $Shiftlist = [];
            $Shiftlist = $this->shiftEndManualRepo->GetShiftListForManualSite($params, $isfound);
            if ($Shiftlist === null) {
                return response($this->GenerateResponse(442, [], "Ro Data Not Availble"), 442);
            }
            return response($this->GenerateResponse(200, ['Shiftlist' => $Shiftlist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Shift list for Final Shift End Checkpoint(12022025)
    public function FetchManualShiftForFinalCheckpoint(Request $request)
    {
        try {
            //This funaciton is use for only ShiftEnd Final CheckPoint
            $isfound = true;
            $params = $request->except('_method', '_token');
            $Shiftlist = [];
            $Shiftlist = $this->shiftEndManualRepo->FetchShiftListForFinalCheck($params, $isfound);
            if ($Shiftlist === null) {
                return response($this->GenerateResponse(442, [], "Shift Data Not Availble"), 442);
            }
            return response($this->GenerateResponse(200, ['Shiftlist' => $Shiftlist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get Ro manual sale shift data // (Not in use)from(22102024)
    public function GetManualSiteShiftData(Request $request)
    {
        try {
            $isfound = true;
            $ShiftRow = [];
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                // $ShiftRow = $this->shiftEndManualRepo->GetManualSiteShiftDifference($params, $isfound);
                // if ($ShiftRow == null && $isfound == false) {
                //     return response($this->GenerateResponse(442, [], "Shift Data Not Availble"), 442);
                // }
                return response($this->GenerateResponse(200, ['ShiftRow' => $ShiftRow], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get Ro manual sale shift dates 
    public function GetManualShiftDateList($Rocode)
    {
        try {
            $isfound = true;
            $ShiftDateList = [];

            $ShiftDateList = $this->shiftEndManualRepo->GetSiteShiftOpenDates($Rocode, $isfound);
            if ($ShiftDateList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['ShiftDateList' => $ShiftDateList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Verify order by orderno
    public function GetVerifyOrderNo(Request $request)
    {
        try {
            $isfound = true;
            $ProductList = [];
            $params = $request->except('_method', '_token');

            if ($params['MOP'] === 'CREDIT') {
                $isfound = true;
                $existingdatacheck = $this->ordermasterRepo->GetOrderByOTPOrderNo($params, $isfound);

                if (count($existingdatacheck) > 0) {
                    $existingdatacheck = json_decode(json_encode($existingdatacheck), true);
                    //Check if Order Create By Authorized Person or not If yes then add mobileno in existing order array.
                    $isAthorizedUser = CommonHelper::IsAuthorizedUser($existingdatacheck[0]['isauthorizeid']);
                    if ($isAthorizedUser !== 0) {
                        $existingdatacheck[0]['Authorize_No'] = $isAthorizedUser;
                    }
                    $existingdatacheck[0]['isorderlocal'] = 1; //this key identify that order is from our side and check it further in save manual trx 
                    // Temp comment until get response from client side (Working properly)
                    // $existingdatacheck[0]['isordupdated'] = 0; //order price not updated(03062025)(Gaurav)
                    // ******************************************************************************************************************
                    //(this is for if user is trying to execute order in old shift and old shift has different price so we need to set price according to that with discount if found)(03062025)(Gaurav)
                    // $data = [
                    //     'Site_Id'    => $params['Site_Id'],
                    //     'Product_No' => $existingdatacheck[0]['Product_No']
                    // ];
                    // $product = $this->productlistRepo->FindFirstByArgument($data, $isfound);
                    // if ($product === null || !$isfound) {
                    //     throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                    // }
                    // // Fetch old price for closed shift
                    // $price = $this->priceChangeRepo->FetchLastPriceForManualSale($params, $isfound);
                    // if (count($price) > 0) {
                    //     $priceChangesMap = collect($price)->keyBy('Product_No');
                    //     $productNo = $product['Product_No'];
                    //     if (isset($priceChangesMap[$productNo])) {
                    //         $oldPrice = $product['Price'];
                    //         $newPrice = $priceChangesMap[$productNo]['New_Price'];
                    //         if ($oldPrice != $newPrice) {
                    //             // Price changed (NOW Find Discount of that customer and calculate new price and amount)
                    //             $FindDiscount = ['Site_Id' => $params['Site_Id'], 'Cust_Id' => $existingdatacheck[0]['Custid'], 'Product' => $existingdatacheck[0]['product']];
                    //             $CustDiscount = $this->customerRepo->GetCustPrice($FindDiscount, $isfound);
                    //             if (count($CustDiscount) > 0) {
                    //                 $custdiscount  =  $CustDiscount[0]->discount; // result with stdclass
                    //                 $updatedprice = $newPrice - $custdiscount;
                    //                 $existingdatacheck[0]['unit_price'] = number_format($updatedprice, 2, '.', "");
                    //                 $existingdatacheck[0]['isordupdated'] = 1; //order price updated
                    //                 $existingdatacheck[0]['custdiscount'] = $custdiscount; //order price updated
                    //             }
                    //         }
                    //     }
                    // }
                    // ******************************************************************************************************************
                    return response($this->GenerateResponse(200, ['isOrderVerify' => 1, 'message' => $params['Order_No'] . ' Order No Verified Successfully..', 'GetOrder' => $existingdatacheck[0]], '', true), 200);
                } else {
                    //verify Order From KaranLive Get API
                    $ExecuteGetAPI = '';
                    $ExecuteGetAPI = APIHelper::CallGetAPIByOrderNo($params['Order_No']);
                    if (is_array($ExecuteGetAPI)) {
                        if (!array_key_exists('message', $ExecuteGetAPI)) {
                            $Getorder = $ExecuteGetAPI[0];
                            //check oredr no, OTP and SiteId
                            if (
                                strtoupper($Getorder['plant_code']) == strtoupper($params['Site_Id'])
                                // &&
                                // strtoupper($Getorder['product']) == strtoupper($params['Product'])
                            ) {
                                if ($Getorder['otp'] == $params['OTP']) {
                                    if ($Getorder['order_no'] == $params['Order_No']) {
                                        return response($this->GenerateResponse(200, ['isOrderVerify' => 1, 'message' => $params['Order_No'] . ' Order No Verified Successfully..', 'GetOrder' => $ExecuteGetAPI[0]], '', true), 200);
                                    } else {
                                        return response($this->GenerateResponse(442, [],  $params['Order_No'] . " Order No Does Not Match with Requested Order"), 442);
                                    }
                                } else {
                                    return response($this->GenerateResponse(442, [],  $params['OTP'] . " OTP Does Not Match with Requested Order"), 442);
                                }
                            } else {
                                return response($this->GenerateResponse(442, [],  " Ro Code Or Product Does Not Match with Requested Order"), 442);
                            }
                        } else {
                            return response($this->GenerateResponse(442, [],  $ExecuteGetAPI['message']), 442);
                        }
                    } else {
                        return response($this->GenerateResponse(442, [],  $ExecuteGetAPI), 442);
                    }
                }
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //  CASH Part is not working From (22102024) So this function is also not in use
    //Find Difference of CARD and CREDID For CASH Data.
    public function GetTrxDifferenceForCashMOP(Request $request)
    {
        try {
            $isfound = true;
            $TrxCashDiff = [];
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $TrxCashDiff = $this->transactionsRepo->GetDifferenceOfTrxForManualSale($params, $isfound);
                if ($TrxCashDiff === null) {
                    return response($this->GenerateResponse(442, [], "Shift Data Not Availble"), 442);
                }
                return response($this->GenerateResponse(200, ['TrxCashDiff' => $TrxCashDiff], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //save manual trx
    public function SaveManualTrx(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $wantreturn = true;
            $saveManualTrx = [];
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $params = $request->except('_method', '_token');
            // // ********************************************************************************************************************************
            // //for Log Print and verify....(24012025)
            // // ********************************************************************************************************************************
            // $message = "\n=======================*ManualSaleParams*==========================================================\n\n";
            // $message .= 'ManualSaleParams_' . json_encode($params) . "\n";
            // $message .= "\n====================================================================================================\n\n";
            // Log::alert($message);
            // // ********************************************************************************************************************************
            $currentDateTime = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();

            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {

                $ISShiftClose = 0; //When shift is open(set open default (it is use for generate tally if shift is closed)).
                // when shift is closed
                // First Check Cash trx and calculate it and update cash volume and amount then save card or Credit acutual volume or amount
                if ($params['MOP'] === 'CARD' || $params['MOP'] === 'CREDIT' || $params['MOP'] === 'MOBILEPAY' || $params['MOP'] === 'KAZANG') {
                    //for Log Print and verify....(24012025)
                    // // ********************************************************************************************************************************
                    // $message = "\n=======================*ManualSale_Step_1*==========================================================\n\n";
                    // $message .= 'ManualSaleGetMOP_' . $params['MOP'] . '_Site_Shift_' . $params['Shift_Id']['Site_Id'] . '_' . $params['Shift_Id']['Shift_Id'] . "\n";
                    // $message .= "\n====================================================================================================\n\n";
                    // Log::alert($message);
                    // // ********************************************************************************************************************************
                    //Check Actual Shift Status again from db (11042025)
                    $FindShiftStatus = ['Site_Id' => $params['Shift_Id']['Site_Id'], 'Shift_Id' => $params['Shift_Id']['Shift_Id']];
                    $FindShiftActualStatus = $this->shiftEndManualRepo->FindFirstByArgument($FindShiftStatus, $isfound);
                    // $ShiftStatus = is_array($params['Shift_Id']) ? $params['Shift_Id']['Status'] : 0; //old method 
                    $ShiftStatus = $FindShiftActualStatus['Status']; //Find Actual status of Shift(open or closed)
                    // //for Log Print and verify....(24012025)
                    // // ********************************************************************************************************************************
                    // $message = "\n=======================*ManualSale_Step_2*==========================================================\n\n";
                    // $message .= 'ManualSaleGetShiftStatus_' . $ShiftStatus . '_Site_Shift_' . $params['Shift_Id']['Site_Id'] . '_' . $params['Shift_Id']['Shift_Id'] . "\n";
                    // $message .= "\n====================================================================================================\n\n";
                    // Log::alert($message);
                    // // ********************************************************************************************************************************
                    if ($ShiftStatus === 1) {
                        $ISShiftClose = 1; //When shift is close..
                        // //for Log Print and verify....(24012025)
                        // // ********************************************************************************************************************************
                        // $message = "\n=======================*ManualSale_Step_3*==========================================================\n\n";
                        // $message .= 'ManualSaleGetShiftStatusClosed_' . $ShiftStatus . '_Site_Shift_' . $params['Shift_Id']['Site_Id'] . '_' . $params['Shift_Id']['Shift_Id'] . "\n";
                        // $message .= "\n====================================================================================================\n\n";
                        // Log::alert($message);
                        // // ********************************************************************************************************************************
                        //this condition is work for if duplicate CREDIT order Received, Do not Deduct from CASH
                        //Check If Credit Order is found in our Trx table if Found Then Do not need to subtract Volume in CASH
                        if ($params['MOP'] === 'CREDIT') {
                            if ($params['IsOrderVerify'] === 1) {
                                if ($params['OrderDetails'] != null) {
                                    // //for Log Print and verify....(24012025)
                                    // // ********************************************************************************************************************************
                                    // $message = "\n=======================*ManualSale_Step_4*==========================================================\n\n";
                                    // $message .= 'ManualSaleGetShiftClosedCreditOrd_' . json_encode($params['OrderDetails']) . "\n";
                                    // $message .= "\n====================================================================================================\n\n";
                                    // Log::alert($message);
                                    // // ********************************************************************************************************************************
                                    // $datacheck = [
                                    //     "Site_Id" => $params['Site_Id'],
                                    //     "Product" => $params['Product'],
                                    //     "Order_No" => $params['Order_No']
                                    // ];
                                    // $checktrans = $this->transactionsRepo->checktransaction($datacheck, $isfound);
                                    // //for Log Print and verify....(24012025)
                                    // // ********************************************************************************************************************************
                                    // $message = "\n=======================*creditchecktrx*==========================================================\n\n";
                                    // $message .= 'creditchecktrx_' . json_encode($checktrans) . "\n";
                                    // $message .= "\n====================================================================================================\n\n";
                                    // Log::alert($message);
                                    // // ********************************************************************************************************************************
                                    // if (!is_array($checktrans) || empty($checktrans)) {
                                    //Order Not found in trx tabel so we need to deduct CASH By Attendant
                                    $GetTrxSum = $this->transactionsRepo->GetSumOfCashTrx($params, $isfound);

                                    // //for Log Print and verify....(24012025)
                                    // // ********************************************************************************************************************************
                                    // $message = "\n=======================*ManualSaleGetTrxSumForCredit_Step_5*==========================================================\n\n";
                                    // $message .= 'ManualSaleGetTrxSumForCredit_' . json_encode($GetTrxSum) . "\n";
                                    // $message .= "\n====================================================================================================\n\n";
                                    // Log::alert($message);
                                    // // ********************************************************************************************************************************

                                    if ($GetTrxSum != null) {
                                        $GetTrxSum = json_decode(json_encode($GetTrxSum), true);
                                        for ($i = 0; $i < count($GetTrxSum); $i++) {
                                            $FinalVol = 0;
                                            $FinalAmt = 0;
                                            $iscashupdate = false;
                                            //old Working (20032025) (Gaurav)
                                            //*************************************************************************************************** */
                                            // if ($params['Product'] == 'Petrol') {
                                            //     if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                            //         if ($GetTrxSum[$i]['petrol_vol'] != 0) {
                                            //             $petrol_vol = number_format($GetTrxSum[$i]['petrol_vol'], 2, '.', "");
                                            //             $petrol_amt = number_format($GetTrxSum[$i]['petrol_amt'], 2, '.', "");
                                            //             $FinalVol =  $petrol_vol - $params['Volume'];
                                            //             $FinalAmt =  $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                            //             $iscashupdate = true;
                                            //         }
                                            //     }
                                            // } else if ($params['Product'] == 'Diesel') {
                                            //     if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                            //         if ($GetTrxSum[$i]['diesel_vol'] != 0) {
                                            //             $diesel_vol = number_format($GetTrxSum[$i]['diesel_vol'], 2, '.', "");
                                            //             $diesel_amt = number_format($GetTrxSum[$i]['diesel_amt'], 2, '.', "");
                                            //             $FinalVol = $diesel_vol - $params['Volume'];
                                            //             $FinalAmt =  $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                            //             $iscashupdate = true;
                                            //         }
                                            //     }
                                            // }
                                            //New Logic implement for dynamic product (20032025) (Gaurav)
                                            //*************************************************************************************************** */
                                            if (in_array($params['Product'], ['Petrol', 'Diesel', 'Kerosene', 'Blend'])) {
                                                $productKey = strtolower($params['Product']); // Convert to lowercase for uniformity
                                                $volKey = "{$productKey}_vol";
                                                $amtKey = "{$productKey}_amt";
                                                // //for Log Print and verify....(24012025)
                                                // // ********************************************************************************************************************************
                                                // $message = "\n=======================*ManualSale_Step_6*==========================================================\n\n";
                                                // $message .= 'ManualSaleGetCredit_Attendant_(' . $params['Attendant_Name'] . ')_ProductKey_(' . $productKey . ')' . "\n";
                                                // $message .= "\n====================================================================================================\n\n";
                                                // Log::alert($message);
                                                // // ********************************************************************************************************************************

                                                if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                                    if (!empty($GetTrxSum[$i][$volKey]) && $GetTrxSum[$i][$volKey] != 0) {
                                                        $product_vol = number_format($GetTrxSum[$i][$volKey], 2, '.', "");
                                                        $product_amt = number_format($GetTrxSum[$i][$amtKey], 2, '.', "");
                                                        $FinalVol = $product_vol - $params['Volume'];
                                                        $FinalAmt = $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                                        $iscashupdate = true;
                                                        // //for Log Print and verify....(24012025)
                                                        // // ********************************************************************************************************************************
                                                        // $message = "\n=======================*ManualSale_Step_7*==========================================================\n\n";
                                                        // $message .= 'ManualSaleGetCredit_ProductVol_(' . $product_vol . ')_CreditOrdVol_(' . $params['Volume'] . ')' . "\n";
                                                        // $message .= 'ManualSaleGetCredit_Attendant_(' . $params['Attendant_Name'] . ')_FinalVolForUpdate_(' . $FinalVol . ')' . "\n";
                                                        // $message .= "\n====================================================================================================\n\n";
                                                        // Log::alert($message);
                                                        // // ********************************************************************************************************************************
                                                    }
                                                }
                                            }
                                            //*************************************************************************************************** */
                                            if ($FinalVol != 0 || $iscashupdate == true) {
                                                $updaterow = [
                                                    'Sid' => $site['id'],
                                                    'Volume' => $FinalVol,
                                                    'Amount' => $FinalAmt,
                                                ];

                                                // //for Log Print and verify....(24012025)
                                                // // ********************************************************************************************************************************
                                                // $message = "\n=======================*ManualSale_CASH_Update_Step_8*==============================================\n\n";
                                                // $message .= "shiftclosed and update cash trx\n";
                                                // $message .= "===================================================================================================================\n";
                                                // $message .= "" . json_encode($updaterow) . "\n";
                                                // $message .= "==================================================================================\n";
                                                // Log::alert($message);
                                                // //*********************************************************************************************************************************

                                                $updateTrx = $this->transactionsRepo->Update($GetTrxSum[$i]['id'], $updaterow, $issaved, $wantreturn);
                                                if (!$issaved) {
                                                    $message = "Model Exception : " . __METHOD__ . " exception for Transaction id : " .  $GetTrxSum[$i]['Transaction_Id'] . " Transaction update failed";
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                    // }
                                }
                            }
                        } else {
                            //For Other MOP No Need to Check Condition work as usual....
                            $GetTrxSum = $this->transactionsRepo->GetSumOfCashTrx($params, $isfound);
                            // //for Log Print and verify....(24012025)
                            // // ********************************************************************************************************************************
                            // $message = "\n=======================*ManualSaleGetTrxSum*==========================================================\n\n";
                            // $message .= 'ManualSaleGetTrxSum_' . json_encode($GetTrxSum) . "\n";
                            // $message .= "\n====================================================================================================\n\n";
                            // Log::alert($message);
                            // // ********************************************************************************************************************************

                            if ($GetTrxSum != null) {
                                $GetTrxSum = json_decode(json_encode($GetTrxSum), true);

                                for ($i = 0; $i < count($GetTrxSum); $i++) {
                                    $FinalVol = 0;
                                    $FinalAmt = 0;
                                    $iscashupdate = false;
                                    //old Working (20032025) (Gaurav)
                                    //*************************************************************************************************** */
                                    // if ($params['Product'] == 'Petrol') {
                                    //     if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                    //         if ($GetTrxSum[$i]['petrol_vol'] != 0) {
                                    //             $petrol_vol = number_format($GetTrxSum[$i]['petrol_vol'], 2, '.', "");
                                    //             $petrol_amt = number_format($GetTrxSum[$i]['petrol_amt'], 2, '.', "");
                                    //             $FinalVol =  $petrol_vol - $params['Volume'];
                                    //             $FinalAmt =  $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                    //             $iscashupdate = true;
                                    //         }
                                    //     }
                                    // } else if ($params['Product'] == 'Diesel') {
                                    //     if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                    //         if ($GetTrxSum[$i]['diesel_vol'] != 0) {
                                    //             $diesel_vol = number_format($GetTrxSum[$i]['diesel_vol'], 2, '.', "");
                                    //             $diesel_amt = number_format($GetTrxSum[$i]['diesel_amt'], 2, '.', "");
                                    //             $FinalVol = $diesel_vol - $params['Volume'];
                                    //             $FinalAmt =  $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                    //             $iscashupdate = true;
                                    //         }
                                    //     }
                                    // }
                                    //*************************************************************************************************** */
                                    //New Logic implement for dynamic product (20032025) (Gaurav)
                                    //*************************************************************************************************** */
                                    // if (in_array($params['Product'], ['Petrol', 'Diesel', 'Kerosene', 'Blend'])) {
                                    $productKey = strtolower($params['Product']); // Convert to lowercase for uniformity
                                    $volKey = "{$productKey}_vol";
                                    $amtKey = "{$productKey}_amt";

                                    if ($params['Attendant_Name'] == $GetTrxSum[$i]['Attendant_Name']) {
                                        if (!empty($GetTrxSum[$i][$volKey]) && $GetTrxSum[$i][$volKey] != 0) {
                                            $product_vol = number_format($GetTrxSum[$i][$volKey], 2, '.', "");
                                            $product_amt = number_format($GetTrxSum[$i][$amtKey], 2, '.', "");
                                            $FinalVol = $product_vol - $params['Volume'];
                                            $FinalAmt = $FinalVol * $params['Price'];  // calculate amount with current price and vol..(31122024)
                                            $iscashupdate = true;
                                        }
                                    }
                                    // }
                                    //*************************************************************************************************** */
                                    if ($FinalVol != 0 || $iscashupdate == true) {
                                        $updaterow = [
                                            'Sid' => $site['id'],
                                            'Volume' => $FinalVol,
                                            'Amount' => $FinalAmt,
                                        ];

                                        // //for Log Print and verify....(24012025)
                                        // // ********************************************************************************************************************************
                                        // $message = "\n=======================*ManualSale*==============================================\n\n";
                                        // $message .= $params['Site_Id'] . "shiftclosed shiftid_" . $params['Shift_Id']['Shift_Id'] . "and update cash trx\n";
                                        // $message .= "===================================================================================================================\n";
                                        // $message .= "" . json_encode($updaterow) . "\n";
                                        // $message .= "==================================================================================\n";
                                        // Log::alert($message);
                                        // // *********************************************************************************************************************************

                                        $updateTrx = $this->transactionsRepo->Update($GetTrxSum[$i]['id'], $updaterow, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            $message = "Model Exception : " . __METHOD__ . " exception for Transaction id : " .  $GetTrxSum[$i]['Transaction_Id'] . " Transaction update failed";
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                if ($params['MOP'] === 'CREDIT') {
                    //We need to save trx date between shift soo Get shift open time and Add 10 minutes
                    $trx_date = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                    if ($params['IsOrderVerify'] === 1) {
                        if ($params['OrderDetails'] != null) {

                            $datacheck = [
                                "Site_Id" => $params['Site_Id'],
                                "Product" => $params['Product'],
                                "Order_No" => $params['Order_No']
                            ];
                            $checktrans = $this->transactionsRepo->checktransaction($datacheck, $isfound);
                            // if (!is_array($checktrans)) {
                            if (!is_array($checktrans) || empty($checktrans)) {

                                $saveManualTrx = [
                                    'Sid' => $site['id'],
                                    'Site_Id' => $site['Site_Id'],
                                    'Transaction_Date' =>  date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift
                                    'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                                    'MOP' => $params['MOP'],
                                    'Product_Name' => $params['Product'],
                                    'DSM_No' => $params['Attendant'],
                                    'Unit_Price' => $params['OrderDetails']['unit_price'],
                                    'Volume' => $params['Volume'],
                                    'Amount' => $params['Amount'],
                                    'Receipt' => $params['Receipt'],
                                    'Odometer' => $params['OrderDetails']['qty'], //add Order qty inplace of Odometer (18022025)(Gaurav)
                                    'Vehicle_No' => preg_replace(['/[\x{00a0}]/u', '/[^\x20-\x7E]/'], ' ', $params['OrderDetails']['vehicle_no']),
                                    'Driver_Id' => $params['OrderDetails']['driver_name'],   //Driver Name
                                    'Route_Id' => $params['OrderDetails']['customer_no'],    //Cust. No                                            
                                    'Route_Id3' => $params['OrderDetails']['customer_name'], //Cust. Name
                                    'Route_Id2' => $params['Attendant_Name'],    //DSM Name(attendent name)
                                    'Depo_No' => $params['Order_No'], //Store Order No 
                                    'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '', //Store Shift id in trx table,
                                    'MOP_Data3' => isset($params['OrderDetails']['isorderlocal']) ? $params['OrderDetails']['isorderlocal'] : 2, //Sotre Order (1=>local, 2=>karan) (28022025) (to identify order is genrate by Relcon side or not)
                                    'Previous_Odometer' => $params['Odometer'], // Store actual Odometer value from order completed,
                                    'Discount_Value' => (int)$params['OrderDetails']['customer_discount'] //Store Customer discount value (it is used in tally)(Gaurav(27092025))
                                ];

                                if ($saveManualTrx !== null && $saveManualTrx !== []) {

                                    // //for Log Print and verify....(24012025)
                                    // // ******************************************************************************************************
                                    // $message = "\n=======================*ManualSale*==============================================================================\n";
                                    // $message .= "save " . $params['MOP'] . " trx\n";
                                    // $message .= "===================================================================================================================\n";
                                    // $message .= " " . json_encode($saveManualTrx) . "\n";
                                    // $message .= "===================================================================================================================\n";
                                    // Log::alert($message);
                                    // //**************************************************************************************************** */

                                    // when $saveManualTrx is filled Array then execute save function
                                    $save = $this->transactionsRepo->Save($saveManualTrx, $issaved, $wantreturn);
                                    if (!$issaved) {
                                        return response($this->GenerateResponse(442, [], "Save Transaction Id :-" . $saveManualTrx['Transaction_Id'] . "Failed"), 442);
                                    }
                                    //if order generate from our side then no need to send post request to thier API
                                    if (!isset($params['OrderDetails']['isorderlocal'])) {
                                        $OrderQTY = $params['OrderDetails']['qty'];
                                        //make new post request payload (For Karan Live URL)
                                        $difference = $OrderQTY - $params['Volume'];
                                        $SendData[] = [
                                            "orderNumber" => $params['Order_No'],
                                            "orderQty" => $OrderQTY,
                                            "actualGiven" => $params['Volume'],
                                            "diff_qty" => number_format($difference, 2, '.', ''),
                                            "product" => $params['OrderDetails']['product'],
                                            "unit_price" => $params['OrderDetails']['unit_price'],
                                            "transactionTime" => DateTimeHelper::ZambiaDateTime(), //set Temp Zambia current date(after clearify set date according to them)
                                            "attendant" =>  $params['Attendant_Name'],
                                            "shift" => "01",
                                            "plant_code" => $params['Site_Id'],
                                            "vehicle_no" => $params['OrderDetails']['vehicle_no'],
                                            "driver" => $params['OrderDetails']['driver_name'],
                                            "odo" => $params['Odometer'],
                                            "rfId" => '',
                                        ];

                                        $PostOrder = APIHelper::CallPostOrderAPI($SendData);
                                        //if response is not proper then rollback it 
                                        if (!is_array($PostOrder)) {
                                            // if (!array_key_exists('message', $PostOrder)) {
                                            Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' ' . $PostOrder);
                                            DB::rollback();
                                            return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                            // }
                                        }
                                        // Check if the 'message' field exists and matches the 'Not Valid'
                                        if (!isset($PostOrder['message']) || $PostOrder['message'] == 'Not Valid') {
                                            Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                            DB::rollback();
                                            return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                        }
                                        // Check if the 'message' field exists and matches the success message
                                        if (!isset($PostOrder['message']) || $PostOrder['message'] !== 'Order Completed Successfully') {
                                            Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                            DB::rollback();
                                            return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                        }
                                        // Check if 'order_details' exists and is an array with at least one element
                                        // Rollback if 'order_details' is missing or empty
                                        if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0) {
                                            Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details: ' . print_r($PostOrder, true));
                                            DB::rollback();
                                            return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                        }
                                        // Check if 'order_details' inside customer_no is not present exists and is an array
                                        // Rollback if 'customer_no' is missing or empty
                                        if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0 || !isset($PostOrder['order_details'][0]['customer_no'])) {
                                            Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details or customer_no: ' . print_r($PostOrder, true));
                                            DB::rollback();
                                            return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                        }
                                    } else {
                                        //this is for our local order calculation
                                        $orderId = $params['OrderDetails']['id'];
                                        $updateOrder = [
                                            'Flag' => 1, //for complete
                                            'FuelAmount' => $params['Amount'], //Actual Amount
                                            'Data1' => $params['Volume'], // Store Actual Fueled Qty
                                            'Data3' => $params['Receipt'], // Store Receipt No
                                            'Modified_Date' => DateTimeHelper::ZambiaDateTime(), //set Temp Zambia current date(after clearify set date according to them)
                                        ];
                                        // Temp comment until get response from client side (Working properly)
                                        // //update order flag 0 to 1 for complete
                                        // //=====================================================================================================================================
                                        // //New logic added (If Order Price Updated by logic then upd in ord_master) (03062025)(Gaurav) (because if user added order in old shift and old shift has different price then upd ord & ord_master)
                                        // if (isset($params['OrderDetails']['isorderlocal']) && $params['OrderDetails']['isorderlocal'] === 1) { //isorderlocal = 1 (order price updated)
                                        //     $updateOrder['custamt'] = $params['Amount'];
                                        //     $updateOrder['Cust_Price'] = $params['Cust_Price'];
                                        // }
                                        // //=====================================================================================================================================
                                        $updateOrd = $this->ordermasterRepo->Update($orderId, $updateOrder, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            return response($this->GenerateResponse(442, [], "Update Order :-" . $params['Order_No'] . "Failed"), 442);
                                        }
                                        //Find customer  for deduction of amount from customer amount
                                        $customer = $this->customerRepo->Search($params['OrderDetails']['Custid'], $isfound);
                                        if (!$isfound) {
                                            throw new Exception("Model Exception : " . __METHOD__ . " customer get/fetch  exception");
                                        }
                                        $cust_ledger = [
                                            'Custid' => $params['OrderDetails']['Custid'],
                                            'EntryType' => 'Debit',                   // Debit  0 and Credit 1
                                            'DateTime' =>   date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift, (we put date between that shift because they want to match records with tally and in tally data get by shift soo)
                                            'Ref_No' => $params['Order_No'],
                                            'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should be deduction of amount from customer amount
                                            'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] - $params['Amount'],
                                            'Amount' => $params['Amount'],
                                            'Extra1' => $customer['Customer_Amount'] - $params['Amount'], //Store customer_amount Value in this field
                                            'Vehicle_No' => $params['Vehicle_No'],
                                            'Create_Date' => $Zambiadatetime
                                        ];
                                        $custledger = $this->customerledgerRepo->Save($cust_ledger, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . "Error In Save Customer Ledger...");
                                        }
                                        $data = ['Customer_Amount' => $customer['Customer_Amount'] - $params['Amount']]; //We should be deduction of amount from customer amount
                                        $custdetail = $this->customerRepo->Update($customer['id'], $data, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . "Error In Update CustomerDetail...");
                                        }
                                        //Send Wp Msg of order completed
                                        $custdata['id'] = $customer['id'];
                                        $custmail = $this->customerRepo->FindFirstByArgument($custdata, $isfound);
                                        $driverno = isset($params['OrderDetails']['driver_no']) ? $params['OrderDetails']['driver_no'] : '';
                                        $authorizeno = isset($params['OrderDetails']['Authorize_No']) ? $params['OrderDetails']['Authorize_No'] : '';
                                        $datawp = [
                                            'Order_No' => $params['Order_No'], //get value from updateorder                                        
                                            'Qty' => $params['Volume'],
                                            'Mobile_No' => $custmail['Mobile_No'],
                                            'Site_Name' => $site['Site_Name'],
                                            'Driver_No' => $driverno,
                                            'Authorize_No' => $authorizeno,
                                            'Flag' => 1, //Complete Order (set 1 direct for validate to send WP msg)
                                        ];
                                        if (count($custmail) > 0) {
                                            // send Msg to customer  
                                            $type = 1; // for Order
                                            if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                                                // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                                                //New developed using queue send wpmsg(Gaurav (04032025))
                                                // Dispatch Wp message job to the queue
                                                SendWhatsAppMessageJob::dispatch($type, $datawp);
                                            }
                                        }
                                    }
                                    //If Trx saved and if Shift Closed Then save it in tallydata direct
                                    if ($ISShiftClose === 1) {
                                        //From Now (10022025) it is not in use (because of tally data fetch from direct trx table)

                                        //after shift close save tally data for manual site (call different controller and function)
                                        //Call  function of Other Controller
                                        // $TallyController = app(TallyDataMaintainController::class);
                                        // $data = ['Site' => $params, 'Trx' => $save];
                                        // $params['TrxId'] = $save['Transaction_Id'];
                                        // $response = $TallyController->SaveShiftClosedTrxToTally($params);
                                    }
                                    // ************************************************************************************************************************************
                                    // Add Count of CARD sale and Status (if User update value of CARD,MobilePay  trx)(10022025)
                                    $count = $this->transactionsRepo->FetchCountOfMOPShiftTrx($params, $isfound);
                                    $count = (count($count) != 0) ? json_decode(json_encode($count), true) : '';
                                    $isupdate = true;
                                    $shiftrowid = is_array($params['Shift_Id']) ? $params['Shift_Id']['id'] : 0;
                                    $KeyAmount = $params['MOP'] . 'Sale_Amount';
                                    $KeyStatus = $params['MOP'] . 'Sale_Status';
                                    $KeyCount = $params['MOP'] . 'Sale_Count';
                                    $ShiftJson = [
                                        // $KeyAmount => $count[0]['amt'],
                                        $KeyCount => $count[0]['count'],
                                        $KeyStatus => 1
                                    ];
                                    $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($shiftrowid, $ShiftJson, $isupdate);
                                    if (!$isupdate) {
                                        DB::rollback();
                                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $shiftrowid . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                                    }
                                    // ************************************************************************************************************************************
                                    //Save Audit Trails
                                    $auditarray = [
                                        'Sid' =>  $site['id'],
                                        'Site_Id' => $params['Site_Id'],
                                        'Module' =>  'Manual Sale',
                                        'Operation' => 'Save',
                                        'Created_By' => $user->Name,
                                        'Created_Date' => $currentDateTime,
                                        'Old_Value' => 'MOP_' . $saveManualTrx['MOP'] . '_' . $saveManualTrx['Depo_No'] . '_ShiftId_' . $params['Shift_Id']['Shift_Id'],
                                        'New_Value' => 'TrxId_' . $saveManualTrx['Transaction_Id']
                                    ];
                                    $isreturn = true;
                                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                    DB::commit();
                                    return response($this->GenerateResponse(200, [], 'Manual ' . $params['MOP'] . ' Transaction Saved Successfully...'), 200);
                                } else {
                                    return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed"), 442);
                                }
                            } else {
                                //this function is use when karan server trx is found in our transactions table then only send post request to thier server.........

                                //if order generate from our side then no need to send post request to thier API
                                if (!isset($params['OrderDetails']['isorderlocal'])) {
                                    $OrderQTY = $params['OrderDetails']['qty'];
                                    //make new post request payload (For Karan Live URL)
                                    $difference = $OrderQTY - $params['Volume'];
                                    $SendData[] = [
                                        "orderNumber" => $params['Order_No'],
                                        "orderQty" => $OrderQTY,
                                        "actualGiven" => $params['Volume'],
                                        "diff_qty" => number_format($difference, 2, '.', ''),
                                        "product" => $params['OrderDetails']['product'],
                                        "unit_price" => $params['OrderDetails']['unit_price'],
                                        "transactionTime" => DateTimeHelper::ZambiaDateTime(), //set Temp Zambia current date(after clearify set date according to them)
                                        "attendant" =>  $params['Attendant_Name'],
                                        "shift" => "01",
                                        "plant_code" => $params['Site_Id'],
                                        "vehicle_no" => $params['OrderDetails']['vehicle_no'],
                                        "driver" => $params['OrderDetails']['driver_name'],
                                        "odo" => $params['Odometer'],
                                        "rfId" => '',
                                    ];

                                    $PostOrder = APIHelper::CallPostOrderAPI($SendData);
                                    //if response is not proper then rollback it 
                                    if (!is_array($PostOrder)) {
                                        // if (!array_key_exists('message', $PostOrder)) {
                                        Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' ' . $PostOrder);
                                        DB::rollback();
                                        return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                        // }
                                    }
                                    // Check if the 'message' field exists and matches the 'Not Valid'
                                    if (!isset($PostOrder['message']) || $PostOrder['message'] == 'Not Valid') {
                                        Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                        DB::rollback();
                                        return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                    }
                                    // Check if the 'message' field exists and matches the success message
                                    if (!isset($PostOrder['message']) || $PostOrder['message'] !== 'Order Completed Successfully') {
                                        Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' API error: ' . print_r($PostOrder, true));
                                        DB::rollback();
                                        return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                    }
                                    // Check if 'order_details' exists and is an array with at least one element
                                    // Rollback if 'order_details' is missing or empty
                                    if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0) {
                                        Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details: ' . print_r($PostOrder, true));
                                        DB::rollback();
                                        return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                    }
                                    // Check if 'order_details' inside customer_no is not present exists and is an array
                                    // Rollback if 'customer_no' is missing or empty
                                    if (!isset($PostOrder['order_details']) || !is_array($PostOrder['order_details']) || count($PostOrder['order_details']) === 0 || !isset($PostOrder['order_details'][0]['customer_no'])) {
                                        Log::alert('ManualRollBackOrder_' . $params['Order_No'] . ' Missing or empty order_details or customer_no: ' . print_r($PostOrder, true));
                                        DB::rollback();
                                        return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed Try Again.."), 442);
                                    }

                                    //Save Audit Trails
                                    $auditarray = [
                                        'Sid' =>  $site['id'],
                                        'Site_Id' => $params['Site_Id'],
                                        'Module' =>  'Send Trx',
                                        'Operation' => 'Save',
                                        'Created_By' => $user->Name,
                                        'Created_Date' => $currentDateTime,
                                        'Old_Value' => 'MOP_' . $checktrans[0]['MOP'],
                                        'New_Value' => 'OrderNo_' . $checktrans[0]['Depo_No']
                                    ];
                                    $isreturn = true;
                                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                    DB::commit();

                                    if (isset($PostOrder['message']) || $PostOrder['message'] == 'Order Completed Successfully') {
                                        //Success message return of CREDIT Order
                                        return response($this->GenerateResponse(200, [], 'Manual ' . $params['MOP'] . ' Transaction Saved Successfully...'), 200);
                                    }
                                }
                                // return response($this->GenerateResponse(442, [], "Same Transaction Allready Exists"), 442);
                            }
                        }
                    }
                    //  CASH Part is not working From (22102024) So this function is also not in use
                } else if ($params['MOP'] === 'CARD') {
                    //We need to save trx date between shift soo Get shift open time and Add 10 minutes
                    $trx_date = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                    $saveManualTrx = [
                        'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Transaction_Date' =>  date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift
                        'Product_Name' => $params['Product'],
                        'Unit_Price' => $params['Price'],
                        'Volume' => $params['Volume'],
                        'Amount' => $params['Amount'],
                        'MOP' => $params['MOP'],
                        'DSM_No' => $params['Attendant'],
                        'Depo_No' => $params['Machine_Type'],     //(Credit=>Order No )(Card=>machine type(FNB,TING))
                        'Route_Id2' => $params['Attendant_Name'],    //DSM Name(attendent name)
                        'ReceivedDate' => date('Y-m-d H:i:s'),
                        'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '', //Store Shift id in trx table
                    ];
                } elseif ($params['MOP'] === 'MOBILEPAY') {
                    //We need to save trx date between shift soo Get shift open time and Add 10 minutes
                    $trx_date = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                    $saveManualTrx = [
                        'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Transaction_Date' =>  date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift
                        'Product_Name' => $params['Product'],
                        'Unit_Price' => $params['Price'],
                        'Volume' => $params['Volume'],
                        'Amount' => $params['Amount'],
                        'MOP' => $params['MOP'],
                        'DSM_No' => $params['Attendant'],
                        'Depo_No' => $params['MobilePay_Machine_Type'],     //(Credit=>Order No )(Card=>moblie pay machine type(MTN,MOMO))
                        'Route_Id2' => $params['Attendant_Name'],    //DSM Name(attendent name)
                        'ReceivedDate' => date('Y-m-d H:i:s'),
                        'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '', //Store Shift id in trx table
                    ];
                } elseif ($params['MOP'] === 'KAZANG') {
                    //We need to save trx date between shift soo Get shift open time and Add 10 minutes
                    $trx_date = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                    $saveManualTrx = [
                        'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Transaction_Date' =>  date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift
                        'Product_Name' => $params['Product'],
                        'Unit_Price' => $params['Price'],
                        'Volume' => $params['Volume'],
                        'Amount' => $params['Amount'],
                        'MOP' => $params['MOP'],
                        'DSM_No' => $params['Attendant'],
                        'Depo_No' => $params['Kazan_Machine_Type'],     //(Credit=>Order No )(Card=>mobliePay=>KAZANG  machine type(MTN,MOMO))
                        'Route_Id2' => $params['Attendant_Name'],    //DSM Name(attendent name)
                        'ReceivedDate' => date('Y-m-d H:i:s'),
                        'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '', //Store Shift id in trx table
                    ];
                } else if ($params['MOP'] === 'CASH123') {
                    //  CASH Part is not working From (22102024) So this function is also not in use
                    $saveManualTrx = [
                        'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Transaction_Date' => DateTimeHelper::ZambiaDateTime(),
                        'Product_Name' => $params['Product'],
                        'Unit_Price' => $params['Price'],
                        'Volume' => $params['Volume'],
                        'Amount' => $params['Amount'],
                        'MOP' => $params['MOP'],
                        'DSM_No' => $params['Attendant'],
                        'ReceivedDate' => date('Y-m-d H:i:s'),
                        'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '',
                    ];
                }
                if ($saveManualTrx !== null && $saveManualTrx !== []) {

                    // //for Log Print and verify....(24012025)
                    // // ******************************************************************************************************
                    // $message = "\n=======================*ManualSale*==============================================================================\n";
                    // $message .= "save " . $params['MOP'] . " trx\n";
                    // $message .= "===================================================================================================================\n";
                    // $message .= " " . json_encode($saveManualTrx) . "\n";
                    // $message .= "===================================================================================================================\n";
                    // Log::alert($message);
                    // //**************************************************************************************************** */

                    // when $saveManualTrx is filled Array then execute save function
                    $save = $this->transactionsRepo->Save($saveManualTrx, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(442, [], "Save Transaction Id :-" . $saveManualTrx['Transaction_Id'] . "Failed"), 442);
                    }
                    //If Trx saved and if Shift Closed Then save it in tallydata direct
                    if ($ISShiftClose === 1) {
                        //From Now (10022025) it is not in use (because of tally data fetch from direct trx table)

                        //after shift close save tally data for manual site (call different controller and function)
                        //Call  function of Other Controller
                        // $TallyController = app(TallyDataMaintainController::class);
                        // $data = ['Site' => $params, 'Trx' => $save];
                        // $params['TrxId'] = $save['Transaction_Id'];
                        // $response = $TallyController->SaveShiftClosedTrxToTally($params);
                    }
                    // ************************************************************************************************************************************
                    // Add Count of CARD sale and Status (if User update value of CARD,MobilePay  trx)(10022025)
                    $count = $this->transactionsRepo->FetchCountOfMOPShiftTrx($params, $isfound);
                    $count = (count($count) != 0) ? json_decode(json_encode($count), true) : '';
                    $isupdate = true;
                    $shiftrowid = is_array($params['Shift_Id']) ? $params['Shift_Id']['id'] : 0;
                    $KeyCount = $params['MOP'] . 'Sale_Count';
                    $KeyStatus = $params['MOP'] . 'Sale_Status';
                    $ShiftJson = [
                        $KeyCount => $count[0]['count'],
                        $KeyStatus => 1
                    ];
                    $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($shiftrowid, $ShiftJson, $isupdate);
                    if (!$isupdate) {
                        DB::rollback();
                        return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $shiftrowid . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                    }
                    // ************************************************************************************************************************************
                    $modtrxdate = date("YmdHis", strtotime($saveManualTrx['Transaction_Date'])); //it is only use for audit trail
                    $auditarray = [
                        'Sid' =>  $site['id'],
                        'Site_Id' => $params['Site_Id'],
                        'Module' =>  'Manual Sale',
                        'Operation' => 'Save',
                        'Created_By' => $user->Name,
                        'Created_Date' => $currentDateTime,
                        'Old_Value' => 'MOP_' . $saveManualTrx['MOP'] . '_ShiftId_' . $params['Shift_Id']['Shift_Id'],
                        'New_Value' => 'TrxId_' . $saveManualTrx['Transaction_Id'] . '_TrxDate_' . $modtrxdate
                        // 'Old_Value' => $saveManualTrx['MOP'],
                        // 'New_Value' => 'TrxId_' . $saveManualTrx['Transaction_Id']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], 'Manual ' . $params['MOP'] . ' Transaction Saved Successfully...'), 200);
                } else {
                    return response($this->GenerateResponse(442, [], "Save Manual Transaction Failed"), 442);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Discount Sale fetch data

    //Fetch discount_productlist,attendant list 
    public function GetRequiredListForDiscountSale(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $ProductData = [];
            $AttendantList = [];

            $findProduct = ['Site_Id' => $params['Rocode'], 'Cust_Id' => $params['Customerid']];
            $ProductData = $this->customerRepo->GetCustPriceForDiscountSale($findProduct, $isfound);
            if ($ProductData === [] && !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if ($ProductData === []) {
                return response($this->GenerateResponse(442, [], "Customer Has No Discount Product For Selected Plant"), 442);
            }
            $data = ['Site_Id' => $params['Rocode']];
            $AttendantList = $this->UsermasterRepo->FindByArgument($data, $isfound);
            if ($AttendantList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }

            return response()->json($this->GenerateResponse(200, ['ProductData' => $ProductData, 'AttendantList' => $AttendantList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get Customer list for discount sale trx
    public function getcustomerlist()
    {
        try {
            $isfound = true;
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $customer = $this->customerRepo->GetCustomerList($divisionlist, $isfound);
            if ($customer === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['customerlist' => $customer], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get Vehicle list for discount sale trx
    public function getvehiclelistbycustomer($CustId)
    {
        try {
            $isfound = true;
            $vehicles = [];
            $vehicles  = $this->vehicleDetailsRepo->getVehicleByCustId($CustId, $isfound);

            return response()->json($this->GenerateResponse(200, ['VehicleList' => $vehicles], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Save Discount Manual TRX
    public function SaveDiscountManualTrx(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $wantreturn = true;
            $saveManualTrx = [];
            $params = $request->except('_method', '_token');

            $currentDateTime = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //We need to save trx date between shift soo Get shift open time and Add 10 minutes
                $trx_date = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
                $saveManualTrx = [
                    'Transaction_Id' => TransactionNoHelper::GenerateTrxNumber(),
                    'Sid' => $site['id'],
                    'Site_Id' => $site['Site_Id'],
                    // 'Transaction_Date' =>  date("Y-m-d H:i:s", strtotime("+10 minutes", strtotime($trx_date))), //set trx date after 10 minutes of start shift
                    'Transaction_Date' =>  DateTimeHelper::ZambiaDateTime(), //set trx date current datetime of zambia
                    'Product_Name' => $params['Product'],
                    'Unit_Price' => $params['Price'],
                    'Volume' => $params['Volume'],
                    'Amount' => $params['Amount'],
                    'MOP' => 'DISCOUNT', //Set Fix Now Until new request from client
                    'DSM_No' => $params['Attendant'],
                    'Route_Id2' => $params['Attendant_Name'],    //DSM Name(attendent name)
                    'ReceivedDate' => date('Y-m-d H:i:s'),
                    'Shift_Id' => is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '', //Store Shift id in trx table
                    'MOP_Para1' => $params['DiscountSlipNo']
                ];
                if ($saveManualTrx !== null && $saveManualTrx !== []) {
                    // when $saveManualTrx is filled Array then execute save function
                    $save = $this->transactionsRepo->Save($saveManualTrx, $issaved, $wantreturn);
                    if (!$issaved) {
                        return response($this->GenerateResponse(442, [], "Save Transaction Id " . $saveManualTrx['Transaction_Id'] . "Failed"), 442);
                    }
                    $auditarray = [
                        'Sid' =>  $site['id'],
                        'Site_Id' => $params['Site_Id'],
                        'Module' =>  'Discount Sale',
                        'Operation' => 'Save',
                        'Created_By' => $user->Name,
                        'Created_Date' => $currentDateTime,
                        'Old_Value' => $saveManualTrx['MOP'],
                        'New_Value' => 'TrxId_' . $saveManualTrx['Transaction_Id']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], 'Discount Sale Transaction Saved Successfully...'), 200);
                } else {
                    return response($this->GenerateResponse(442, [], "Save Discount Sale Transaction Failed"), 442);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Get trx list for manual sale between selected shift
    public function GetTrxlistForManualSale(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $TrxData = [];
            //Find Trx between open or close shift which is selected
            $TrxData = $this->transactionsRepo->FindManualShiftTrxData($params, $isfound);
            if ($TrxData === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['Trxlist' => $TrxData], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //it is used in FinalShift CheckPoint Page for verify
    public function FetchShiftJsonManual(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $ShiftJson = [];
            //Find Shift trx details, pump details,tank details to verify from Shift_Json column
            $ShiftJson = $this->shiftEndManualRepo->GetShiftJsonByShift($params, $isfound);
            if ($ShiftJson === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if (isset($ShiftJson[0]['Shift_Json'])) {
                $tempJson = json_decode($ShiftJson[0]['Shift_Json'], true);

                $ShiftJson[0]['Shift_Json'] = $tempJson[0];
                // this  is for check offloading if found then is it in rifht shift or not
                // ************************************************************************************************************
                //Find Tank Data For check IsOffloading detact or not it will check while before shiftEnd Finalcheck point
                $findTankDiff = $this->shiftEndManualRepo->FindTankJsonDataVol($params, $isfound);

                $findApprovelist = $this->deliveryDataManualRepo->GetApprovedOffloadingBy($params, $isfound);

                //Find If Delivery(offloading) saved or not and if saved and invoice qty is not fill proper so show them alert
                $findDelivery = $this->deliveryDataManualRepo->FindDeliveryofShiftForVerify($params, $isfound);
                $ShiftJson[0]['Shift_Json']['isOffloadingComplete'] = true;
                if (count($findTankDiff) > 0) {
                    $findTankDiff = json_decode(json_encode($findTankDiff), true);
                    foreach ($findTankDiff as $tankdiff) {
                        $productNo = (int)$tankdiff['product_no'];
                        if ((float)$tankdiff['total_difference'] < 0) {
                            $totaltanksum = $tankdiff['total_difference'] * (-1) + $tankdiff['trx_tot_vol'];
                            if ($totaltanksum > 2000) { //check first if difference is more than 2000 then check offloading found or not
                                // Find matching delivery
                                $matchingDelivery = collect($findDelivery)->first(function ($delivery) use ($productNo) {
                                    return $delivery['Product_No'] == $productNo;
                                });

                                if ($matchingDelivery) {
                                    $deliveryResult = $matchingDelivery['total_invoice_qty'] - $totaltanksum;
                                    // if ($deliveryResult > 2000 || $deliveryResult < -2000) {  //Disable 2000 condition from (27082025)(Gaurav)
                                    if (isset($findApprovelist['Status']) && $findApprovelist['Status'] != 4) {
                                        $ShiftJson[0]['Shift_Json']['isOffloadingComplete'] = false;
                                        break;
                                    }
                                    // }
                                } else {
                                    $ShiftJson[0]['Shift_Json']['isOffloadingComplete'] = false;
                                    break;
                                }
                            }
                        }
                    }
                }
                // ************************************************************************************************************
            }
            return response()->json($this->GenerateResponse(200, ['ShiftJsonData' => $ShiftJson], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch site country for final shiftclose
    public function FetchSiteCountry($siteid)
    {
        try {
            $isfound = true;
            $SiteDetails = [];
            //Find Site Country(Division)
            $findData = ['Site_Id' => $siteid];
            $SiteDetails = $this->siteListRepo->FindFirstByArgument($findData, $isfound);
            if ($SiteDetails === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['SiteDetails' => $SiteDetails], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //***************************************************************************************************************** */
    public function FinalCheckShiftEndClose(Request $request)
    {
        try {
            $isfound = true;
            $wantreturn = true;
            $isupdate = true;
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');

            $ShiftJson = $this->shiftEndManualRepo->GetShiftJsonByShift($params, $isfound);
            if ($ShiftJson === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if (count($ShiftJson) > 0) {
                $rowid = isset($ShiftJson) ? $ShiftJson[0]['id'] : 0;
                // ************************************************************************************************************************************
                $updateJson = [
                    'ShiftCloseChk' => 0 //set default zero when ever we need it will update
                ];
                $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($rowid, $updateJson, $isupdate);
                if (!$isupdate) {
                    DB::rollback();
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $rowid . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                }
                // ************************************************************************************************************************************
                $updateData = [
                    'Sid' => $ShiftJson[0]['Sid'],
                    'ShiftStatus' => 1,  //Final Shift Close as we consider from (11022025)
                    'Modified_By' => Auth::guard('admin')->user()->Name,
                    'Modified_Date' => date('Y-m-d H:i:s'),
                ];
                $update = $this->shiftEndManualRepo->Update($rowid, $updateData, $isupdate, $wantreturn);
                if (!$isupdate) {
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $rowid  . " ShiftEnd Manual update failed"), 501);
                }
                $auditarray = [
                    'Sid' =>  $ShiftJson[0]['Sid'],
                    'Site_Id' => $ShiftJson[0]['Site_Id'],
                    'Module' =>  'Final ShiftClose',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'ShiftId_' . $ShiftJson[0]['Shift_Id'],
                    'New_Value' => ''
                ];
                $isreturn = true;
                $issaved = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], 'Shift End Successfully.'), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //***************************************************************************************************************** */

    //Fetch division for mopchange(country)
    public function GetDivisionlistForMOPchange()
    {
        try {
            $isfound = true;
            $division = [];
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $FindDivision = $this->divisionListRepo->FindDistinctDivision($sitelist);
            $division = $this->divisionListRepo->FindDivisionListById($FindDivision);
            if ($division === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $division, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Find DU No By SiteId For Stock Transfer 
    public function FindDUNoBySite($siteid)
    {
        $isfound = true;
        try {
            $Pump_No = [];
            //get data for Stock Transfer          
            $Pump_No = $this->pumplistRepo->FetchDUNoBySiteId($siteid, $isfound);
            return response()->json($this->GenerateResponse(200, ['Pump_No' => $Pump_No], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    public function savestocktransfer(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $currentDateTime = DateTimeHelper::ZambiaDateTime();

            if (!isset($params['para'])) {
                return response($this->GenerateResponse(400, [], 'Missing parameter: para'), 400);
            }
            $params['para']['status'] = 0;
            $jsonData = json_encode($params['para']);
            $trxDate = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($params['para']['Shift_Id']['Open_Time'])));

            $data = [
                'Sid' => $params['para']['Sid_To'] ?? null,
                'RO_Code' => $params['para']['Site_Id_To'] ?? null,
                'Invoice_No' => $params['para']['Receipt'] ?? null,
                'Invoice_Date' => $currentDateTime,
                'Para1' => $params['para']['selectedProduct']['Product'] ?? null,
                'Para2' => $params['para']['ReadingDiff'] ?? null,
                'Para3' => $params['para']['Transporter'] ?? null,
                'Para4' => $params['para']['Driver'] ?? null,
                'Para5' => $params['para']['TruckNumber'] ?? null,
                'Supply_Point'  => "Stock Transfer " . ($params['para']['Site_Id_From'] ?? '') . " To " . ($params['para']['Site_Id_To'] ?? ''),
                'extra' => $jsonData
            ];

            $storeResponse = $this->invoicedataRepo->SaveInvoice($data);

            if ($storeResponse) {
                $issaved = true;
                $wantreturn = false;
                $isfound = true;

                //Find cash for this attendant by site use for Stock Transfer
                $findcash = [
                    'Sid' => $params['para']['Sid_From'] ?? null,
                    'Site_Id' => $params['para']['Site_Id_From'] ?? null,
                    'Product_Name' => $params['para']['selectedProduct']['Product'] ?? null,
                    'Pump_No' => $params['para']['selectedPumpNo']['Pump_No'] ?? null,
                    'Route_Id2' => $params['para']['selectedAttendant']['First_Name'] ?? null,
                    'DSM_No' => $params['para']['selectedAttendant']['id'] ?? null,
                    'Shift_Id' => $params['para']['Shift_Id']['Shift_Id'] ?? null,
                    'MOP' => "CASH",
                ];
                $AttendantCash = $this->transactionsRepo->Fetchcash($findcash, $isfound);

                $saveStockInTrx = [
                    'Sid' => $params['para']['Sid_From'] ?? null,
                    'Site_Id' => $params['para']['Site_Id_From'] ?? null,
                    'Transaction_Id'  => TransactionNoHelper::GenerateTrxNumber(),
                    'Transaction_Date' => $trxDate,
                    'Product_Name' => $params['para']['selectedProduct']['Product'] ?? null,
                    'Pump_No' => $params['para']['selectedPumpNo']['Pump_No'] ?? null,
                    'Start_Totalizer' => $params['para']['StartReading'] ?? null,
                    'End_Totalizer' => $params['para']['EndReading'] ?? null,
                    'Volume' => $params['para']['ReadingDiff'] ?? null,
                    'Driver_Id' => $params['para']['Driver'] ?? null,
                    'Vehicle_No' => $params['para']['TruckNumber'] ?? null,
                    'Route_Id2' => $params['para']['selectedAttendant']['First_Name'] ?? null,
                    'DSM_No' => $params['para']['selectedAttendant']['id'] ?? null,
                    'Shift_Id' => $params['para']['Shift_Id']['Shift_Id'] ?? null,
                    'MOP' => "STOCK",
                ];
                // When $storeResponse is from invoice data table, save it in transaction table
                $save = $this->transactionsRepo->Save($saveStockInTrx, $issaved, $wantreturn);

                if ($AttendantCash != null) {
                    $id = $AttendantCash[0]['id'];
                    $unitPrice = $AttendantCash[0]['Unit_Price'] ?? 0;
                    $totalVolume = $AttendantCash[0]['total_volume'] ?? 0;
                    $readingDiff = $params['para']['ReadingDiff'] ?? 0;

                    $volume = $totalVolume - $readingDiff;
                    $amount = $unitPrice * $volume;

                    $UpdateStockInTrx = [
                        'Sid' => $params['para']['Sid_From'],
                        'Unit_Price' => $unitPrice,
                        'Volume' => $volume,
                        'Amount' => $amount,
                    ];

                    $update = $this->transactionsRepo->Update($id, $UpdateStockInTrx, $issaved, $wantreturn);
                }

                if (!$issaved) {
                    return response($this->GenerateResponse(442, [], "Save Failed"), 442);
                }

                $auditarray = [
                    'Sid' =>  $params['para']['Sid_From'] ?? null,
                    'Site_Id' => $params['para']['Site_Id_From'] ?? null,
                    'Module' => "Stock Transfer " . ($params['para']['Site_Id_From'] ?? '') . " To " . ($params['para']['Site_Id_To'] ?? ''),
                    'Operation' => 'Stock Transfer',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' =>  "Stock Transfer Quantity " . $params['para']['ReadingDiff'] ?? null,
                    'New_Value' => "Stock Transfer Receipt " .  $params['para']['Receipt'] ?? null,
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], 'Stock Transfer Data Saved Successfully!'), 200);
            } else {
                return response($this->GenerateResponse(500, [], 'Failed to save Stock Transfer Data.'), 500);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch site from invoice_data table extra json field for stock in operation
    public function FetchSiteStockIn()
    {
        try {
            $isfound = true;
            $StockInSite = [];
            $StockInSite = $this->invoicedataRepo->FindStockInSite();
            if ($StockInSite === null) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['StockInSite' => $StockInSite], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetReceiptNoBySiteId(Request $request)
    {
        try {
            $issuccess = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $sid = $site['id'];
                $data = [
                    'Sid' => $sid,
                    'Pro_Name' => $params['Pro_Name']
                ];
                $dnoteno = $this->invoicedataRepo->GetStockInInvoiceBySite($data, $issuccess);
            }

            return response($this->GenerateResponse(200, ['dnotelist' => $dnoteno], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Find Attendant By SiteId For Stock Transfer 
    public function AttendantListBySite($siteid)
    {
        $isfound = true;
        try {
            $AttendantList = [];
            //get All Attendant list according to Site_Id for Stock Transfer          
            $AttendantList = $this->UsermasterRepo->FetchAttendantBySiteId($siteid, $isfound);
            return response()->json($this->GenerateResponse(200, ['AttendantList' => $AttendantList], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }
}
