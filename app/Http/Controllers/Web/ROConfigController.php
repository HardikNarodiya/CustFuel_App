<?php

namespace App\Http\Controllers\Web;

use App\Helper\CommonHelper;
use App\Helper\DateTimeHelper;
use App\Helper\EmailHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Site\Create;
use App\Http\Requests\Web\Site\Update;
use App\Http\Requests\Web\Tank\Createtankrequest;
use App\Http\Requests\Web\Tank\Updatetankrequest;
use App\Jobs\SendCustPriceChangMailJob;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\ConnectionStatus\ConnectionStatus;
use App\ORM_Model\ConnectionStatus\Methods\ConnectionInterface;
use App\ORM_Model\DispenserList\Methods\DispenserListInterface;
use App\ORM_Model\DistrictList\Methods\DistrictListInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\DuType\Methods\DuTypeInterface;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ProductList\Methods\ProductListRepo;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\PumpType\Methods\PumpTypeInterface;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\StampingEvent\StampingEventInterface;
use App\ORM_Model\StateList\Methods\StateListInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\TankChart\Methods\TankChartInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ROConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $stateListRepo;
    private $districtListRepo;
    private $tankListRepo;
    private $tankChartRepo;
    private $productListRepo;
    private $dispenserListRepo;
    private $duTypeRepo;
    private $pumpTypeRepo;
    private $pumpListRepo;
    private $nozzleListRepo;
    private $divisionListRepo;
    private $syncRecordRepo;
    private $connectionRepo;
    private $siteAccessRepo;
    private $inventoryRepo;
    private $stampingEventRepo;
    private $priceChangeRepo;
    private $shiftendRepo;
    private $auditTrailsRepo;
    private $shiftEndManualRepo;
    private $customerRepo;
    private $ordermasterRepo;
    private $userMasterRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        StateListInterface $stateListInterface,
        DistrictListInterface $districtListInterface,
        TankListInterface $tankListInterface,
        TankChartInterface $tankChartInterface,
        ProductListInterface $productListInterface,
        DispenserListInterface $dispenserListInterface,
        DuTypeInterface $duTypeInterface,
        PumpTypeInterface $pumpTypeInterface,
        PumpListInterface $pumpListInterface,
        NozzleListInterface $nozzleListInterface,
        DivisionListInterface $divisionListInterface,
        SyncRecordInterface $syncRecordInterface,
        ConnectionInterface $connectionInterface,
        SiteAccessInterface $siteAccessInterface,
        StampingEventInterface $stampingEventInterface,
        InventoryInterface $inventoryInterface,
        PriceChangeInterface $priceChangeInterface,
        ShiftEndInterface $shiftEndInterface,
        AuditTrailsInterface $auditTrailsInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        OrderMasterInterface $orderMasterInterface,
        UserMasterInterface $userMasterInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->stateListRepo = $stateListInterface;
        $this->districtListRepo = $districtListInterface;
        $this->tankListRepo = $tankListInterface;
        $this->tankChartRepo = $tankChartInterface;
        $this->productListRepo = $productListInterface;
        $this->dispenserListRepo = $dispenserListInterface;
        $this->duTypeRepo = $duTypeInterface;
        $this->pumpTypeRepo = $pumpTypeInterface;
        $this->pumpListRepo = $pumpListInterface;
        $this->nozzleListRepo = $nozzleListInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->syncRecordRepo = $syncRecordInterface;
        $this->connectionRepo = $connectionInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->stampingEventRepo = $stampingEventInterface;
        $this->inventoryRepo = $inventoryInterface;
        $this->priceChangeRepo = $priceChangeInterface;
        $this->shiftendRepo = $shiftEndInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->userMasterRepo = $userMasterInterface;
    }

    // Site -
    public function getallsites()
    {
        try {
            // $status = ConnectionStatus::where('Sid', 1)->get()->toArray();
            // $devicestatus = json_decode($status[0]['Device_Status'], true);
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sites = $this->siteListRepo->Select($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $sites, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get sitelist with site name for all drop-down box
    public function getsitesforddl()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sites = $this->siteListRepo->Select($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $sitesforddl = [];
            if (count($sites) > 0) {
                foreach ($sites as $val) {
                    $sitesforddl[] = [
                        'Sid' => $val['id'],
                        'Site_Id' => $val['Site_Id'],
                        'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                        'Petty_Cash' => $val['Petty_Cash'],  //generally it is only use in attendant_balancing
                    ];
                }
            }
            return response()->json($this->GenerateResponse(200, $sitesforddl, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get sitelist with site name for all drop-down box Automation Site
    public function getAutomationsitesforddl()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sites = $this->siteListRepo->GetAutomationSitelist($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $sitesforddl = [];
            if (count($sites) > 0) {
                foreach ($sites as $val) {
                    $sitesforddl[] = [
                        'Sid' => $val['id'],
                        'Site_Id' => $val['Site_Id'],
                        'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                        'isManual' => $val['isManual']
                    ];
                }
            }
            return response()->json($this->GenerateResponse(200, $sitesforddl, '', true), 200);
        } catch (Exception $e) {
            Log::alert('getsitesforddl_' . $site_access);
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get MANUAL sitelist with site name for all drop-down box
    public function getmanualsitesforddl()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sites = $this->siteListRepo->GetMaunalSitelist($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $manualsitesforddl = [];
            if (count($sites) > 0) {
                foreach ($sites as $val) {
                    $manualsitesforddl[] = [
                        'Sid' => $val['id'],
                        'Site_Id' => $val['Site_Id'],
                        'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                        'isManual' => $val['isManual']
                    ];
                }
            }
            return response()->json($this->GenerateResponse(200, $manualsitesforddl, '', true), 200);
        } catch (Exception $e) {
            Log::alert('getmanualsitesforddl_' . $site_access);
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // public function getstates()
    // {
    //     try {
    //         $isfound = true;
    //         $state = $this->stateListRepo->Select($isfound);
    //         if ($state === null || !$isfound) {
    //             throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
    //         }
    //         // for ($i = 0; $i < count($state); $i++) {
    //         //     $state[$i]['State_Name'] = $state[$i]['id'] . '-' . $state[$i]['State_Name'];
    //         // }
    //         return response()->json($this->GenerateResponse(200, $state, '', true), 200);
    //     } catch (Exception $e) {
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    public function getdivisions()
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
            //This logic is for when other country user try to create site then they would be not found other country (but this is not work perfectly we need to set )
            // $FindDivision = $this->divisionListRepo->FindDistinctDivision($sitelist);
            // $division = $this->divisionListRepo->FindDivisionListById($FindDivision);
            $division = $this->divisionListRepo->Select($isfound);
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

    public function getalldistrict()
    {
        try {
            $isfound = true;
            $district = $this->districtListRepo->Select($isfound);
            if ($district === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $district, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getdistrict($divisionid)
    {
        try {
            $isfound = true;
            $finddata = [
                'Division_Id' => $divisionid
            ];
            $district = $this->districtListRepo->FindByArgument($finddata, $isfound);
            if (count($district) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, [], 'Invalid Division Id or District Not Found'), 442);
            }
            return response($this->GenerateResponse(200, $district, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function createsite(Create $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            // Country, Zone and State are fixed for KSRTC HOS Project-
            $params['Country_Id'] = 1;
            $params['Country'] = 'India';
            $params['Zone_Id'] = 5;
            $params['Zone'] = 'SOUTH CENTRAL';
            $params['State_Id'] = 1;
            $params['Zone'] = 'KARNATAKA';
            $params['Depo_No'] = $params['Site_Id'];         // Depo no and site_id are same

            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if ($site != null && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Rocode is already exist, Please try another Rocode'), 442);
            }

            // $state = $this->stateListRepo->Search($params['State_Id'], $isfound);       // to get state name
            // if (!$isfound) {
            //     return response($this->GenerateResponse(442, [], 'State not found'), 442);
            // }
            // $params['State'] = $state['State_Name'];

            $division = $this->divisionListRepo->Search($params['Division_Id'], $isfound);       // to get division name
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'Division not found'), 442);
            }
            $params['Division'] = $division['Division_Name'];

            $district = $this->districtListRepo->Search($params['District_Id'], $isfound);   // to get district name
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'District not found'), 442);
            }
            $params['District'] = isset($district['District_Name']) ? $district['District_Name'] : null;;
            $params['SAP_Code'] = $params['Depo_No'];       // Depo No Saved in SAP_Code field also temporarily (Use this field when required)
            $params['Create_By'] = Auth::guard('admin')->user()->Login_Id;
            $params['Create_Date'] = date('Y-m-d H:i:s');
            $site = $this->siteListRepo->Save($params, $issaved, true);
            if ($site === null && !$issaved || !$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception saving site");
            } else {

                //Save Data to Site access for Hos User admin

                $divisionid = $division['id'];
                if ($divisionid == 1) {
                    $userid = 2;
                    $sid = $site['id'];
                    $save = $this->siteAccessRepo->SaveSiteAccess($userid, $sid);
                    if (!$save) {
                        return response($this->GenerateResponse(442, [], "Unable to save Please check exception"), 442);
                    }
                }
                //This is for User Karan Has every site access to 
                // -------------------------------------------------------------------------------
                $userid = 4; //karan user
                $sid = $site['id'];
                $save = $this->siteAccessRepo->SaveSiteAccess($userid, $sid);
                if (!$save) {
                    return response($this->GenerateResponse(442, [], "Unable to save Please check exception"), 442);
                }
                //This is for User Admin Has every site access to 
                // -------------------------------------------------------------------------------
                $userid = 3; //admin user
                $sid = $site['id'];
                $save = $this->siteAccessRepo->SaveSiteAccess($userid, $sid);
                if (!$save) {
                    return response($this->GenerateResponse(442, [], "Unable to save Please check exception"), 442);
                }
                // ----------------------------------------------------------------------------------------------
                // this is for if admin or karan user add new ro at the time we push new ro id in their session sothey can see new ro in list immediately
                if (Auth::guard('admin')->user()->id !== 1) {
                    $site_access = Session::get('site_access'); // "1,2,3,4,5,6"
                    // Convert the string to an array
                    $site_access_array = explode(',', $site_access);
                    // Add the new ID only if it's not already present
                    if (!in_array($sid, $site_access_array)) {
                        $site_access_array[] = $sid;
                    }
                    // Convert the array back to a comma-separated string
                    $updated_site_access = implode(',', $site_access_array);
                    // Store the updated string back into the session
                    Session::put('site_access', $updated_site_access);
                }

                // --------------------------------------------------------------------------------------
                // Sync Depo Record Check-

                $site_access = Session::get('site_access');
                $sitelist = $site_access;
                if ($site_access == "All") {
                } else {
                    $sitelist = explode(',', $site_access);
                }
                $sitelist = $this->siteListRepo->Select($sitelist, $isfound);
                if ($sitelist === null || !$isfound) {
                    throw new Exception("SyncRouteRecord: Model Exception : " . __METHOD__ . " get/fetch site exception");
                }

                foreach ($sitelist as $val) {
                    $finddata = [
                        // 'Sid' => $site['id'],
                        'Record_Id' => $params['Depo_No'],
                        'Sync' => 0,
                        'Dest_SiteId' => $val['Site_Id'],
                        'Record_Type' => 4
                    ];
                    $syncRoute = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $message = 'SyncDepoRecord: Record_Id ' . $params['Depo_No'] . ' find failed';
                        return response($this->GenerateResponse(442, [], $message), 442);
                    } elseif (count($syncRoute) > 0 && $isfound) {
                        // Nothing to do if found (already present)
                    } else {
                        // Insert New Record in SyncRecord table with sync 0
                        if ($val['Site_Id'] != $site['Site_Id']) {
                            // Insert only if source and destination sites are different
                            $syncdatainsrt = [
                                'Sid' => $site['id'],
                                'Source_SiteId' => $site['Site_Id'],
                                'Record_Id' => $params['Depo_No'],
                                'Record_Type' => 4,                 //  0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                'Dest_SiteId' => $val['Site_Id'],
                                'Sync' => 0,
                                'ReceivedDate' => date('Y-m-d H:i:s')
                            ];
                            $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                            if ($save === null && !$issaved || !$issaved) {
                                $message = "Model Exception : " . __METHOD__ . " exception saving sync depo record";
                                return response($this->GenerateResponse(501, [], $message), 501);
                            }
                        }
                        // Nothing to do if source and destination sites are same
                    }
                }

                // Save data to Connnection Status -
                $datatosave = [
                    'Sid' => $site['id'],
                    'Site_Id' => $site['Site_Id']
                ];
                $connection = $this->connectionRepo->Save($datatosave, $issaved, $wantreturn);
                if ($connection === null && !$issaved || !$issaved) {
                    $message = "Model Exception : " . __METHOD__ . " exception saving connection status record";
                    return response($this->GenerateResponse(501, [], $message), 501);
                }
                // save default prodcut HSD and MS (Diesel, Petrol)
                $productsave = [
                    [
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Product_No' => 1,
                        'Product_SAP_Code' => '1683000',
                        'Product_Name' => 'Diesel',
                        'Product_Unit' => 'Ltr',
                        'Product_Type' => 'Fuel',
                        'Product_Color' => '#FF0000',
                        'Reorder_Level' => 100,
                        'Price' => 1.01
                    ],
                    [
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Product_No' => 2,
                        'Product_SAP_Code' => '1683000',
                        'Product_Name' => 'Petrol',
                        'Product_Unit' => 'Ltr',
                        'Product_Type' => 'Fuel',
                        'Product_Color' => '#FF0000',
                        'Reorder_Level' => 100,
                        'Price' => 1.01
                    ]
                ];
                $saveproduct = $this->productListRepo->Save($productsave, $issaved, $wantreturn);
                if ($saveproduct === null && !$issaved || !$issaved) {
                    $message = "Model Exception : " . __METHOD__ . " exception saving product detail";
                    return response($this->GenerateResponse(501, [], $message), 501);
                }
                // Give permission to admin user when new site created -
                $userid = 2;    // admin user id
                $saveaccess = $this->siteAccessRepo->SaveSiteAccess($userid, $site['id']);
                //add in audit trails table
                $auditarray = [
                    'Sid' =>  $site['id'],
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'New Site',
                    'Operation' => 'Save',
                    'Created_By' => $params['Create_By'],
                    'Created_Date' => $params['Create_Date'],
                    // 'Old_Value' => '',
                    // 'New_Value' => ''
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                if (count($auditrails) == 0 && !$issaved) {
                    return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                }
                DB::commit();
                //
                return response()->json("Site detail saved successfully", 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimarysite($id)
    {
        $isfound = true;
        try {
            $site = $this->siteListRepo->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $site, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    public function getsitebydistrict($districtid)
    {
        $isfound = true;
        try {
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $site = $this->siteListRepo->getSiteByDistrict($sitelist, $districtid, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for district id : " . $districtid);
            } else {
                $sitesforddl = [];
                if (count($site) > 0) {
                    foreach ($site as $val) {
                        $sitesforddl[] = [
                            'id' => $val['id'],
                            'Site_Id' => $val['Site_Id'],
                            'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name']
                        ];
                    }
                }
                return response($this->GenerateResponse(200, $sitesforddl, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }
    public function updatesite(Update $request)
    {
        $issaved = true;
        $isreturn = false;
        $isfound = true;
        try {
            DB::beginTransaction();
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id');

            $division = $this->divisionListRepo->Search($params['Division_Id'], $isfound);       // to get division name
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'Division not found'), 442);
            }
            $params['Division'] = $division['Division_Name'];

            $district = $this->districtListRepo->Search($params['District_Id'], $isfound);   // to get district name
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'District not found'), 442);
            }
            $params['District'] = isset($district['District_Name']) ? $district['District_Name'] : null;
            $update = $this->siteListRepo->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " site update failed");
            } else {
                //add in audit trails table
                $auditarray = [
                    'Sid' =>  $id,
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Update Site',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    // 'Old_Value' => '',
                    // 'New_Value' => ''
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                if (count($auditrails) == 0 && !$issaved) {
                    return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                }
                DB::commit();
                return response()->json("Site detail updated successfully", 200);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    // Product -
    public function getproduct($sid)
    {
        try {
            $isfound = true;
            $findby = [
                'Sid' => $sid
            ];
            $product = $this->productListRepo->FindByArgument($findby, $isfound);
            if ($product === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $product, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Tank -
    public function gettank($sid)
    {
        try {
            $isfound = true;
            $findby = [
                'Sid' => $sid
            ];
            $tank = $this->tankListRepo->FindTanksForIndex($findby, $isfound);
            if ($tank === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            for ($i = 0; $i < count($tank); $i++) {
                if ($tank[$i]['Product_No'] == 1) {
                    $tank[$i]['Product_Name'] = "Diesel";
                }
                if ($tank[$i]['Product_No'] == 2) {
                    $tank[$i]['Product_Name'] = "Petrol";
                }
                if ($tank[$i]['Product_No'] == 3) {
                    $tank[$i]['Product_Name'] = "Blend";
                }
                if ($tank[$i]['Product_No'] == 4) {
                    $tank[$i]['Product_Name'] = "kerosine";
                }

                $probetype = $tank[$i]['Probe_Type'];
                if ($probetype == 16) {
                    $tank[$i]['Probe_Name'] = "Omntec";
                } elseif ($probetype == 17) {
                    $tank[$i]['Probe_Name'] = "OPW";
                } elseif ($probetype == 18) {
                    $tank[$i]['Probe_Name'] = "Veader root";
                } elseif ($probetype == 29) {
                    $tank[$i]['Probe_Name'] = "Start Italiana";
                } elseif ($probetype == 30) {
                    $tank[$i]['Probe_Name'] = "SBEM";
                }
            }
            return response()->json($this->GenerateResponse(200, $tank, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimarytank($id)
    {
        try {
            $isfound = true;
            $tank = $this->tankListRepo->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $tank, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function createtank(Createtankrequest $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            $findby = [
                'Sid' => $params['Sid'],
                'Tank_No' => $params['Tank_No']
            ];
            $tank = $this->tankListRepo->FindFirstByArgument($findby, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            } elseif (count($tank) > 0 && $isfound) {
                return response($this->GenerateResponse(500, [], "Tank no " . $params['Tank_No'] . " already exist"), 500);
            } else {
                $save = $this->tankListRepo->Save($params, $issaved, $wantreturn);
                if ($save === null && !$issaved || !$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception saving tank");
                } else {
                    //add in audit trails table
                    $auditarray = [
                        'Sid' =>  $params['Sid'],
                        'Site_Id' => $params['Site_Id'],
                        'Module' =>  'New Tank',
                        'Operation' => 'Save',
                        'Created_By' => Auth::guard('admin')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'TankNo ' . $params['Tank_No'],
                        // 'New_Value' => ''
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    if (count($auditrails) == 0 && !$issaved) {
                        return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                    }
                    DB::commit();
                    // return response()->json("Tank detail saved successfully", 200);
                    return response($this->GenerateResponse(200, [], "Tank detail saved successfully"), 200);
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function updatetank(Updatetankrequest $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            DB::beginTransaction();
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id');
            $update = $this->tankListRepo->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " tank update failed");
            } else {
                // return response()->json("Tank detail updated successfully", 200);
                //add in audit trails table
                $auditarray = [
                    'Sid' =>  $params['Sid'],
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Update Tank',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'TankNo ' . $params['Tank_No'],
                    // 'New_Value' => '
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                if (count($auditrails) == 0 && !$issaved) {
                    return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                }
                DB::commit();
                return response($this->GenerateResponse(200, [], "Tank detail updated successfully"), 200);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, []), 500);
            }
        }
    }

    public function deletetank($id)
    {
        $isfound = true;
        try {
            DB::beginTransaction();
            $removecount = 0;
            $delete = $this->tankListRepo->Remove($id, $isfound, $removecount);
            if (!$delete && !$isfound && $removecount === 0) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } elseif ($removecount == 0) {
                throw new Exception("General Exception : " . __METHOD__ . " exception for id : " . $id);
            }
            // ===============================================================================================================
            //add in audit trails table
            $auditarray = [
                // 'Sid' =>  $params['Sid'],
                // 'Site_Id' => $params['Site_Id'],
                'Module' =>  'Delete Tank',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'TankId ' . $id,
                // 'New_Value' => ''
            ];
            $isreturn = true;
            $issaved = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
            }
            // ===============================================================================================================
            DB::commit();
            return response($this->GenerateResponse(200, [], "Tank deleted successfully"), 200);
        } catch (Exception $ex) {
            DB::rollBack();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, []), 500);
            }
        }
    }

    // Dispender config -

    public function getdispenser($sid)  // du, pump, nozzle details
    {
        try {
            $isfound = true;
            // $findby = [
            //     'Dispenser_List.Sid' => $sid
            // ];
            $dispenser = $this->dispenserListRepo->getdudetail($sid, $isfound);
            if ($dispenser === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $dispenser, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getdutype()
    {
        try {
            $isfound = true;
            $dutype = $this->duTypeRepo->Select($isfound);
            if ($dutype === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $dutype, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getpumptype()
    {
        try {
            $isfound = true;
            $pumptype = $this->pumpTypeRepo->Select($isfound);
            if ($pumptype === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $pumptype, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getpumpmakelikedu($dutype)
    {
        try {
            $isfound = true;
            $pumptype = $this->pumpTypeRepo->GetPumpmakeBydutype($dutype, $isfound);
            if ($pumptype === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $pumptype, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function createupdatedispenser(Request $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            $findby = [
                'Sid' => $params['Sid'],
                'DU_No' => $params['DU_No']
            ];
            $du = $this->dispenserListRepo->FindFirstByArgument($findby, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            } elseif (count($du) > 0 && $isfound) {
                //update du
                $datatoupdate = [
                    'Sid' => $params['Sid'],
                    'Site_Id' => $params['Site_Id'],
                    'DU_No' => $params['DU_No'],
                    'DU_Make' => $params['DU_Make'],
                    'DU_Serial_No' => $params['DU_Serial_No'],
                    'Module_Address' => $params['Module_Address']
                ];
                $update = $this->dispenserListRepo->Update($du['id'], $datatoupdate, $issaved, $wantreturn);
                if (!$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception updating dispenser");
                } else {
                    // ===============================================================================================================
                    //add in audit trails table
                    $auditarray = [
                        'Sid' =>  $params['Sid'],
                        'Site_Id' => $params['Site_Id'],
                        'Module' =>  'Update DU',
                        'Operation' => 'Update',
                        'Created_By' => Auth::guard('admin')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'DU_No ' . $params['DU_No'],
                        // 'New_Value' => ''
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    if (count($auditrails) == 0 && !$issaved) {
                        return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                    }
                    // ===============================================================================================================
                    $findby = [
                        'Sid' => $params['Sid'],
                        'DU_No' => $params['DU_No'],
                        'Pump_No' => $params['Pump_No']
                    ];
                    $pump = $this->pumpListRepo->FindFirstByArgument($findby, $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(500, []), 500);
                    } elseif (count($pump) > 0 && $isfound) {
                        //update pump
                        $datatoupdate = [
                            'Sid' => $params['Sid'],
                            'Site_Id' => $params['Site_Id'],
                            'Pump_No' => $params['Pump_No'],
                            'Pump_Type' => $params['Pump_Type'],
                            'Type' => $params['Type'],
                            'Loop_Id' => $params['Loop_Id'],
                            'Phy_Add' => $params['Phy_Add'],
                            'Phy_Opt_Add' => $params['Phy_Opt_Add'],
                            'Volume_Devider' => $params['Volume_Devider'],
                            'Amount_Devider' => $params['Amount_Devider'],
                            'Price_Devider' => $params['Price_Devider'],
                            'Meter_Devider' => $params['Meter_Devider'],
                            'Max_TrxVolume' => 99999,
                            'Min_TrxVolume' => 0.1,
                            'Max_TrxAmount' => 9999999,
                            'DU_Id' => $du['id'],
                            'DU_No' => $params['DU_No'],
                            'DU_Make' => $params['DU_Make']
                        ];
                        $update = $this->pumpListRepo->Update($pump['id'], $datatoupdate, $issaved, $wantreturn);
                        if (!$issaved) {
                            throw new Exception("Model Exception : " . __METHOD__ . " exception updating pump");
                        } else {
                            // ===============================================================================================================
                            //add in audit trails table
                            $auditarray = [
                                'Sid' =>  $params['Sid'],
                                'Site_Id' => $params['Site_Id'],
                                'Module' =>  'Update Pump',
                                'Operation' => 'Update',
                                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => 'Pump_No ' . $params['Pump_No'],
                                // 'New_Value' => ''
                            ];
                            $isreturn = true;
                            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                            if (count($auditrails) == 0 && !$issaved) {
                                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                            }
                            // ===============================================================================================================
                            for ($i = 1; $i < 7; $i++) {
                                $nzlcheck = $params['NozzCheck' . $i];
                                $phyId = $params['PhyId' . $i];
                                $productno = $params['Product' . $i];
                                $tankno = $params['Tank' . $i];
                                if ($nzlcheck == 1) {
                                    $findby = [
                                        'Sid' => $params['Sid'],
                                        'DU_No' => $params['DU_No'],
                                        'Pump_No' => $params['Pump_No'],
                                        'Nozzle_No' => $i
                                    ];
                                    $nozzle = $this->nozzleListRepo->FindFirstByArgument($findby, $isfound);
                                    if (!$isfound) {
                                        return response($this->GenerateResponse(500, []), 500);
                                    } elseif (count($nozzle) > 0 && $isfound) {
                                        //update nozzle
                                        $datatoupdate = [
                                            'Sid' => $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Pump_Id' => $pump['id'],
                                            'DU_No' => $params['DU_No'],
                                            'Pump_No' => $params['Pump_No'],
                                            'Nozzle_No' => $i,
                                            'Physical_Id' => $phyId,
                                            'Product_No' => $productno,
                                            'Tank_No' => $tankno,
                                            'Date' => date('Y-m-d H:i:s')
                                        ];
                                        $update = $this->nozzleListRepo->Update($nozzle['id'], $datatoupdate, $issaved, $wantreturn);
                                        if (!$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . " exception updating nozzle");
                                        }
                                        // ===============================================================================================================
                                        //add in audit trails table
                                        $auditarray = [
                                            'Sid' =>  $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Module' =>  'Update Nozzle',
                                            'Operation' => 'Update',
                                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                            'Created_Date' => date('Y-m-d H:i:s'),
                                            'Old_Value' => 'Nozzle_No ' . $i,
                                            // 'New_Value' => ''
                                        ];
                                        $isreturn = true;
                                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                        if (count($auditrails) == 0 && !$issaved) {
                                            return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                                        }
                                        // ===============================================================================================================
                                    } else {
                                        //save nozzle
                                        $datatosave = [
                                            'Sid' => $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Pump_Id' => $pump['id'],
                                            'DU_No' => $params['DU_No'],
                                            'Pump_No' => $params['Pump_No'],
                                            'Nozzle_No' => $i,
                                            'Physical_Id' => $phyId,
                                            'Product_No' => $productno,
                                            'Tank_No' => $tankno,
                                            'Date' => date('Y-m-d H:i:s')
                                        ];
                                        $save = $this->nozzleListRepo->Save($datatosave, $issaved, $wantreturn);
                                        if ($save === null && !$issaved || !$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving nozzle");
                                        }
                                        // ===============================================================================================================
                                        //add in audit trails table
                                        $auditarray = [
                                            'Sid' =>  $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Module' =>  'Save Nozzle',
                                            'Operation' => 'Save',
                                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                            'Created_Date' => date('Y-m-d H:i:s'),
                                            'Old_Value' => 'Nozzle_No ' . $i,
                                            // 'New_Value' => ''
                                        ];
                                        $isreturn = true;
                                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                        if (count($auditrails) == 0 && !$issaved) {
                                            return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                                        }
                                        // ===============================================================================================================
                                    }
                                }
                            }
                            DB::commit();
                            return response($this->GenerateResponse(200, [], "Dispenser detail updated successfully"), 200);
                        }
                    } else {
                        //save pump
                        $datatosave = [
                            'Sid' => $params['Sid'],
                            'Site_Id' => $params['Site_Id'],
                            'Pump_No' => $params['Pump_No'],
                            'Pump_Type' => $params['Pump_Type'],
                            'Type' => $params['Type'],
                            'Loop_Id' => $params['Loop_Id'],
                            'Phy_Add' => $params['Phy_Add'],
                            'Phy_Opt_Add' => $params['Phy_Opt_Add'],
                            'Volume_Devider' => $params['Volume_Devider'],
                            'Amount_Devider' => $params['Amount_Devider'],
                            'Price_Devider' => $params['Price_Devider'],
                            'Meter_Devider' => $params['Meter_Devider'],
                            'Max_TrxVolume' => 99999,
                            'Min_TrxVolume' => 0.1,
                            'Max_TrxAmount' => 9999999,
                            'DU_Id' => $du['id'],
                            'DU_No' => $params['DU_No'],
                            'DU_Make' => $params['DU_Make']
                        ];
                        $pump = $this->pumpListRepo->Save($datatosave, $issaved, $wantreturn = true);
                        if ($pump === null && !$issaved || !$issaved) {
                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving pump");
                        } else {
                            // ===============================================================================================================
                            //add in audit trails table
                            $auditarray = [
                                'Sid' =>  $params['Sid'],
                                'Site_Id' => $params['Site_Id'],
                                'Module' =>  'Save Pump',
                                'Operation' => 'Save',
                                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => 'Pump_No ' . $params['Pump_No'],
                                // 'New_Value' => ''
                            ];
                            $isreturn = true;
                            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                            if (count($auditrails) == 0 && !$issaved) {
                                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                            }
                            // ===============================================================================================================
                            for ($i = 1; $i < 7; $i++) {
                                $nzlcheck = $params['NozzCheck' . $i];
                                $phyId = $params['PhyId' . $i];
                                $productno = $params['Product' . $i];
                                $tankno = $params['Tank' . $i];
                                if ($nzlcheck == 1) {
                                    $findby = [
                                        'Sid' => $params['Sid'],
                                        'DU_No' => $params['DU_No'],
                                        'Pump_No' => $params['Pump_No'],
                                        'Nozzle_No' => $i
                                    ];
                                    $nozzle = $this->nozzleListRepo->FindFirstByArgument($findby, $isfound);
                                    if (!$isfound) {
                                        return response($this->GenerateResponse(500, []), 500);
                                    } elseif (count($nozzle) > 0 && $isfound) {
                                        return response($this->GenerateResponse(500, [], "Nozzle no " . $i . " already exist"), 500);
                                    } else {
                                        //save nozzle
                                        $datatosave = [
                                            'Sid' => $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Pump_Id' => $pump['id'],
                                            'DU_No' => $params['DU_No'],
                                            'Pump_No' => $params['Pump_No'],
                                            'Nozzle_No' => $i,
                                            'Physical_Id' => $phyId,
                                            'Product_No' => $productno,
                                            'Tank_No' => $tankno,
                                            'Date' => date('Y-m-d H:i:s')
                                        ];
                                        $save = $this->nozzleListRepo->Save($datatosave, $issaved, $wantreturn);
                                        if ($save === null && !$issaved || !$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving nozzle");
                                        }
                                        // ===============================================================================================================
                                        //add in audit trails table
                                        $auditarray = [
                                            'Sid' =>  $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Module' =>  'Save Nozzle',
                                            'Operation' => 'Save',
                                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                            'Created_Date' => date('Y-m-d H:i:s'),
                                            'Old_Value' => 'Nozzle_No ' . $i,
                                            // 'New_Value' => ''
                                        ];
                                        $isreturn = true;
                                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                        if (count($auditrails) == 0 && !$issaved) {
                                            return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                                        }
                                        // ===============================================================================================================
                                    }
                                }
                            }
                            DB::commit();
                            return response($this->GenerateResponse(200, [], "Dispenser detail saved successfully"), 200);
                        }
                    }
                }
                //return response($this->GenerateResponse(500, [], "DU No " . $params['DU_No'] . " already exist"), 500);
            } else {
                //save du
                $datatosave = [
                    'Sid' => $params['Sid'],
                    'Site_Id' => $params['Site_Id'],
                    'DU_No' => $params['DU_No'],
                    'DU_Make' => $params['DU_Make'],
                    'DU_Serial_No' => $params['DU_Serial_No'],
                    'Module_Address' => $params['Module_Address']
                ];
                $du = $this->dispenserListRepo->Save($datatosave, $issaved, $wantreturn = true);
                if ($du === null && !$issaved || !$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception saving dispenser");
                } else {
                    // ===============================================================================================================
                    //add in audit trails table
                    $auditarray = [
                        'Sid' =>  $params['Sid'],
                        'Site_Id' => $params['Site_Id'],
                        'Module' =>  'Save DU',
                        'Operation' => 'Save',
                        'Created_By' => Auth::guard('admin')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'DU_No ' . $params['DU_No'],
                        // 'New_Value' => ''
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    if (count($auditrails) == 0 && !$issaved) {
                        return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                    }
                    // ===============================================================================================================
                    $findby = [
                        'Sid' => $params['Sid'],
                        'DU_No' => $params['DU_No'],
                        'Pump_No' => $params['Pump_No']
                    ];
                    $pump = $this->pumpListRepo->FindFirstByArgument($findby, $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(500, []), 500);
                    } elseif (count($pump) > 0 && $isfound) {
                        return response($this->GenerateResponse(500, [], "Pump no " . $params['Pump_No'] . " already exist"), 500);
                    } else {
                        //save pump
                        $datatosave = [
                            'Sid' => $params['Sid'],
                            'Site_Id' => $params['Site_Id'],
                            'Pump_No' => $params['Pump_No'],
                            'Pump_Type' => $params['Pump_Type'],
                            'Type' => $params['Type'],
                            'Loop_Id' => $params['Loop_Id'],
                            'Phy_Add' => $params['Phy_Add'],
                            'Phy_Opt_Add' => $params['Phy_Opt_Add'],
                            'Volume_Devider' => $params['Volume_Devider'],
                            'Amount_Devider' => $params['Amount_Devider'],
                            'Price_Devider' => $params['Price_Devider'],
                            'Meter_Devider' => $params['Meter_Devider'],
                            'Max_TrxVolume' => 99999,
                            'Min_TrxVolume' => 0.1,
                            'Max_TrxAmount' => 9999999,
                            'DU_Id' => $du['id'],
                            'DU_No' => $params['DU_No'],
                            'DU_Make' => $params['DU_Make']
                        ];
                        $pump = $this->pumpListRepo->Save($datatosave, $issaved, $wantreturn = true);
                        if ($pump === null && !$issaved || !$issaved) {
                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving pump");
                        } else {
                            // ===============================================================================================================
                            //add in audit trails table
                            $auditarray = [
                                'Sid' =>  $params['Sid'],
                                'Site_Id' => $params['Site_Id'],
                                'Module' =>  'Save PUMP',
                                'Operation' => 'Save',
                                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => 'Pump_No ' . $params['Pump_No'],
                                // 'New_Value' => ''
                            ];
                            $isreturn = true;
                            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                            if (count($auditrails) == 0 && !$issaved) {
                                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                            }
                            // ===============================================================================================================
                            for ($i = 1; $i < 7; $i++) {
                                $nzlcheck = $params['NozzCheck' . $i];
                                $phyId = $params['PhyId' . $i];
                                $productno = $params['Product' . $i];
                                $tankno = $params['Tank' . $i];
                                if ($nzlcheck == 1) {
                                    $findby = [
                                        'Sid' => $params['Sid'],
                                        'DU_No' => $params['DU_No'],
                                        'Pump_No' => $params['Pump_No'],
                                        'Nozzle_No' => $i
                                    ];
                                    $nozzle = $this->nozzleListRepo->FindFirstByArgument($findby, $isfound);
                                    if (!$isfound) {
                                        return response($this->GenerateResponse(500, []), 500);
                                    } elseif (count($nozzle) > 0 && $isfound) {
                                        return response($this->GenerateResponse(500, [], "Nozzle no " . $i . " already exist"), 500);
                                    } else {
                                        //save nozzle
                                        $datatosave = [
                                            'Sid' => $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Pump_Id' => $pump['id'],
                                            'DU_No' => $params['DU_No'],
                                            'Pump_No' => $params['Pump_No'],
                                            'Nozzle_No' => $i,
                                            'Physical_Id' => $phyId,
                                            'Product_No' => $productno,
                                            'Tank_No' => $tankno,
                                            'Date' => date('Y-m-d H:i:s')
                                        ];
                                        $save = $this->nozzleListRepo->Save($datatosave, $issaved, $wantreturn);
                                        if ($save === null && !$issaved || !$issaved) {
                                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving nozzle");
                                        }
                                        // ===============================================================================================================
                                        //add in audit trails table
                                        $auditarray = [
                                            'Sid' =>  $params['Sid'],
                                            'Site_Id' => $params['Site_Id'],
                                            'Module' =>  'Save Nozzle',
                                            'Operation' => 'Save',
                                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                            'Created_Date' => date('Y-m-d H:i:s'),
                                            'Old_Value' => 'Nozzle_No ' . $i,
                                            // 'New_Value' => ''
                                        ];
                                        $isreturn = true;
                                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                                        if (count($auditrails) == 0 && !$issaved) {
                                            return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
                                        }
                                        // ===============================================================================================================
                                    }
                                }
                            }
                            DB::commit();
                            return response($this->GenerateResponse(200, [], "Dispenser detail saved successfully"), 200);
                        }
                    }
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimarydispenser(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $findby = [
                'Sid' => $params['Sid'],
                'DU_No' => $params['DU_No'],
                'Pump_No' => $params['Pump_No']
            ];
            $du = $this->dispenserListRepo->FindDuDetailbyArgument($findby, $isfound);
            $finalarray = [];
            $nzlpointArray = [];
            for ($i = 0; $i < count($du); $i++) {
                $finalarray = [
                    'id' => $du[$i]['id'],
                    'Sid' => $du[$i]['Sid'],
                    'Site_Id' => $du[$i]['Site_Id'],
                    'DU_No' => $du[$i]['DU_No'],
                    'DU_Make' => $du[$i]['DU_Make'],
                    'Dispenser_Type' => $du[$i]['Dispenser_Type'],
                    'Module_Address' => $du[$i]['Module_Address'],
                    'DU_Serial_No' => $du[$i]['DU_Serial_No'],
                    'Pump_No' => $du[$i]['Pump_No'],
                    'Pump_Type' => $du[$i]['Pump_Type'],
                    'Type' => $du[$i]['Type'],
                    'Phy_Add' => $du[$i]['Phy_Add'],
                    'Loop_Id' => $du[$i]['Loop_Id'],
                    'Phy_Opt_Add' => $du[$i]['Phy_Opt_Add'],
                    'Volume_Devider' => $du[$i]['Volume_Devider'],
                    'Amount_Devider' => $du[$i]['Amount_Devider'],
                    'Price_Devider' => $du[$i]['Price_Devider'],
                    'Meter_Devider' => $du[$i]['Meter_Devider'],
                    'Max_TrxVolume' => $du[$i]['Max_TrxVolume'],
                    'Min_TrxVolume' => $du[$i]['Min_TrxVolume'],
                    'Max_TrxAmount' => $du[$i]['Max_TrxAmount']
                ];
                $nzlpointArray[] = [
                    'Nozzle_No' => $du[$i]['Nozzle_No'],
                    'Physical_Id' =>  $du[$i]['Physical_Id'],
                    'Product_No' =>  $du[$i]['Product_No'],
                    'Tank_No' =>  $du[$i]['Tank_No']
                ];
            }
            for ($i = 0; $i < count($nzlpointArray); $i++) {
                for ($j = 1; $j < 7; $j++) {
                    if ($nzlpointArray[$i]['Nozzle_No'] == $j) {
                        $finalarray['NozzCheck' . $j] = 1;
                        $finalarray['PhyId' . $j] = $nzlpointArray[$i]['Physical_Id'];
                        $finalarray['Product' . $j] = $nzlpointArray[$i]['Product_No'];
                        $finalarray['Tank' . $j] = $nzlpointArray[$i]['Tank_No'];
                    } else {
                        if (!array_key_exists('NozzCheck' . $j, $finalarray)) {
                            $finalarray['NozzCheck' . $j] = 0;
                        }
                        if (!array_key_exists('PhyId' . $j, $finalarray)) {
                            $finalarray['PhyId' . $j] = $j;
                        }
                        if (!array_key_exists('Product' . $j, $finalarray)) {
                            $finalarray['Product' . $j] = 0;
                        }
                        if (!array_key_exists('Tank' . $j, $finalarray)) {
                            $finalarray['Tank' . $j] = 0;
                        }
                    }
                }
            }

            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : ");
            } else {
                return response($this->GenerateResponse(200, $finalarray, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function deletedispenser(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $params = $request->except('_method', '_token');
            $removecount = 0;
            $pump_no = $params['Pump_No'];

            $data = [
                'Sid' => $params['Sid'],
                'Pump_No' => $params['Pump_No']
            ];
            //delete nozzle -
            $delete = $this->nozzleListRepo->DeleteNozzleByPump($data, $removecount);
            if (!$delete && $removecount == 0) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $pump_no);
            } elseif ($removecount == 0) {
                throw new Exception("General Exception : " . __METHOD__ . " exception for id : " . $pump_no);
            }
            // ===============================================================================================================
            //add in audit trails table
            $auditarray = [
                'Sid' =>  $params['Sid'],
                // 'Site_Id' => $params['Site_Id'],
                'Module' =>  'Delete Nozzle',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'Pump_No ' . $params['Pump_No'],
                // 'New_Value' => ''
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
            }
            // ===============================================================================================================

            //delete pump -
            $delete = $this->pumpListRepo->DeletePumpByPumpNo($data, $removecount);
            if (!$delete && $removecount == 0) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $pump_no);
            } elseif ($removecount == 0) {
                throw new Exception("General Exception : " . __METHOD__ . " exception for id : " . $pump_no);
            }
            // ===============================================================================================================
            //add in audit trails table
            $auditarray = [
                'Sid' =>  $params['Sid'],
                // 'Site_Id' => $params['Site_Id'],
                'Module' =>  'Delete Pump',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'Pump_No ' . $params['Pump_No'],
                // 'New_Value' => ''
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
            }
            // ===============================================================================================================
            //delete du -
            $data = [
                'Sid' => $params['Sid'],
                'DU_No' => $params['DU_No']
            ];
            $delete = $this->dispenserListRepo->DeleteDispenserByDUNo($data, $removecount);
            if (!$delete && $removecount == 0) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $params['DU_No']);
            } elseif ($removecount == 0) {
                throw new Exception("General Exception : " . __METHOD__ . " exception for id : " . $params['DU_No']);
            }
            // ===============================================================================================================
            //add in audit trails table
            $auditarray = [
                'Sid' =>  $params['Sid'],
                // 'Site_Id' => $params['Site_Id'],
                'Module' =>  'Delete DU',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'DU_No ' . $params['DU_No'],
                // 'New_Value' => ''
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
            }
            // ===============================================================================================================
            DB::commit();
            return response($this->GenerateResponse(200, [], "Dispenser data deleted successfully"), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getpumpbysite($siteid)
    {
        try {
            $isfound = true;
            $site = $this->siteListRepo->FindByROCode($siteid, $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $data = [
                    'Sid' => $site['id']
                ];
                $pump = $this->pumpListRepo->FindByArgument($data, $isfound);
                if (!$isfound) {
                    return response($this->GenerateResponse(442, [], 'Pump Not found'), 442);
                }
                return response($this->GenerateResponse(200, $pump, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function updateinterlock(Request $request)
    {
        try {
            $issaved = true;
            $wantreturn = false;
            $code = 200;
            $message = '';
            //update interlock details in pump list
            $params = $request->except('_method', '_token');
            for ($i = 0; $i < count($params); $i++) {
                $pump = $params[$i];
                $update = $this->pumpListRepo->UpdateInterlock($pump['id'], $pump, $issaved, $wantreturn);
                if (!$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception updating interlock data");
                } else {
                    $message = 'Interlock Details Saved Successfully';
                }
            }
            return response()->json($this->GenerateResponse($code, [], $message));
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getsitestatus()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $sitestatus = $this->siteListRepo->GetSiteStatusData($sitelist, $isfound);
            if ($sitestatus === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }

            $result = [];
            foreach ($sitestatus as $site) {
                $connection = $site['connection'];
                $status = 'Offline';
                $statusclass = 'bg-gradient-danger text-white';
                if ($connection['Status'] == 1) {
                    $status = 'Online';
                    $statusclass = 'bg-gradient-success text-white';
                }

                $jsondevicestatus = $connection['Device_Status'];
                $bosversion = '';
                $fccversion = '';
                if ($jsondevicestatus != null) {
                    $devicestatus = json_decode($jsondevicestatus, TRUE);
                    $bosversion = isset($devicestatus['BOS_Version']) ? $devicestatus['BOS_Version'] : '';
                    $fccversion = isset($devicestatus['FCC_Version']) ? $devicestatus['FCC_Version'] : '';
                }

                $result[] = [
                    'id' => $site['id'],
                    'Site_Id' => $site['Site_Id'],
                    'Site_Name' => $site['Site_Name'],
                    'Site_Status' => $status,
                    'Status_Class' => $statusclass,
                    'Last_Connection' => $connection['lastConnection'],
                    'Division' => $site['Division'],
                    'Subdivision' => $site['District'],
                    'BOS_Version' => $bosversion,
                    'FCC_Version' => $fccversion
                ];
            }
            return response()->json($this->GenerateResponse(200, $result, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getstatusdata($sid)
    {
        try {
            // get status from connection status by sid -
            $isfound = true;
            $data = [
                'Sid' => $sid
            ];
            $status = $this->connectionRepo->FindFirstByArgument($data, $isfound);
            if (!$isfound) {
                return response()->json($this->GenerateResponse(500, [], 'Invalid Sid or Site not found'), 500);
            }
            $site = $this->siteListRepo->SearchOrFail($status['Sid'], $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $status['Site_Id']);
            }
            $sitestatus = $status['Status'];
            $lastconnection = $status['lastConnection'];
            $sitename = $site['Site_Name'];
            $siteid =  $status['Site_Id'] . " " . '(' . $sitename . ')';

            $jsondevicestatus = $status['Device_Status'];
            $devicestatus = json_decode($jsondevicestatus, TRUE);
            if ($devicestatus != null) {
                $statusarray = array();
                // IO Card -
                $iocardstatus = 'Offline';
                $description = "Not Connected";
                $statusclass = 'text-danger';
                if ($devicestatus['IO_Status'] == 1) {
                    $iocardstatus = 'Online';
                    $description = $devicestatus['IO_Version'];
                    $statusclass = 'text-success';
                }
                $statusarray[] = [
                    'Device_Type' => 'Interface Card',
                    'Status' => $iocardstatus,
                    'Description' => $description,
                    'Status_Class' => $statusclass
                ];

                // Pump -
                $dustatus = $devicestatus['DU'];
                for ($i = 0; $i < count($dustatus); $i++) {
                    $pumpstatus = $dustatus[$i]['Pump'];
                    for ($j = 0; $j < count($pumpstatus); $j++) {
                        $devicetype = 'Pump ' . $pumpstatus[$j]['Pump_No'];
                        $pump_status = 'Offline';
                        $description = "Pump Not Connected";
                        $statusclass = 'text-danger';
                        if ($pumpstatus[$j]['Status'] == 1) {
                            $pump_status = 'Online';
                            $description = '';
                            $statusclass = 'text-success';
                        }
                        $temparray = [
                            'Device_Type' => $devicetype,
                            'Status' => $pump_status,
                            'Description' => $description,
                            'Status_Class' => $statusclass
                        ];
                        $statusarray[] = $temparray;
                    }
                }

                // Tank -
                $tankstatus = $devicestatus['Tank'];
                for ($i = 0; $i < count($tankstatus); $i++) {
                    $devicetype = 'Tank ' . $tankstatus[$i]['Tank_No'];
                    $status = 'Offline';
                    $description = "Tank Not Connected";
                    $statusclass = 'text-danger';
                    if ($tankstatus[$i]['Status'] == 1) {
                        $status = 'Online';
                        $description = '';
                        $statusclass = 'text-success';
                    }
                    $temparray = [
                        'Device_Type' => $devicetype,
                        'Status' => $status,
                        'Description' => $description,
                        'Status_Class' => $statusclass
                    ];
                    $statusarray[] = $temparray;
                }

                // Wireless Slave -
                $wirelessstatus = $devicestatus['Wireless'];
                for ($i = 0; $i < count($wirelessstatus); $i++) {
                    $devicetype = 'Wireless ' . $wirelessstatus[$i]['Wireless_No'];
                    $status = 'Offline';
                    $description = "Wireless Module " . $wirelessstatus[$i]['Module_Add'] . " Not Connected";
                    $statusclass = 'text-danger';
                    if ($wirelessstatus[$i]['Status'] == 1) {
                        $status = 'Online';
                        $description = $wirelessstatus[$i]['Module_Ver'];
                        $statusclass = 'text-success';
                    }
                    $temparray = [
                        'Device_Type' => $devicetype,
                        'Status' => $status,
                        'Description' => $description,
                        'Status_Class' => $statusclass
                    ];
                    $statusarray[] = $temparray;
                }


                $TankData = $this->inventoryRepo->GetStockTotalForDashboard($data, $isfound);
                $plus = 1;
                for ($k = 0; $k < count($TankData); $k++) {

                    $capacity = $TankData[$k]['Capacity'];
                    $percent = (100 - ($TankData[$k]['Volume'] / $capacity) * 100);
                    $percent = (100 - $percent);
                    $devicetype = 'TANK' . $plus;
                    $status = 'Last Date ' . $TankData[$k]['Inventory_Date'];
                    $TankData[$k]['Percent'] = 'height:' . $percent . '%;';
                    $TankData[$k]['Percent1'] = $percent;
                    // $TankData[$k]['Product'] =  $TankData[$k]['Product_Name'];
                    $TankData[$k]['Product'] = ($TankData[$k]['Product_Name'] === 'MS') ? 'Petrol' : (($TankData[$k]['Product_Name'] === 'HSD') ? 'Diesel' : $TankData[$k]['Product_Name']);
                    $plus++;
                }
            } else {
                $statusarray = [];
                $TankData = [];
            }
            // Log::debug($TankData);
            return response($this->GenerateResponse(200, ['devicestatus' => $statusarray, 'siteid' => $siteid, 'tankstatus' => $TankData], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Stamping -
    public function getdustamping($sid)
    {       /// du details for stamping
        try {
            $isfound = true;
            $dispenser = $this->dispenserListRepo->getdustamping($sid, $isfound);
            if ($dispenser === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $dispenser, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    public function updatestamping(Request $request)
    {
        try {
            $issaved = true;
            $wantreturn = false;
            $code = 200;
            $message = '';
            $isfound = true;
            //update stamping details in du list
            $params = $request->except('_method', '_token');
            $count = count($params);
            if ($count > 0) {
                for ($i = 0; $i < $count; $i++) {
                    $stamping = $params[$i];
                    $update = $this->dispenserListRepo->Update($stamping['id1'], $stamping, $issaved, $wantreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . " exception updating stamping data");
                    } else {
                        unset($stamping['id']);
                        $stamping['Updated_Date'] = date('Y-m-d H:i:s');
                        $stamping['Updated_By'] = Auth::guard('admin')->user()->Login_Id;
                        //save
                        $save = $this->stampingEventRepo->Save($stamping, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            throw new Exception("Model Exception : " . __METHOD__ . " exception saving stamping event");
                        }
                        // }
                        $message = 'Stamping Details Saved Successfully';
                    }
                }
                return response()->json($this->GenerateResponse($code, [], $message));
            } else {
                return response($this->GenerateResponse(442, [], 'No data found'), 442);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //use for (get division list as country list)(price_change,tallydata,month recon.)
    public function GetDivisionlist()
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

    //use for price change(get sites by divisionid(as country id))
    public function GetSitebyDivisionid($divisionid)
    {
        try {
            $isfound = true;
            $sites = [];
            $sites = $this->siteListRepo->FindSiteByDivisionId([$divisionid], $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $sites, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //use for price change get price details
    public function getProductbysiteforprice(Request $request)
    {
        try {
            $isfound = true;
            $pricelist = [];
            $ProductList = [];
            $params = $request->except('_method', '_token');
            //when if user select All Sites 
            if (count($params['Site_Id']) == 1 && $params['Site_Id'][0] != -1) {
                $rocode = $params['Site_Id'][0];
                $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                } elseif (count($site) == 0 && !$this->issuccess) {
                    return response($this->GenerateResponse(500), 500);
                } else {
                    $data = [
                        'Sid' => $site['id']
                    ];
                    $ProductList = $this->productListRepo->GetProductListBySiteId($data, $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(442, [], 'Product Not Found'), 442);
                    }
                    $pricelist = $this->priceChangeRepo->GetPendingPriceBySiteid([$rocode], $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(442, [], 'Product Not Found'), 442);
                    }
                }
            } else if (count($params) > 0) {
                $ProductList = [[
                    "Product_No" => 1,
                    "Product_Name" => "Diesel",
                    "Price" => "-",
                    "Erp_Price" => "-"
                ], [
                    "Product_No" => 2,
                    "Product_Name" => "Petrol",
                    "Price" => "-",
                    "Erp_Price" => "-"
                ]];
                // $sitelist = ($params[0] == -1) ? 'All' : $params;
                $sitelist = (in_array(-1, $params)) ? 'All' : $params['Site_Id'];
                if (in_array(-1, $params['Site_Id'])) {
                    $sitelist = $this->siteListRepo->FindRocodeByDivisionId([$params['Division_Id']], $isfound); //(13122024)
                }
                $pricelist = $this->priceChangeRepo->GetPendingPriceBySiteid($sitelist, $isfound);
                if (!$isfound) {
                    return response($this->GenerateResponse(442, [], 'Product Not Found'), 442);
                }
            }
            return response($this->GenerateResponse(200, ['ProductList' => $ProductList, 'PriceList' => $pricelist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // price change save details Karan

    public function savePriceDetails(Request $request)
    {
        // this is Zambia/Lusaka Current DateTime For If(User set Instant Mode Use)
        try {
            DB::beginTransaction();
            $issuccess = true;
            $issaved = true;
            $isfound = true;
            $code = 200;
            $message = '';
            $params = $request->except('_method', '_token');
            $siteId = is_array($params['para']['Site_Id']) ? $params['para']['Site_Id'][0] : '';
            $DivisionId = isset($params['para']['Division_Id']) ? $params['para']['Division_Id'] : ''; //(13122024)
            $PriceMode = (isset($params['para']['IsScheduleApply']) ? $params['para']['IsScheduleApply'] : "0");
            $ScheduleDate = ($PriceMode == 1) ? (isset($params['para']['SDate']) ? $params['para']['SDate'] : DateTimeHelper::ZambiaDateTime()) : DateTimeHelper::ZambiaDateTime(); //(04012025)
            $pumplist = $params['pumplist'];
            //Store current date because not selection by user
            $date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();

            if ($siteId === -1) {
                // $sitelist   = 'All';  // All site
                // according to new logic (13122024)
                //All Sites means only selected divisions all sites
                $sitelist = $this->siteListRepo->FindRocodeByDivisionId([$DivisionId], $isfound);
            } else {
                $sitelist =  $params['para']['Site_Id'];
            }

            for ($j = 0; $j < count($pumplist); $j++) {
                if (array_key_exists("New_Price", $pumplist[$j]) == True || array_key_exists("NewErp_Price", $pumplist[$j]) == True) {
                    //Find sites according to product
                    $product = $pumplist[$j]['Product_No'];
                    $FindSites = $this->productListRepo->FindSiteByRocode($sitelist, $product, $isfound);
                    if ($FindSites === null || !$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                    }
                    for ($k = 0; $k < count($FindSites); $k++) {
                        $data = [
                            'Sid' => $FindSites[$k]['Sid'],
                            'Site_Id' => $FindSites[$k]['Site_Id'],
                            'Product_No' => $FindSites[$k]['Product_No'],
                            'Old_Price' => $FindSites[$k]['Price'],
                            'New_Price' => (isset($pumplist[$j]['New_Price']) ? $pumplist[$j]['New_Price'] : $FindSites[$k]['Price']), //Add new price as (Pump price only for zambia country) (set default price if not found)
                            'Erp_Price' => (isset($pumplist[$j]['NewErp_Price']) ? $pumplist[$j]['NewErp_Price'] : $FindSites[$k]['Erp_Price']), //Add new ERP price (set default erp price if not found)(13122024)
                            // 'Date_Time' => date("Y-m-d H:i:s", strtotime("-3 hours -28 minutes", strtotime($date))),
                            'Date_Time' => date("Y-m-d H:i:00", strtotime($ScheduleDate)),
                            'PriceType' => $PriceMode,
                            'Status' => 0,
                            'Create_By' => Auth::guard('admin')->user()->Name
                        ];

                        $savePrice = $this->priceChangeRepo->Save($data, $issaved);
                        if (!$savePrice) {
                            return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
                        }
                    }
                }
            }
            if (!$issaved || !$issuccess) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception updating Price change");
            } else {
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'Price Change',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => $date,
                    'Old_Value' => 'Mode ' . (isset($params['para']['IsScheduleApply']) ? (($params['para']['IsScheduleApply'] == '1') ? 'Schedule' : "Instant") : 'Instant'),
                    'New_Value' => ''
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                if (count($auditrails) == 0 && !$issaved) {
                    return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
                }
                DB::commit();
                $message = 'Price Details Saved Successfully';
            }
            return response()->json($this->GenerateResponse($code, [], $message));
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //This function is use for refresh new row of price list
    public function GetPriceDetails(Request $request)
    {
        try {
            $isfound = true;
            $pricelist = [];
            $params = $request->except('_method', '_token');

            //when if user update New price                    
            $pricelist = $this->priceChangeRepo->GetPendingPriceBySiteid($params, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'Price Not Found'), 442);
            }
            return response($this->GenerateResponse(200, ['PriceList' => $pricelist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Price Approval List
    public function getApprovePriceList()
    {
        try {
            $isfound = true;
            $Approvepricelist = [];
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $Approvepricelist = $this->priceChangeRepo->GetPendingPriceListForApprove($sitelist, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for Get Price data : ");
            }
            return response($this->GenerateResponse(200, ['Approvepricelist' => $Approvepricelist,], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Price Approval update By Row Id
    public function ApprovePriceByRowId($RowId)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved  = true;
            $wantreturn  = true;
            $data = ['id' => $RowId];
            $findFirst = $this->priceChangeRepo->FindFirstByArgument($data, $isfound);
            $customerMailDetails = [];
            $Price_Discount = [];
            $current_date = DateTimeHelper::ZambiaDateTime();
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for Get Price by Id : ");
            }
            $params = [
                'Sid' => $findFirst['Sid'],
                'Status' => 3, // For approve price
                'Modified_By' =>  Auth::guard('admin')->user()->Name,
            ];
            $Approvepricelist = $this->priceChangeRepo->Update($RowId, $params, $issaved);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for Update Status Price data : ");
            }
            // Find Site Details For Further use of It's country
            // ***********************************************************************************************************************
            $findsitecountry = ['id' => $findFirst['Sid']];
            $sitecountry = $this->siteListRepo->FindFirstByArgument($findsitecountry, $isfound);
            // ***********************************************************************************************************************
            //this function will be work if PriceType == 0 (INSTANT) (06012025) (Because price will be update from price schedule cron also)
            // ============================================================================================================================
            // condition work if user change price in INSTANT mode
            if ($findFirst['PriceType'] == 0) {
                //This Helper is used to get Ro is in manual mode or not
                $RoIsManual = CommonHelper::RoIsManual($findFirst['Sid']);
                if ($RoIsManual === 1) {
                    $FindProduct = ['Sid' => $findFirst['Sid'], 'Product_No' => $findFirst['Product_No']];
                    $SiteProduct = $this->productListRepo->FindFirstByArgument($FindProduct, $isfound);
                    if ($SiteProduct != null) {
                        $id = $SiteProduct['id'];
                        $updatelist = ['Price' => $findFirst['New_Price'], 'Erp_Price' => $findFirst['Erp_Price']];
                        $SiteProduct = $this->productListRepo->Update($id, $updatelist, $issaved, $wantreturn);

                        if ($SiteProduct != null) {
                            $finddata  = $SiteProduct['Sid'];
                            //Price Approve get selected site all customer
                            $CustomerData = $this->customerRepo->FindAllSite($finddata, $isfound);

                            if (!empty($CustomerData)) {
                                foreach ($CustomerData as $customer) {
                                    //this array is in use for send new price details to customer(08042025)(GK)
                                    $customerMailDetails[] = [
                                        'Customer_No' => $customer['Customer_No'],
                                        'Customer_Name' => $customer['Customer_Name'],
                                        'Mobile_No' => $customer['Mobile_No'],
                                        // 'Email' => 'gaurav.patel@relconsystems.com',
                                        'Email' => '',
                                    ];

                                    if (!empty($customer['Discount_Jsonb'])) {
                                        // Decode the Discount_Jsonb field
                                        $discountJsonb = json_decode($customer['Discount_Jsonb'], true);

                                        if (is_array($discountJsonb)) {
                                            // Update the Cust_Price in the Discount_Jsonb field based on the Country
                                            foreach ($discountJsonb as &$discount) {
                                                $oldprice = $discount["Cust_Price"];

                                                if ($discount['Product'] === $SiteProduct['Product_Name'] && $discount['Site_Id'] === $SiteProduct['Site_Id']) {

                                                    $erpPrice = $SiteProduct['Erp_Price'];
                                                    $price = $SiteProduct['Price'];
                                                    $discountValue = $discount['Discount'];

                                                    if ($sitecountry['Division_Id'] == 5) { //Check Site's country if Found 5 Then use ERP Price(Division_Id is cosider as country)
                                                        $discount['Cust_Price'] = $erpPrice - $discountValue;
                                                        if ($discount['Cust_Price'] < 0) {
                                                            $discount['Cust_Price'] = $erpPrice;
                                                        }
                                                    } else {
                                                        $discount['Cust_Price'] = $price - $discountValue;
                                                        if ($discount['Cust_Price'] < 0) {
                                                            $discount['Cust_Price'] = $price;
                                                        }
                                                    }
                                                    //this array is in use for send new price details to customer(08042025)(GK)
                                                    $Price_Discount[] = [
                                                        'Customer_No' => $customer['Customer_No'],
                                                        'Customer_Name' => $customer['Customer_Name'],
                                                        "Product" => $discount['Product'],
                                                        "Site_Id" => $discount["Site_Id"],
                                                        "Discount" => $discount["Discount"],
                                                        "Old_Cust_Price" => $oldprice,
                                                        "Cust_Price" => $discount["Cust_Price"]
                                                    ];
                                                }
                                            }

                                            // Encode the updated Discount_Jsonb field
                                            $updatedDiscountJsonb = json_encode($discountJsonb);

                                            if (is_string($updatedDiscountJsonb)) {
                                                // Update the Customer record with the new Discount_Jsonb
                                                $params = [
                                                    'Discount_Jsonb_All' => $updatedDiscountJsonb,
                                                    'Modified_By' => Auth::guard('admin')->user()->Name,
                                                    'Modified_Date' => date('Y-m-d')
                                                ];
                                                $updcustomer = $this->customerRepo->Update($customer['id'], $params, $issaved, $isreturn = false);

                                                if (!$issaved) {
                                                    throw new Exception("Failed to update Discount_Jsonb for Customer ID: {$customer['id']}");
                                                }
                                            } else {
                                                throw new Exception("Failed to encode updated Discount_Jsonb field for Customer ID: {$customer['id']}");
                                            }
                                        } else {
                                            throw new Exception("Failed to decode Discount_Jsonb field or invalid structure for Customer ID: {$customer['id']}");
                                        }
                                    }
                                }
                            }
                        }
                        // update in pricechange table && audittrails
                        if ($SiteProduct != null && $issaved) {
                            $RowId = $findFirst['id'];
                            $params = [
                                'Sid' => $findFirst['Sid'],
                                'Status' => 1, // For Applied price
                                'Modified_By' =>  Auth::guard('admin')->user()->Name,
                            ];
                            $Approvepricelist = $this->priceChangeRepo->Update($RowId, $params, $issaved);
                            if (!$issaved) {
                                throw new Exception("Model Exception : " . __METHOD__ . " exception for Update Status Price data : ");
                            }
                        }
                    }
                } elseif ($RoIsManual === 0) { //(05022025)(Gaurav)
                    //if Ro is in Auto Mode and it has ERP Price then update only "ERP Price" apply at Approve btn action
                    $FindProduct = ['Sid' => $findFirst['Sid'], 'Product_No' => $findFirst['Product_No']];
                    $SiteProduct = $this->productListRepo->FindFirstByArgument($FindProduct, $isfound);
                    if ($SiteProduct != null) {
                        $id = $SiteProduct['id'];
                        $updatelist = ['Erp_Price' => $findFirst['Erp_Price']]; //only update ERP Price At approve action
                        $SiteProduct = $this->productListRepo->Update($id, $updatelist, $issaved, $wantreturn);

                        if ($SiteProduct != null) {
                            $finddata  = $SiteProduct['Sid'];
                            //Price Approve get selected site all customer
                            $CustomerData = $this->customerRepo->FindAllSite($finddata, $isfound);
                            if (!empty($CustomerData)) {
                                foreach ($CustomerData as $customer) {
                                    if (!empty($customer['Discount_Jsonb'])) {
                                        // Decode the Discount_Jsonb field
                                        $discountJsonb = json_decode($customer['Discount_Jsonb'], true);

                                        if (is_array($discountJsonb)) {
                                            // Update the Cust_Price in the Discount_Jsonb field based on the Country
                                            foreach ($discountJsonb as &$discount) {
                                                if ($discount['Product'] === $SiteProduct['Product_Name'] && $discount['Site_Id'] === $SiteProduct['Site_Id']) {
                                                    $erpPrice = $SiteProduct['Erp_Price'];
                                                    $price = $SiteProduct['Price'];
                                                    $discountValue = $discount['Discount'];

                                                    if ($customer['Country'] == 5) {
                                                        $discount['Cust_Price'] = $erpPrice - $discountValue;
                                                        if ($discount['Cust_Price'] < 0) {
                                                            $discount['Cust_Price'] = $erpPrice;
                                                        }
                                                    } else {
                                                        $discount['Cust_Price'] = $price - $discountValue;
                                                        if ($discount['Cust_Price'] < 0) {
                                                            $discount['Cust_Price'] = $price;
                                                        }
                                                    }
                                                }
                                            }

                                            // Encode the updated Discount_Jsonb field
                                            $updatedDiscountJsonb = json_encode($discountJsonb);

                                            if (is_string($updatedDiscountJsonb)) {
                                                // Update the Customer record with the new Discount_Jsonb
                                                $params = [
                                                    'Discount_Jsonb_All' => $updatedDiscountJsonb,
                                                    'Modified_By' => Auth::guard('admin')->user()->Name,
                                                    'Modified_Date' => date('Y-m-d')
                                                ];
                                                $updcustomer = $this->customerRepo->Update($customer['id'], $params, $issaved, $isreturn = false);

                                                if (!$issaved) {
                                                    throw new Exception("Failed to update Discount_Jsonb for Customer ID: {$customer['id']}");
                                                }
                                            } else {
                                                throw new Exception("Failed to encode updated Discount_Jsonb field for Customer ID: {$customer['id']}");
                                            }
                                        } else {
                                            throw new Exception("Failed to decode Discount_Jsonb field or invalid structure for Customer ID: {$customer['id']}");
                                        }
                                    }
                                }
                            }
                        }
                        // update in pricechange table && audittrails
                        if ($SiteProduct != null && $issaved) {
                            $RowId = $findFirst['id'];
                            $params = [
                                'Sid' => $findFirst['Sid'],
                                // 'Status' => 1, // For Applied price  //currently we are not update status because we just update erp price and pump price will update by api and status will update automatically
                                'Modified_By' =>  Auth::guard('admin')->user()->Name,
                            ];
                            $Approvepricelist = $this->priceChangeRepo->Update($RowId, $params, $issaved);
                            if (!$issaved) {
                                throw new Exception("Model Exception : " . __METHOD__ . " exception for Update Status Price data : ");
                            }
                        }
                    }
                }
                //when price approve old pending order will be canceled..(07042025)(Gk)
                // if (count($Approvepricelist) != 0) {
                //     $getsiteorder = [
                //         'Sid' => $findFirst['Sid'],
                //         'Flag' => 0
                //     ];
                //     $updatesiteorder = [
                //         'Sid' => $findFirst['Sid'],
                //         'Flag' => 3,
                //         'Data2' => 'Canceled Old Orders Because Plant Price Changed',
                //         'Modified_By' => 'Price Change',
                //         'Modified_Date' => $current_date
                //     ];
                //     $getupdateorder = $this->ordermasterRepo->GetUpdate($getsiteorder, $updatesiteorder, $issaved);
                // }

                //this is for customer mail when price approve(07042025)(Gk)
                // if (count($Approvepricelist) != 0) {
                //     dispatch(new SendCustPriceChangMailJob($customerMailDetails, $Price_Discount));
                // }

                //send mail from other server (19082025 - drashti) (NOT WORKING MAIL NOT SENT)  // Error in key with blade page check when use it
                // $arr_postmaildata =[
                //     'customerMailDetails' => $customerMailDetails,
                //     'Price_Discount' => $Price_Discount
                // ];
                // $type = 4; // price approve
                // $ExecuteWPAPI = EmailHelper::SendEmaildata($type, $arr_postmaildata);
            }
            // ============================================================================================================================
            //add in audit trails table
            $auditarray = [
                'Sid' =>  $findFirst['Sid'],
                'Site_Id' => $findFirst['Site_Id'],
                'Module' =>  'Price Approve',
                'Operation' => 'Save',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => $findFirst['Product_No'] . '_' . 'Old_Price ' . $findFirst['Old_Price'],
                'New_Value' => $findFirst['Product_No'] . '_' . 'New_Price ' . $findFirst['New_Price']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Please check exception"), 442);
            }
            DB::commit();
            return response($this->GenerateResponse(200, ['status' => 200, 'message' => 'Approve Price Successfully',], '', true), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get shift data by site and date(it is used in multiple places if need to modify function then verify first)
    public function GetShiftBySite(Request $request)
    {
        try {
            $isfound = true;
            $shiftdata = [];
            $params = $request->except('_method', '_token');
            $shiftdata = $this->shiftEndManualRepo->GetShiftForReport($params, $isfound); //find shift from ShiftEnd Manual table
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for Get Shift data : ");
            }
            return response($this->GenerateResponse(200, ['shiftdata' => $shiftdata,], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    public function getproductlistbysid($sid)
    {
        try {
            $isfound = true;
            $ProductList = $this->productListRepo->FindProductBySid($sid, $isfound);

            if ($ProductList === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }

            return response()->json($this->GenerateResponse(200, $ProductList, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    public function UploadTankChart(Request $request)
    {
        $isfound = true;
        $issaved = true;
        $isreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            // Check if tankChartData exists and is not empty
            if (isset($params['tankChartData']) && is_string($params['tankChartData'])) {
                // Decode JSON if tankChartData is a string (usually the case with AJAX requests)
                $params['tankChartData'] = json_decode($params['tankChartData'], true);
            }
            // Check if tankChartData is now an array
            if (!is_array($params['tankChartData'])) {
                throw new Exception("Invalid tankChartData format, expected array.");
            }
            // Remove duplicates based on "height:volume" pair
            $uniqueTankChartData = [];
            $seenHeights = []; // To keep track of heights already encountered
            foreach ($params['tankChartData'] as $data) {
                if (
                    isset($data['height']) && isset($data['volume']) &&
                    is_numeric($data['height']) && is_numeric($data['volume'])
                ) {
                    // Check for duplicate height
                    if (in_array($data['height'], $seenHeights)) {
                        // $message = $params['Site_Id'] . '_' . '_Tank_' . $params['Tank_No'] . "_Duplicate height value '" . $data['height'] . "' found. Skipping this entry.";
                        // Log::alert($message);
                        continue;
                    }
                    // Add the current height to the seenHeights array
                    $seenHeights[] = $data['height'];
                    $key = $data['height'] . ':' . $data['volume'];
                    $uniqueTankChartData[$key] = $data; // Use associative keys to remove duplicates                    
                } else {
                    return response($this->GenerateResponse(442, [], "Unable to upload tank chart details please check chart and try again"), 442);
                }
            }

            // Convert back to an indexed array
            $params['tankChartData'] = array_values($uniqueTankChartData);

            $result = [];
            // Iterate through the tankChartData
            foreach ($params['tankChartData'] as $data) {
                // Ensure proper formatting with 'Height:Volume'
                if ($data['height'] != null) {
                    $result[] = $data["height"] . ':' . $data["volume"];
                }
            }

            // Join all pairs with commas to get the desired format
            // $formattedData = implode(', ', $result);
            // foreach ($params['tankChartData'] as $data) {
            //     // Format as Height:Volume pair and push to result
            //     $result[] = ['Height' => $data["Height"], 'Volume' => $data["Volume"]];
            // }

            // Convert the result array to a JSON format (JSONB in the database)
            $formattedData = json_encode($result);

            // Check if tank exists
            $findBy = [
                'Sid' => $params['Sid'],
                'Tank_No' => $params['Tank_No']
            ];

            $tank = $this->tankListRepo->FindFirstByArgument($findBy, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(404, [], "Tank not found for Site_Id: " . $params['Site_Id'] . ", Tank_No: " . $params['Tank_No']), 404);
            }

            // Check if tank chart exists
            $tankchart = $this->tankChartRepo->FindByArgument($findBy, $isfound);

            // Prepare data for saving
            $data = [
                'Sid' => $params['Sid'],
                'Site_Id' => $params['Site_Id'],
                'Tank_No' => $params['Tank_No'],
                'Tank_Chart' => $formattedData,
                'Create_By' => Auth::guard('admin')->user()->Login_Id,
                'Create_Date' => date('Y-m-d H:i:s'),
            ];

            // Insert or update tank chart
            if (empty($tankchart)) {
                $save = $this->tankChartRepo->Save($data, $isfound);
            } else {
                $isreturn = true;
                $isSaved = true;
                $upload = $this->tankChartRepo->Update($tankchart[0]['id'], $data, $isSaved, $isreturn);
            }

            // Ensure save was successful
            if (!$isfound) {
                throw new Exception("Failed to save tank chart data.");
            }


            //add in audit trails table
            $auditarray = [
                'Sid' =>  $params['Sid'],
                'Site_Id' => $params['Site_Id'],
                'Module' =>  'Tank Chart Upload',
                'Operation' => 'Save',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'TankNo ' . $params['Tank_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            if (count($auditrails) == 0 && !$issaved) {
                return response($this->GenerateResponse(442, [], "Unable to Save Audit trails Please check exception"), 442);
            }

            DB::commit();

            if (!empty($save)) {
                return response($this->GenerateResponse(200, [], "Tank Chart uploaded successfully"), 200);
            }
            if (!empty($upload)) {
                return response($this->GenerateResponse(200, [], "Tank Chart updated successfully"), 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    public function exporttankchart(Request $request)
    {
        try {
            $params = $request->except('_method', '_token', 'id');
            $isfound = true;
            $tankchartreport = [];
            $tankchartreport = $this->tankChartRepo->FindBySidTank($params, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if ($tankchartreport != null) {
                $tankchartreport = $tankchartreport[0];
                // Decode the JSON Tank Chart
                $Tank_Chart = json_decode($tankchartreport['Tank_Chart'], true);
                $tankchartreport['Tank_Chart'] =  $Tank_Chart;
            }
            return response()->json($this->GenerateResponse(200, $tankchartreport, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //Get all product list
    public function GetAllProductlist()
    {
        try {
            $isfound = true;
            $productlist =  $this->productListRepo->GetAllProductList($isfound);
            return response()->json($this->GenerateResponse(200, $productlist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Attendant list by site id for ddl
    public function getattendantlistbysiteid(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $isfound = true;
            $data = ['Site_Id' => $params['Site_Id']];
            $attenlist = $this->userMasterRepo->FindByArgument($data, $isfound);
            return response()->json($this->GenerateResponse(200, $attenlist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message));
        }
    }

    //Get End Shifts lists For Shift Data Approve
    public function GetEndShiftsForVerification(Request $request)
    {
        try {
            //This funaciton is use for only ShiftEnd Final CheckPoint
            $isfound = true;
            $params = $request->except('_method', '_token');
            $Shiftlist = [];
            $Shiftlist = $this->shiftEndManualRepo->GetShiftsForApprove($params, $isfound);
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

    //this is only use for report(DSR,shfitdata report)
    public function GetShiftBySiteForReport(Request $request)
    {
        try {
            $isfound = true;
            $shiftdata = [];
            $params = $request->except('_method', '_token');
            $shiftdata = $this->shiftEndManualRepo->GetClosedShiftBySiteForReport($params, $isfound); //find shift from ShiftEnd Manual table
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for Get Shift data : ");
            }
            return response($this->GenerateResponse(200, ['shiftdata' => $shiftdata,], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
