<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Helper\DateTimeHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\ROConfigRequest;
use App\ORM_Model\DriverMaster\Methods\DriverMasterInterface;
use App\ORM_Model\Fld_Product\Product;
use App\ORM_Model\Fld_Product\ProductInterface;
use App\ORM_Model\RouteMaster\Methods\RouteMasterInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;

class ROConfigController extends Controller
{
    use OtherTrait;
    private $siteListRepo;
    private $issuccess = true;
    private $vehicleMasterRepo;
    private $driverMasterRepo;
    private $syncRecordRepo;
    private $transactionsRepo;
    private $productRepository;
    private $routeMasterRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        DriverMasterInterface $driverMasterInterface,
        SyncRecordInterface $syncRecordInterface,
        TransactionsInterface $transactionsInterface,
        ProductInterface $productInterface,
        RouteMasterInterface $routeMasterInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->vehicleMasterRepo = $vehicleMasterInterface;
        $this->driverMasterRepo = $driverMasterInterface;
        $this->syncRecordRepo = $syncRecordInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->productRepository = $productInterface;
        $this->routeMasterRepo = $routeMasterInterface;
    }

    //test api method-
    public function get(Request $request)
    {
        $isfound = true;
        try {
            // $product = $this->productRepository->Select($isfound);
            $product = Product::get();
            if ($product === null && !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            if (in_array('gzip', $request->getEncodings()) && function_exists('gzencode')) {
                // $test = $product->toJson(JSON_PRETTY_PRINT);
                // $test = (string) $product;
                $temp = gzencode(json_encode($product));
                //$temp2 = json_encode($product);
                return response($temp, 200, ['Content-Encoding' => 'gzip', 'X-Vapor-Base64-Encode' => 'True']);
            } else {
                return response()->json($product);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response()->json('Server Error : Try again later.', 500);
            }
        }
    }

    /**
     * Create RO
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-ro/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeRODetail",  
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
     *                  type="array",
     *                  @OA\Items(
     *                      title="rodetail",
     *                      type="object",
     *                      @OA\Property(property="Site_Id", type="string", example="RIL1234"),
     *                      @OA\Property(property="Site_Name", type="string", example="Relcon Lab"),
     *                      @OA\Property(property="Depo_No", type="string", example="RIL1234"),
     *                      @OA\Property(property="Division", type="string", example="KSRTC"),
     *                      @OA\Property(property="Dealer_Name", type="string", example="Dealer Name"),
     *                      @OA\Property(property="Mobile_No", type="string", example="9100000000"),
     *                      @OA\Property(property="Address1", type="string", example="Everest Hub"),
     *                      @OA\Property(property="Address2", type="string", example="Laxmipura Road"),	 	 
     *                      @OA\Property(property="Address3", type="string", example="Gotri"),
     *                      @OA\Property(property="City", type="string", example="Bangalore"),
     *                      @OA\Property(property="Pincode", type="string", example="390021"),
     *                      @OA\Property(property="Contact", type="string", example="9100000000"),
     *                      @OA\Property(property="Email", type="string", example="relcon@testmail.com"),
     *                      @OA\Property(property="Sales_Area", type="string", example="Bangalore")         	 
     *                  )
     *              )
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

    function storerodetails(ROConfigRequest $request, $rocode)
    {
        try {
            $issaved = true;
            $wantreturn = false;
            $params = $request->except('_method', '_token');
            // $params['Site_Id'] = $rocode;
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);

            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);  // Invalid RO or RO not found
                // $save = $this->siteListRepo->Save($params, $issaved, $wantreturn);
                // if ($save === null && !$issaved || !$issaved) {
                //     throw new Exception("Model Exception : " . __METHOD__ . " exception  savings site");
                // } else {
                //     return response($this->GenerateResponse(200,[], 'RO Details Saved Successfully'), 200);
                // }
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $id = $site['id'];
                $params = $request->except('_method', '_token', 'Site_Id');         // Site_Id will not be updated
                $update = $this->siteListRepo->Update($id, $params, $issaved, $wantreturn);
                if (!$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " RO update failed");
                } else {
                    // $response = [
                    //     'message' => 'RO Details Updated Successfully'
                    // ];
                    // return response($this->GenerateResponse(200, $response), 200);
                    return response()->json($this->GenerateResponse(200, [], 'RO Details Updated Successfully'));
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    /**
     * Get RO Detail
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-ro-detail",
     *     tags={"RO_Master"},
     *     operationId= "getRO", 
     *     @OA\Parameter(
     *         in="query",
     *         name="rocode",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),	
     *     @OA\Response(
     *         response=200,
     *         description="success",
     *         @OA\JsonContent(
     *              title="rodetail",  
     *              type="object",
     *              @OA\Property(property="Site_Id", type="string", example="RIL1234"),
     *              @OA\Property(property="Site_Name", type="string", example="Relcon Lab"),
     *              @OA\Property(property="Depo_No", type="string", example="RIL1234"),
     *              @OA\Property(property="Division", type="string", example="KSRTC"),
     *              @OA\Property(property="Dealer_Name", type="string", example="Dealer Name"),
     *              @OA\Property(property="Mobile_No", type="string", example="9100000000"),
     *              @OA\Property(property="Address1", type="string", example="Everest Hub"),
     *              @OA\Property(property="Address2", type="string", example="Laxmipura Road"),	 	 
     *              @OA\Property(property="Address3", type="string", example="Gotri"),
     *              @OA\Property(property="City", type="string", example="Bangalore"),
     *              @OA\Property(property="Pincode", type="string", example="390021"),
     *              @OA\Property(property="Contact", type="string", example="9100000000"),
     *              @OA\Property(property="Email", type="string", example="relcon@testmail.com"),
     *              @OA\Property(property="Sales_Area", type="string", example="Bangalore")     	
     *         )
     *     )
     * )
     */

    function getrodetail(Request $request)
    {
        $isfound = true;
        try {
            $rocode = $request->input('rocode');
            if ($rocode) {
                $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                } else {
                    return response($this->GenerateResponse(200, $site, '', true));
                }
            } else {
                $sites = $this->siteListRepo->SelectAll($isfound);
                if ($sites === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                return response()->json($this->GenerateResponse(200, $sites, '', true));
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    /**
     * Get Server Date Time
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-time",
     *     tags={"Sync"},
     *     operationId= "getDatetime", 
     *     @OA\Response(
     *         response=200,
     *         description="success",
     *         @OA\JsonContent(
     *              title="rodatetime",  
     *              type="object",
     *              @OA\Property(property="Datetime", type="string", example="2022-03-15 13:52:00")    	
     *         )
     *     )
     * )
     */

    public function gettime()
    {
        try {
            $time = DateTimeHelper::ZambiaDateTime();
            // $time =  date("Y-m-d H:i:s", strtotime("-3 hours -30 minutes", strtotime($time)));
            $datetime = [
                'Datetime' => $time
            ];
            return response()->json($this->GenerateResponse(200, $datetime, '', true));
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    /**
     * Get Sync Vehicle/Driver Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-sync-record/{rocode}",
     *     tags={"Sync"},
     *     operationId= "getSyncRecord",
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *                      title="SyncRecord",
     *                      type="object",
     *                      @OA\Property(
     *                         property="Vehicle",
     *                         type="array",
     *                         @OA\Items(
     *                              title="VehicleSync",
     *                              type="object",
     *                              @OA\Property(property="Vehicle_No", type="string", example="GJ06PT0101"),
     *                              @OA\Property(property="Depo_No", type="string", example="1"),
     *                              @OA\Property(property="Make", type="string", example="EICHER"),
     *                              @OA\Property(property="Model_No", type="string", example="2016"),
     *                              @OA\Property(property="Chessis_No", type="string", example="NA"),
     *                              @OA\Property(property="Tank_Capacity", type="number", example="20000"),
     *                              @OA\Property(property="Product", type="string", example="HSD"),
     *                              @OA\Property(property="Tag_No", type="string", example="AA08D471"),
     *                              @OA\Property(property="LastOdometer", type="string", example="1"),
     *                              @OA\Property(property="Op_Type", type="number", example=0)
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Driver",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DriverSync",
     *                              type="object",
     *                              @OA\Property(property="Driver_Id", type="string", example="1"),
     *                              @OA\Property(property="Name", type="string", example="Driver1"),
     *                              @OA\Property(property="DepoNo", type="string", example="1"),
     *                              @OA\Property(property="MobileNo", type="string", example="9999999999"),
     *                              @OA\Property(property="Op_Type", type="number", example=0)
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Route",
     *                         type="array",
     *                         @OA\Items(
     *                              title="RouteSync",
     *                              type="object",
     *                              @OA\Property(property="Route_Id", type="string", example="1"),
     *                              @OA\Property(property="Route_Name", type="string", example="KSRTC Vidyanagar to Gangapur"),
     *                              @OA\Property(property="Route_Km", type="number", example=150),
     *                              @OA\Property(property="Depo_No", type="string", example="001"),
     *                              @OA\Property(property="Route_Para1", type="string", example="string"),
     *                              @OA\Property(property="Route_Para2", type="string", example="string"),
     *                              @OA\Property(property="Route_Para3", type="string", example="string"),
     *                              @OA\Property(property="Op_Type", type="number", example=0)
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Depo",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DepoSync",
     *                              type="object",
     *                              @OA\Property(property="Depo_No", type="string", example="001"),
     *                              @OA\Property(property="Site_Id", type="string", example="SITE001"),
     *                              @OA\Property(property="Site_Name", type="string", example="Test Site")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Transaction",
     *                         type="array",
     *                         @OA\Items(
     *                              title="TransactionSync",
     *                              type="object",
     *                              @OA\Property(property="Transaction_Id", type="string", example="1"),
     *                              @OA\Property(property="Transaction_Date", type="string", example="2022-03-18 14:31:25"),
     *                              @OA\Property(property="Pump_No", type="integer", example="1"),
     *                              @OA\Property(property="Nozzle_No", type="integer", example="1"),
     *                              @OA\Property(property="Tank_No", type="integer", example="1"),
     *                              @OA\Property(property="Product_Name", type="string", example="Power"),
     *                              @OA\Property(property="Unit_Price", type="number", example=100),	 
     *                              @OA\Property(property="Volume", type="number", example=5),	 
     *                              @OA\Property(property="Amount", type="number", example=500),	 
     *                              @OA\Property(property="Start_Totalizer", type="number", example=0),	 
     *                              @OA\Property(property="End_Totalizer", type="number", example=5),	 
     *                              @OA\Property(property="MOP", type="string", example="Cash"),	 
     *                              @OA\Property(property="DSM_No", type="integer", example=7),	 
     *                              @OA\Property(property="Preset_Type", type="integer", example=2),	 
     *                              @OA\Property(property="Preset_Value", type="number", example=5),	 
     *                              @OA\Property(property="Vehicle_No", type="string", example="GJ06AB1234"),
     *                              @OA\Property(property="Depo_No", type="string", example="1"),
     *                              @OA\Property(property="Driver_Id", type="string", example="1"),
     *                              @OA\Property(property="Route_Id", type="string", example="1"),
     *                              @OA\Property(property="Route_Id2", type="string", example="2"),
     *                              @OA\Property(property="Route_Id3", type="string", example="3"),
     *                              @OA\Property(property="TotalRouteKm", type="string", example="10"),
     *                              @OA\Property(property="Tag_Id", type="string", example="0"),
     *                              @OA\Property(property="Odometer", type="number", example=0),	 
     *                              @OA\Property(property="Previous_Odometer", type="number", example=0),	 
     *                              @OA\Property(property="Mobile_No", type="string", example="9999999999"),	 
     *                              @OA\Property(property="Vat_Amount", type="number", example=50),	
     *                              @OA\Property(property="Sale_Tax", type="number", example=20),	
     *                              @OA\Property(property="Vehicle_Type", type="integer", example=2)
     *                         ), 
     *                      ),
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="404"),
     *              @OA\Property(property="message", type="string", example="Not found")
     *          )
     *      )
     * )
     */

    public function getsyncrecord($rocode)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $data['Sid'] = $site['id'];

                // Find Vehicle Sync Data -
                $finddate = [
                    'Dest_SiteId' => $rocode,
                    'Sync' => 0,
                    'Record_Type' => 0
                ];
                $unsyncvehicledata = $this->syncRecordRepo->FindByArgument($finddate, $isfound);
                // if (count($unsyncvehicledata) == 0 && !$isfound) {
                //     return response($this->GenerateResponse(442, [], 'Invalid Destination Site Id or Destination Site Id not found'), 442);
                // }

                // Find Driver Sync Data-
                $finddate = [
                    'Dest_SiteId' => $rocode,
                    'Sync' => 0,
                    'Record_Type' => 1
                ];
                $unsyncdriverdata = $this->syncRecordRepo->FindByArgument($finddate, $isfound);
                // if (count($unsyncdriverdata) == 0 && !$isfound) {
                //     return response($this->GenerateResponse(442, [], 'Invalid Destination Site Id or Destination Site Id not found'), 442);
                // }

                // Find Transaction Sync Data-
                $finddate = [
                    'Dest_SiteId' => $rocode,
                    'Sync' => 0,
                    'Record_Type' => 2
                ];
                $unsynctxndata = $this->syncRecordRepo->FindByArgument($finddate, $isfound);
                // if (count($unsynctxndata) == 0 && !$isfound) {
                //     return response($this->GenerateResponse(442, [], 'Invalid Destination Site Id or Destination Site Id not found'), 442);
                // }

                // Find Route Sync Data-
                $finddate = [
                    'Dest_SiteId' => $rocode,
                    'Sync' => 0,
                    'Record_Type' => 3
                ];
                $unsyncroutedata = $this->syncRecordRepo->FindByArgument($finddate, $isfound);
                // if (count($unsyncroutedata) == 0 && !$isfound) {
                //     return response($this->GenerateResponse(442, [], 'Invalid Destination Site Id or Destination Site Id not found'), 442);
                // }

                // Find Depo Sync Data-
                $finddate = [
                    'Dest_SiteId' => $rocode,
                    'Sync' => 0,
                    'Record_Type' => 4
                ];
                $unsyncdepodata = $this->syncRecordRepo->FindByArgument($finddate, $isfound);
                // if (count($unsyncdepodata) == 0 && !$isfound) {
                //     return response($this->GenerateResponse(442, [], 'Invalid Destination Site Id or Destination Site Id not found'), 442);
                // }

                $finalArray = [];
                $vehicleArray = [];
                $driverArray = [];
                $routeArray = [];
                $depoArray = [];
                $txnArray = [];
                for ($i = 0; $i < count($unsyncvehicledata); $i++) {
                    $unsync = $unsyncvehicledata[$i];
                    //vehicle
                    if ($unsync['Op_Type'] == 1) {  //if deleted
                        $vehicleArray[$i] = [
                            'Depo_No' => $unsync['Source_SiteId'],
                            'Vehicle_No' => $unsync['Record_Id'],
                            'Op_Type' => 1
                        ];
                    } else {
                        $finddata = [
                            'Sid' => $unsync['Sid'],
                            'Vehicle_No' => $unsync['Record_Id']
                        ];
                        $vehicle = $this->vehicleMasterRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncVehicle: Vehicle No ' . $vehicle['Vehicle_No'] . ' find failed in vehicle master'), 442);
                        } elseif (count($vehicle) == 0 && $isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncVehicle: Vehicle No ' . $vehicle['Vehicle_No'] . ' missing in vehicle master'), 442);
                        }
                        $vehicleArray[$i] = [
                            'Vehicle_No' => $vehicle['Vehicle_No'],
                            'Depo_No' => $vehicle['Depo_No'],
                            'Make' => $vehicle['Make'],
                            'Model_No' => $vehicle['Model_No'],
                            'Chessis_No' => $vehicle['Chessis_No'],
                            'Tank_Capacity' => $vehicle['Tank_Capacity'],
                            'Product' => $vehicle['Product'],
                            'Tag_No' => $vehicle['Tag_No'],
                            'LastOdometer' => $vehicle['LastOdometer'],
                            'Op_Type' => 0
                        ];
                        // Update Sync flag=1 if found the record -
                        // $syncdata = [
                        //     'Sync' => 1
                        // ];
                        // $update = $this->syncRecordRepo->Update($unsync['id'], $syncdata, $issaved, $wantreturn);
                        // if (!$issaved) {
                        //     return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $unsync['id'] . " Sync update failed"), 501);
                        // }
                    }
                }

                for ($i = 0; $i < count($unsyncdriverdata); $i++) {
                    $unsync = $unsyncdriverdata[$i];
                    //driver
                    if ($unsync['Op_Type'] == 1) {  //if deleted
                        $driverArray[$i] = [
                            'DepoNo' => $unsync['Source_SiteId'],
                            'Driver_Id' => $unsync['Record_Id'],
                            'Op_Type' => 1
                        ];
                    } else {
                        $finddata = [
                            'Sid' => $unsync['Sid'],
                            'Driver_Id' => $unsync['Record_Id']
                        ];

                        $driver = $this->driverMasterRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncDriver: Driver Id ' . $driver['Driver_Id'] . ' find failed in driver master'), 442);
                        } elseif (count($driver) == 0 && $isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncDriver: Driver Id ' . $driver['Driver_Id'] . ' missing in driver master'), 442);
                        }

                        $driverArray[$i] = [
                            'Driver_Id' => $driver['Driver_Id'],
                            'Name' => $driver['Name'],
                            'DepoNo' => $driver['DepoNo'],
                            'MobileNo' => $driver['MobileNo'],
                            'Op_Type' => 0
                        ];
                        // Update Sync flag=1 if found the record -
                        // $syncdata = [
                        //     'Sync' => 1
                        // ];
                        // $update = $this->syncRecordRepo->Update($unsync['id'], $syncdata, $issaved, $wantreturn);
                        // if (!$issaved) {
                        //     return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $unsync['id'] . " Sync update failed"), 501);
                        // }
                    }
                }

                for ($i = 0; $i < count($unsyncroutedata); $i++) {
                    $unsync = $unsyncroutedata[$i];
                    //route
                    if ($unsync['Op_Type'] == 1) {  //if deleted
                        $routeArray[$i] = [
                            'Depo_No' => $unsync['Source_SiteId'],
                            'Route_Id' => $unsync['Record_Id'],
                            'Op_Type' => 1
                        ];
                    } else {
                        $finddata = [
                            'Sid' => $unsync['Sid'],
                            'Route_Id' => $unsync['Record_Id']
                        ];

                        $route = $this->routeMasterRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncRoute: Route Id ' . $route['Route_Id'] . ' find failed in route master'), 442);
                        } elseif (count($route) == 0 && $isfound) {
                            return response($this->GenerateResponse(442, [], 'GetSyncRoute: Route Id ' . $route['Route_Id'] . ' missing in route master'), 442);
                        }

                        $routeArray[$i] = [
                            'Route_Id' => $route['Route_Id'],
                            'Route_Name' => $route['Route_Name'],
                            'Route_Km' => $route['Route_Km'],
                            'Depo_No' => $route['Depo_No'],
                            'Route_Para1' => $route['Route_Para1'],
                            'Route_Para2' => $route['Route_Para2'],
                            'Route_Para3' => $route['Route_Para3'],
                            'Op_Type' => 0
                        ];
                    }
                }

                for ($i = 0; $i < count($unsyncdepodata); $i++) {
                    $unsync = $unsyncdepodata[$i];
                    //depo
                    $finddata = [
                        'id' => $unsync['Sid'],
                        'Depo_No' => $unsync['Record_Id']
                    ];

                    $depo = $this->siteListRepo->FindFirstByArgument($finddata, $isfound);  // get depo details from Site_List
                    if (!$isfound) {
                        return response($this->GenerateResponse(442, [], 'GetSyncdepo: Depo No' . $depo['Depo_No'] . ' find failed in depo master'), 442);
                    } elseif (count($depo) == 0 && $isfound) {
                        return response($this->GenerateResponse(442, [], 'GetSyncdepo: Depo Id ' . $depo['Depo_No'] . ' missing in depo master'), 442);
                    }

                    $depoArray[$i] = [
                        'Depo_No' => $depo['Depo_No'],
                        'Site_Id' => $depo['Site_Id'],
                        'Site_Name' => $depo['Site_Name']
                    ];
                }

                for ($i = 0; $i < count($unsynctxndata); $i++) {
                    $unsync = $unsynctxndata[$i];
                    //transaction
                    $finddata = [
                        'Sid' => $unsync['Sid'],
                        'Transaction_Id' => $unsync['Record_Id']
                    ];

                    $transaction = $this->transactionsRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(442, [], 'GetSyncTxn: Transaction Id ' . $transaction['Transaction_Id'] . ' find failed in Transaction master'), 442);
                    } elseif (count($transaction) == 0 && $isfound) {
                        return response($this->GenerateResponse(442, [], 'GetSyncTxn: Transaction Id ' . $transaction['Transaction_Id'] . ' missing in Transaction master'), 442);
                    }

                    $txnArray[$i] = [
                        'Transaction_Id' => $transaction['Transaction_Id'],
                        'Transaction_Date' => $transaction['Transaction_Date'],
                        'Pump_No' => $transaction['Pump_No'],
                        'Nozzle_No' => $transaction['Nozzle_No'],
                        'Tank_No' => $transaction['Tank_No'],
                        'Product_Name' => $transaction['Product_Name'],
                        'Unit_Price' => $transaction['Unit_Price'],
                        'Volume' => $transaction['Volume'],
                        'Amount' => $transaction['Amount'],
                        'Start_Totalizer' => $transaction['Start_Totalizer'],
                        'End_Totalizer' => $transaction['End_Totalizer'],
                        'MOP' => $transaction['MOP'],
                        'DSM_No' => $transaction['DSM_No'],
                        'Preset_Type' => $transaction['Preset_Type'],
                        'Preset_Value' => $transaction['Preset_Value'],
                        'Vehicle_No' => $transaction['Vehicle_No'],
                        'Depo_No' => $transaction['Depo_No'],
                        'Driver_Id' => $transaction['Driver_Id'],
                        'Route_Id' => $transaction['Route_Id'],
                        'Route_Id1' => $transaction['Route_Id2'],
                        'Route_Id2' => $transaction['Route_Id3'],
                        'TotalRouteKm' => $transaction['TotalRouteKm'],
                        'Tag_Id' => $transaction['Tag_Id'],
                        'Odometer' => $transaction['Odometer'],
                        'Previous_Odometer' => $transaction['Previous_Odometer'],
                        'Mobile_No' => $transaction['Mobile_No'],
                        'Vat_Amount' => $transaction['Vat_Amount'],
                        'Sale_Tax' => $transaction['Sale_Tax'],
                        'Vehicle_Type' => $transaction['Vehicle_Type']
                    ];
                    // Update Sync flag=1 if found the record -
                    // $syncdata = [
                    //     'Sync' => 1
                    // ];
                    // $update = $this->syncRecordRepo->Update($unsync['id'], $syncdata, $issaved, $wantreturn);
                    // if (!$issaved) {
                    //     return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $unsync['id'] . " Sync update failed"), 501);
                    // }
                }
                $finalArray['Vehicle'] = $vehicleArray;
                $finalArray['Driver'] = $driverArray;
                $finalArray['Route'] = $routeArray;
                $finalArray['Depo'] = $depoArray;
                $finalArray['Transaction'] = $txnArray;
                return response($this->GenerateResponse(200, $finalArray, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    /**
     * Sync Record Ack
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/ack-sync-record/{rocode}",
     *     tags={"Sync"},
     *     operationId= "ackSyncRecord", 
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
     *                type="array",
     *                  @OA\Items(
     *                      title="SyncRecordAck",
     *                      type="object",
     *                      @OA\Property(
     *                         property="Vehicle",
     *                         type="array",
     *                         @OA\Items(
     *                              title="VehicleSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Vehicle_No", type="string", example="GJ06PT0101")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Driver",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DriverSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Driver_Id", type="string", example="1")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Route",
     *                         type="array",
     *                         @OA\Items(
     *                              title="RouteSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Route_Id", type="string", example="1")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Depo",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DepoSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Depo_No", type="string", example="001")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Transaction",
     *                         type="array",
     *                         @OA\Items(
     *                              title="TransactionSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Transaction_Id", type="string", example="1")
     *                         ), 
     *                      ),
     *                  ),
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

    public function syncrecordack(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $removecount = 0;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $data = $params[$i];
                    if (array_key_exists('Vehicle', $data)) {
                        // Vehicle -
                        $vehicleRequestArr = $data['Vehicle'];
                        for ($j = 0; $j < count($vehicleRequestArr); $j++) {
                            $vehicleNo = $vehicleRequestArr[$j]['Vehicle_No'];
                            $finddata = [
                                'Dest_SiteId' => $rocode,
                                'Record_Type' => 0,
                                'Record_Id' => $vehicleNo,
                                'Sync' => 0,
                            ];

                            $syncVehicle = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'SyncVehicleAck: Vehicle No ' . $vehicleNo . ' find failed';
                                break;
                            } elseif (count($syncVehicle) == 0 && $isfound) {
                            } else {
                                // //update sync = 1 when ack -
                                // $syncupddata = [
                                //     'Sync' => 1
                                // ];
                                // $update = $this->syncRecordRepo->Update($syncVehicle['id'], $syncupddata, $issaved, $wantreturn);
                                // if (!$issaved) {
                                //     $code = 501;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncVehicle['id'] . " Sync update failed";
                                //     break;
                                // }

                                //delete the acknowledge sync record -
                                $primaryid = $syncVehicle['id'];
                                $delete = $this->syncRecordRepo->Remove($primaryid, $isfound, $removecount);
                                if (!$delete && !$isfound && $removecount === 0) {
                                    $code = 500;
                                    $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                } elseif ($removecount == 0) {
                                    $code = 500;
                                    $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                }
                            }
                        }
                    }
                    if (array_key_exists('Driver', $data)) {
                        // Driver -
                        $driverRequestArr = $data['Driver'];
                        for ($j = 0; $j < count($driverRequestArr); $j++) {
                            $driverId = $driverRequestArr[$j]['Driver_Id'];
                            $finddata = [
                                'Dest_SiteId' => $rocode,
                                'Record_Type' => 1,
                                'Record_Id' => $driverId,
                                'Sync' => 0,
                            ];

                            $syncdriver = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'SyncdriverAck: Driver No ' . $driverId . ' find failed';
                                break;
                            } elseif (count($syncdriver) == 0 && $isfound) {
                            } else {
                                // $syncupddata = [
                                //     'Sync' => 1
                                // ];
                                // $update = $this->syncRecordRepo->Update($syncdriver['id'], $syncupddata, $issaved, $wantreturn);
                                // if (!$issaved) {
                                //     $code = 501;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncdriver['id'] . " Sync update failed";
                                //     break;
                                // }

                                //delete the acknowledge sync record -
                                $primaryid = $syncdriver['id'];
                                $delete = $this->syncRecordRepo->Remove($primaryid, $isfound, $removecount);
                                if (!$delete && !$isfound && $removecount === 0) {
                                    $code = 500;
                                    $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                } elseif ($removecount == 0) {
                                    $code = 500;
                                    $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                }
                            }
                        }
                    }
                    // Route -
                    if (array_key_exists('Route', $data)) {
                        $routeRequestArr = $data['Route'];
                        for ($j = 0; $j < count($routeRequestArr); $j++) {
                            $routeId = $routeRequestArr[$j]['Route_Id'];
                            $finddata = [
                                'Dest_SiteId' => $rocode,
                                'Record_Type' => 3,
                                'Record_Id' => $routeId,
                                'Sync' => 0,
                            ];

                            $syncroute = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'SyncRouteAck: Route No ' . $routeId . ' find failed';
                                break;
                            } elseif (count($syncroute) == 0 && $isfound) {
                            } else {
                                // $syncupddata = [
                                //     'Sync' => 1
                                // ];
                                // $update = $this->syncRecordRepo->Update($syncroute['id'], $syncupddata, $issaved, $wantreturn);
                                // if (!$issaved) {
                                //     $code = 501;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncroute['id'] . " Sync update failed";
                                //     break;
                                // }

                                //delete the acknowledge sync record -
                                $primaryid = $syncroute['id'];
                                $delete = $this->syncRecordRepo->Remove($primaryid, $isfound, $removecount);
                                if (!$delete && !$isfound && $removecount === 0) {
                                    $code = 500;
                                    $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                } elseif ($removecount == 0) {
                                    $code = 500;
                                    $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                }
                            }
                        }
                    }
                    if (array_key_exists('Depo', $data)) {
                        // Depo -
                        $depoRequestArr = $data['Depo'];
                        for ($j = 0; $j < count($depoRequestArr); $j++) {
                            $depoNo = $depoRequestArr[$j]['Depo_No'];
                            $finddata = [
                                'Dest_SiteId' => $rocode,
                                'Record_Type' => 4,
                                'Record_Id' => $depoNo,
                                'Sync' => 0,
                            ];

                            $syncdepo = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'SyncDepoAck: Depo No ' . $depoNo . ' find failed';
                                break;
                            } elseif (count($syncdepo) == 0 && $isfound) {
                            } else {
                                // $syncupddata = [
                                //     'Sync' => 1
                                // ];
                                // $update = $this->syncRecordRepo->Update($syncdepo['id'], $syncupddata, $issaved, $wantreturn);
                                // if (!$issaved) {
                                //     $code = 501;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncdepo['id'] . " Sync update failed";
                                //     break;
                                // }

                                //delete the acknowledge sync record -
                                $primaryid = $syncdepo['id'];
                                $delete = $this->syncRecordRepo->Remove($primaryid, $isfound, $removecount);
                                if (!$delete && !$isfound && $removecount === 0) {
                                    $code = 500;
                                    $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                } elseif ($removecount == 0) {
                                    $code = 500;
                                    $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                }
                            }
                        }
                    }
                    if (array_key_exists('Transaction', $data)) {
                        // Transaction -
                        $txnRequestArr = $data['Transaction'];
                        for ($j = 0; $j < count($txnRequestArr); $j++) {
                            $txnId = $txnRequestArr[$j]['Transaction_Id'];
                            $finddata = [
                                'Dest_SiteId' => $rocode,
                                'Record_Type' => 2,
                                'Record_Id' => $txnId,
                                'Sync' => 0,
                            ];

                            $synctxn = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'SynctxnAck: Txn No ' . $txnId . ' find failed';
                                break;
                            } elseif (count($synctxn) == 0 && $isfound) {
                            } else {
                                // $syncupddata = [
                                //     'Sync' => 1
                                // ];
                                // $update = $this->syncRecordRepo->Update($synctxn['id'], $syncupddata, $issaved, $wantreturn);
                                // if (!$issaved) {
                                //     $code = 501;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $synctxn['id'] . " Sync update failed";
                                //     break;
                                // }

                                //delete the acknowledge sync record -
                                $primaryid = $synctxn['id'];
                                $delete = $this->syncRecordRepo->Remove($primaryid, $isfound, $removecount);
                                if (!$delete && !$isfound && $removecount === 0) {
                                    $code = 500;
                                    $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                } elseif ($removecount == 0) {
                                    $code = 500;
                                    $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                    break;
                                }
                            }
                        }
                    }
                    $message = "Sync Record Acknowledged Successfully";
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

    // Delete Vehicle, Driver, Route Master -

    /**
     * Delete Master Vehicle, Driver and Route Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/delete-master/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "deleteROMaster", 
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
     *                type="array",
     *                  @OA\Items(
     *                      title="DeleteMaster",
     *                      type="object",
     *                      @OA\Property(
     *                         property="Vehicle",
     *                         type="array",
     *                         @OA\Items(
     *                              title="VehicleSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Vehicle_No", type="string", example="GJ06PT0101")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Driver",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DriverSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Driver_Id", type="string", example="1")
     *                         ), 
     *                      ),
     *                      @OA\Property(
     *                         property="Route",
     *                         type="array",
     *                         @OA\Items(
     *                              title="RouteSyncAck",
     *                              type="object",
     *                              @OA\Property(property="Route_Id", type="string", example="1")
     *                         ), 
     *                      ),
     *                  ),
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="200"),
     *              @OA\Property(property="message", type="string", example="Success")
     *          )
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="Invalid Request",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="400"),
     *              @OA\Property(property="message", type="string", example="Fail")
     *          )
     *      )
     * )
     */

    function deletemaster(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $removecount = 0;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $data = $params[$i];
                    if (array_key_exists('Vehicle', $data)) {
                        // Vehicle -
                        $vehicleRequestArr = $data['Vehicle'];
                        for ($j = 0; $j < count($vehicleRequestArr); $j++) {
                            $vehicleNo = $vehicleRequestArr[$j]['Vehicle_No'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Vehicle_No' => $vehicleNo
                            ];
                            $vehicle = $this->vehicleMasterRepo->FindFirstByArgument($findby, $isfound);
                            // if (count($vehicle) == 0 || !$isfound) {
                            //     $code = 442;
                            //     $message = 'Invalid Vehicle No or Vehicle not found';
                            //     break;
                            // }
                            // delete vehicle -
                            if (count($vehicle) > 0) {
                                $primaryid = $vehicle['id'];
                                $delete = $this->vehicleMasterRepo->Remove($primaryid, $isfound, $removecount);
                                // if (!$delete && !$isfound && $removecount === 0) {
                                //     $code = 500;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // } elseif ($removecount == 0) {
                                //     $code = 500;
                                //     $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // }

                                if ($delete && $removecount > 0) {
                                    // Sync Record Check (Update Op_Type = 1 in sync if delete success) -
                                    $sitelist = $this->siteListRepo->SelectAll($isfound);
                                    // if ($sitelist === null || !$isfound) {
                                    //     $code = 442;
                                    //     $message = "DeleteSyncVehicleRecord: Model Exception : " . __METHOD__ . " get/fetch site exception";
                                    //     break;
                                    // }
                                    foreach ($sitelist as $val) {
                                        $finddata = [
                                            'Record_Id' => $vehicleNo,
                                            'Dest_SiteId' => $val['Site_Id'],
                                            'Record_Type' => 0
                                        ];
                                        $syncvehicle = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                                        if (!$isfound) {
                                            // $code = 442;
                                            // $message = 'SyncVehicleRecord: Record_Id ' . $vehicleNo . ' find failed';
                                            // break;
                                        } elseif (count($syncvehicle) > 0 && $isfound) {
                                            // Update Op_Type = 1
                                            $syncupddata = [
                                                'Op_Type' => 1
                                            ];
                                            $update = $this->syncRecordRepo->Update($syncvehicle['id'], $syncupddata, $issaved, $wantreturn);
                                            // if (!$issaved) {
                                            //     $code = 501;
                                            //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncvehicle['id'] . " Sync update failed";
                                            //     break;
                                            // }
                                        } else {
                                            // Insert New Record in SyncRecord table with Op_Type = 1 (Delete)
                                            if ($val['Site_Id'] != $site['Site_Id']) {
                                                // Insert only if source and destination sites are different
                                                $syncdatainsrt = [
                                                    'Sid' => $site['id'],
                                                    'Source_SiteId' => $rocode,
                                                    'Record_Id' => $vehicleNo,
                                                    'Record_Type' => 0,                 // 0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                                    'Dest_SiteId' => $val['Site_Id'],
                                                    'Sync' => 0,
                                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                                    'Op_Type' => 1                      // 0 for Insert/Update, 1 for Delete
                                                ];
                                                $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                                                // if ($save === null && !$issaved || !$issaved) {
                                                //     $code = 501;
                                                //     $message = "Model Exception : " . __METHOD__ . " exception saving sync vehicle record";
                                                //     break;
                                                // }
                                            }
                                            // Nothing to do if source and destination sites are same
                                        }
                                    }
                                }
                            }
                        }
                    }
                    if (array_key_exists('Driver', $data)) {
                        // Driver -
                        $driverRequestArr = $data['Driver'];
                        for ($j = 0; $j < count($driverRequestArr); $j++) {
                            $driverId = $driverRequestArr[$j]['Driver_Id'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Driver_Id' => $driverId
                            ];
                            $driver = $this->driverMasterRepo->FindFirstByArgument($findby, $isfound);
                            // if (count($driver) == 0 || !$isfound) {
                            //     $code = 442;
                            //     $message = 'Invalid Driver Id or Driver not found';
                            //     break;
                            // }
                            // delete driver -
                            if (count($driver) > 0) {
                                $primaryid = $driver['id'];
                                $delete = $this->driverMasterRepo->Remove($primaryid, $isfound, $removecount);
                                // if (!$delete && !$isfound && $removecount === 0) {
                                //     $code = 500;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // } elseif ($removecount == 0) {
                                //     $code = 500;
                                //     $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // }

                                if ($delete && $removecount > 0) {
                                    // Sync Record Check (Update Op_Type = 1 in sync if delete success) -
                                    $sitelist = $this->siteListRepo->SelectAll($isfound);
                                    // if ($sitelist === null || !$isfound) {
                                    //     $code = 442;
                                    //     $message = "DeleteSyncDriverRecord: Model Exception : " . __METHOD__ . " get/fetch site exception";
                                    //     break;
                                    // }
                                    foreach ($sitelist as $val) {
                                        $finddata = [
                                            'Record_Id' => $driverId,
                                            'Dest_SiteId' => $val['Site_Id'],
                                            'Record_Type' => 1
                                        ];
                                        $syncdriver = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                                        if (!$isfound) {
                                            // $code = 442;
                                            // $message = 'SyncDriverRecord: Record_Id ' . $driverId . ' find failed';
                                            // break;
                                        } elseif (count($syncdriver) > 0 && $isfound) {
                                            // Update Op_Type = 1
                                            $syncupddata = [
                                                'Op_Type' => 1
                                            ];
                                            $update = $this->syncRecordRepo->Update($syncdriver['id'], $syncupddata, $issaved, $wantreturn);
                                            // if (!$issaved) {
                                            //     $code = 501;
                                            //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncdriver['id'] . " Sync update failed";
                                            //     break;
                                            // }
                                        } else {
                                            // Insert New Record in SyncRecord table with Op_Type = 1 (Delete)
                                            if ($val['Site_Id'] != $site['Site_Id']) {
                                                // Insert only if source and destination sites are different
                                                $syncdatainsrt = [
                                                    'Sid' => $site['id'],
                                                    'Source_SiteId' => $rocode,
                                                    'Record_Id' => $driverId,
                                                    'Record_Type' => 1,                 // 0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                                    'Dest_SiteId' => $val['Site_Id'],
                                                    'Sync' => 0,
                                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                                    'Op_Type' => 1                      // 0 for Insert/Update, 1 for Delete
                                                ];
                                                $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                                                // if ($save === null && !$issaved || !$issaved) {
                                                //     $code = 501;
                                                //     $message = "Model Exception : " . __METHOD__ . " exception saving sync driver record";
                                                //     break;
                                                // }
                                            }
                                            // Nothing to do if source and destination sites are same
                                        }
                                    }
                                }
                            }
                        }
                    }
                    // Route -
                    if (array_key_exists('Route', $data)) {
                        $routeRequestArr = $data['Route'];
                        for ($j = 0; $j < count($routeRequestArr); $j++) {
                            $routeId = $routeRequestArr[$j]['Route_Id'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Route_Id' => $routeId
                            ];
                            $route = $this->routeMasterRepo->FindFirstByArgument($findby, $isfound);
                            // if (count($route) == 0 || !$isfound) {
                            //     $code = 442;
                            //     $message = 'Invalid Route Id or Route not found';
                            //     break;
                            // }
                            // delete route -
                            if (count($route) > 0) {
                                $primaryid = $route['id'];
                                $delete = $this->routeMasterRepo->Remove($primaryid, $isfound, $removecount);
                                // if (!$delete && !$isfound && $removecount === 0) {
                                //     $code = 500;
                                //     $message = "Model Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // } elseif ($removecount == 0) {
                                //     $code = 500;
                                //     $message = "General Exception : " . __METHOD__ . " exception for id : " . $primaryid;
                                //     break;
                                // }

                                if ($delete && $removecount > 0) {
                                    // Sync Record Check (Update Op_Type = 1 in sync if delete success) -
                                    $sitelist = $this->siteListRepo->SelectAll($isfound);
                                    // if ($sitelist === null || !$isfound) {
                                    //     $code = 442;
                                    //     $message = "DeleteSyncRouteRecord: Model Exception : " . __METHOD__ . " get/fetch site exception";
                                    //     break;
                                    // }
                                    foreach ($sitelist as $val) {
                                        $finddata = [
                                            'Record_Id' => $routeId,
                                            'Dest_SiteId' => $val['Site_Id'],
                                            'Record_Type' => 3
                                        ];
                                        $syncroute = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                                        if (!$isfound) {
                                            // $code = 442;
                                            // $message = 'SyncRouteRecord: Record_Id ' . $routeId . ' find failed';
                                            // break;
                                        } elseif (count($syncroute) > 0 && $isfound) {
                                            // Update Op_Type = 1
                                            $syncupddata = [
                                                'Op_Type' => 1
                                            ];
                                            $update = $this->syncRecordRepo->Update($syncroute['id'], $syncupddata, $issaved, $wantreturn);
                                            // if (!$issaved) {
                                            //     $code = 501;
                                            //     $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncroute['id'] . " Sync update failed";
                                            //     break;
                                            // }
                                        } else {
                                            // Insert New Record in SyncRecord table with Op_Type = 1 (Delete)
                                            if ($val['Site_Id'] != $site['Site_Id']) {
                                                // Insert only if source and destination sites are different
                                                $syncdatainsrt = [
                                                    'Sid' => $site['id'],
                                                    'Source_SiteId' => $rocode,
                                                    'Record_Id' => $routeId,
                                                    'Record_Type' => 3,                 // 0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                                    'Dest_SiteId' => $val['Site_Id'],
                                                    'Sync' => 0,
                                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                                    'Op_Type' => 1                      // 0 for Insert/Update, 1 for Delete
                                                ];
                                                $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                                                // if ($save === null && !$issaved || !$issaved) {
                                                //     $code = 501;
                                                //     $message = "Model Exception : " . __METHOD__ . " exception saving sync vehicle record";
                                                //     break;
                                                // }
                                            }
                                            // Nothing to do if source and destination sites are same
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                if ($code == 200) {
                    $message = "Record Deleted Successfully";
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

    /**
     * Get Firmware Version Details
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-firmware-details",
     *     tags={"RO_Master"},
     *     operationId= "getFirmwareVersion",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *                      title="FirmwareDetail",
     *                      type="object",
     *                      @OA\Property(
     *                              title="BOSVersion",
     *                              type="object",
     *                              property="BOS",
     *                              @OA\Property(property="Version", type="string", example="000001"),
     *                              @OA\Property(property="Date", type="string", example="260422")
     *                      ),
     *                      @OA\Property(
     *                              title="WirelessSlaveVersion",
     *                              type="object",
     *                              property="Wireless_Slave",
     *                              @OA\Property(property="Version", type="string", example="000001"),
     *                              @OA\Property(property="Date", type="string", example="260422")
     *                      ),
     *                      @OA\Property(
     *                              title="InterfaceCardVersion",
     *                              type="object",
     *                              property="Interface_Card",
     *                              @OA\Property(property="Version", type="string", example="000001"),
     *                              @OA\Property(property="Date", type="string", example="260422")
     *                      ),
     *                      @OA\Property(
     *                              title="KeypadVersion",
     *                              type="object",
     *                              property="Keypad",
     *                              @OA\Property(property="Version", type="string", example="000001"),
     *                              @OA\Property(property="Date", type="string", example="260422")
     *                      ),
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *              @OA\Property(property="status", type="string", example="404"),
     *              @OA\Property(property="message", type="string", example="Not found")
     *          )
     *      )
     * )
     */

    public function getfirmwaredata()
    {
        try {
            $file = new Filesystem;
            //BOS -
            $result['BOS'] = [
                'Version' => "",
                'Date' => ""
            ];
            $filepath = storage_path('app/public/FirmwareFiles/BOS');
            if ($file->isDirectory($filepath)) {
                $fileinfo = $file->files($filepath);
                if ($fileinfo) {
                    $filename = $fileinfo[0]->getFilename();      // get file name (as we know only one file will be there in the folder)
                    // $fileNameArray = [];
                    // foreach ($testsfile as $file) {             // if multiple files in the directory
                    //     $fileNameArray[] = $file->getFilename();
                    // }
                    $tempfile = explode('_', $filename);
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                    $bosArray = [
                        'Version' => $patchversion,
                        'Date' => $patchdate
                    ];
                    $result['BOS'] = $bosArray;
                }
            }
            //Slave -
            $result['Wireless_Slave'] = [
                'Version' => "",
                'Date' => ""
            ];
            $filepath = storage_path('app/public/FirmwareFiles/Wireless_Slave');
            if ($file->isDirectory($filepath)) {
                $fileinfo = $file->files($filepath);
                if ($fileinfo) {
                    $filename = $fileinfo[0]->getFilename();
                    $tempfile = explode('_', $filename);
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                    $slaveArray = [
                        'Version' => $patchversion,
                        'Date' => $patchdate
                    ];
                    $result['Wireless_Slave'] = $slaveArray;
                }
            }
            //IO_Card - (Not implemented as we don't know the file name format(pending))
            $result['Interface_Card'] = [
                'Version' => "",
                'Date' => ""
            ];
            $filepath = storage_path('app/public/FirmwareFiles/Interface_Card');
            if ($file->isDirectory($filepath)) {
                $fileinfo = $file->files($filepath);
                if ($fileinfo) {
                    $filename = $fileinfo[0]->getFilename();
                    $tempfile = explode('_', $filename);
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                    $iocardArray = [
                        'Version' => $patchversion,
                        'Date' => $patchdate
                    ];
                    $result['Interface_Card'] = $iocardArray;
                }
            }

            //Keypad -  (Not implemented)
            $result['Keypad'] = [
                'Version' => "",
                'Date' => ""
            ];
            $filepath = storage_path('app/public/FirmwareFiles/Keypad');
            if ($file->isDirectory($filepath)) {
                $fileinfo = $file->files($filepath);
                if ($fileinfo) {
                    $filename = $fileinfo[0]->getFilename();
                    $tempfile = explode('_', $filename);
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                    $keypadArray = [
                        'Version' => $patchversion,
                        'Date' => $patchdate
                    ];
                    $result['Keypad'] = $keypadArray;
                }
            }

            return response()->json($this->GenerateResponse(200, $result, '', true));
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function downloadfirmware($firmware_type)
    {
        try {
            $file = new Filesystem;
            if ($firmware_type == 'BOS') {
                $path = storage_path('app/public/FirmwareFiles/BOS');
            } else if ($firmware_type == 'Wireless_Slave') {
                $path = storage_path('app/public/FirmwareFiles/Wireless_Slave');
            } else if ($firmware_type == 'Interface_Card') {
                $path = storage_path('app/public/FirmwareFiles/Interface_Card');
            } else if ($firmware_type == 'Keypad') {
                $path = storage_path('app/public/FirmwareFiles/Keypad');
            } else {
                return response()->json($this->GenerateResponse(442, [], 'Invalid Firmware Type'), 442);
            }
            if ($file->isDirectory($path)) {
                $fileinfo = $file->files($path);
                if ($fileinfo) {
                    $filename = $fileinfo[0]->getFilename();
                    $filepath = $path . "/" . $filename;
                    if ($file->exists($filepath))
                        return response()->download($filepath);
                    else
                        return response()->json($this->GenerateResponse(404, [], 'File not found'), 404);
                } else {
                    return response()->json($this->GenerateResponse(404, [], 'File not found'), 404);
                }
            } else {
                return response()->json($this->GenerateResponse(404, [], 'File directory not found'), 404);
            }
            // $filename = 'app\public\FirmwareFiles\BOS_WIRELESS_PHP_RELCON_010025_021221_P10.zip';
            // $path = storage_path($filename);
            // return response()->download($filepath);
            // return response($temp, 200, ['Content-Encoding' => 'gzip', 'X-Vapor-Base64-Encode' => 'True']);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
