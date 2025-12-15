<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\VehicleRequest;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class VehicleMasterController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $vehicleMasterRepo;
    private $syncRecordRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        SyncRecordInterface $syncRecordInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->vehicleMasterRepo = $vehicleMasterInterface;
        $this->syncRecordRepo = $syncRecordInterface;
    }

    /**
     * Store Vehicle Master Detail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-vehicle/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeROVehicle", 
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
     *                      title="Vehicle",
     *                      type="object",
     *                      @OA\Property(property="Vehicle_No", type="string", example="GJ06PT0101"),
     *                      @OA\Property(property="Depo_No", type="string", example="1"),
     *                      @OA\Property(property="Make", type="string", example="EICHER"),
     *                      @OA\Property(property="Model_No", type="string", example="2016"),
     *                      @OA\Property(property="Chessis_No", type="string", example="NA"),
     *                      @OA\Property(property="Tank_Capacity", type="number", example="20000"),
     *                      @OA\Property(property="Product", type="string", example="HSD"),
     *                      @OA\Property(property="Tag_No", type="string", example="AA08D471"),
     *                      @OA\Property(property="LastOdometer", type="string", example="1"),
     *                      @OA\Property(property="Flag", type="number", example="0")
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

    function storevehicle(VehicleRequest $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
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
                    $data['Sid'] = $site['id'];
                    $data['Site_Id'] = $rocode;
                    $finddata = [
                        'Sid' => $site['id'],
                        'Vehicle_No' => $data['Vehicle_No']
                    ];
                    $vehicle = $this->vehicleMasterRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Vehicle No ' . $data['Vehicle_No'] . ' find failed';
                        break;
                    } elseif (count($vehicle) > 0 && $isfound) {
                        // update Vehicle
                        $data['Modified_Date'] = date('Y-m-d H:i:s');
                        $update = $this->vehicleMasterRepo->Update($vehicle['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Vehicle id : " . $vehicle['id'] . " Vehicle update failed";
                            break;
                        }
                        $message = "Vehicle Updated Successfully";
                    } else {
                        //save Vehicle
                        $data['Created_Date'] = date('Y-m-d H:i:s');
                        $save = $this->vehicleMasterRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Vehicle";
                            break;
                        }
                        $message = "Vehicle Saved Successfully";
                    }

                    // Sync Record Check-
                    $sitelist = $this->siteListRepo->SelectAll($isfound);
                    if ($sitelist === null || !$isfound) {
                        $code = 442;
                        $message = "SyncVehicleRecord: Model Exception : " . __METHOD__ . " get/fetch site exception";
                        break;
                    }

                    foreach ($sitelist as $val) {
                        $finddata = [
                            // 'Sid' => $site['id'],
                            'Record_Id' => $data['Vehicle_No'],
                            'Sync' => 0,
                            'Dest_SiteId' => $val['Site_Id'],
                            'Record_Type' => 0
                        ];
                        $syncvehicle = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            $code = 442;
                            $message = 'SyncVehicleRecord: Record_Id ' . $data['Vehicle_No'] . ' find failed';
                            break;
                        } elseif (count($syncvehicle) > 0 && $isfound) {
                            // Nothing to do if present 

                            // Update Op_Type = 0 only if try to insert deleted vehicle again -
                            if ($syncvehicle['Op_Type'] == 1) {
                                // Update Op_Type = 0
                                $syncupddata = [
                                    'Op_Type' => 0
                                ];
                                $update = $this->syncRecordRepo->Update($syncvehicle['id'], $syncupddata, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncvehicle['id'] . " Sync update failed";
                                    break;
                                }
                            }
                        } else {
                            // Insert New Record in SyncRecord table with sync 0
                            if ($val['Site_Id'] != $site['Site_Id']) {
                                // Insert only if source and destination sites are different
                                $syncdatainsrt = [
                                    'Sid' => $site['id'],
                                    'Source_SiteId' => $rocode,
                                    'Record_Id' => $data['Vehicle_No'],
                                    'Record_Type' => 0,                 // 0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                    'Dest_SiteId' => $val['Site_Id'],
                                    'Sync' => 0,
                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                    'Op_Type' => 0                      // 0 for Insert/Update, 1 for Delete
                                ];
                                $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                                if ($save === null && !$issaved || !$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception saving sync vehicle record";
                                    break;
                                }
                            }
                            // Nothing to do if source and destination sites are same
                        }
                    }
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

    /**
     * Get Vehicle Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-vehicle-detail",
     *     tags={"RO_Master"},
     *     operationId= "getROVehicle",
     *     @OA\Parameter(
     *         in="query",
     *         name="rocode",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *               type="array",
     *                  @OA\Items(
     *                      title="Vehicle",
     *                      type="object",
     *                      @OA\Property(property="Vehicle_No", type="string", example="GJ06PT0101"),
     *                      @OA\Property(property="Depo_No", type="string", example="1"),
     *                      @OA\Property(property="Make", type="string", example="EICHER"),
     *                      @OA\Property(property="Model_No", type="string", example="2016"),
     *                      @OA\Property(property="Chessis_No", type="string", example="NA"),
     *                      @OA\Property(property="Tank_Capacity", type="number", example="20000"),
     *                      @OA\Property(property="Product", type="string", example="HSD"),
     *                      @OA\Property(property="Tag_No", type="string", example="AA08D471"),
     *                      @OA\Property(property="LastOdometer", type="string", example="1"),
     *                      @OA\Property(property="Flag", type="number", example="0")
     *                  ),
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

    public function getvehicles(Request $request)
    {
        $isfound = true;
        try {
            // $isParaPresent = $request->has('rocode');
            $rocode = $request->input('rocode');
            if ($rocode) {
                $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                } elseif (count($site) == 0 && !$this->issuccess) {
                    return response($this->GenerateResponse(500), 500);
                } else {
                    $data['Sid'] = $site['id'];
                    $vehicle = $this->vehicleMasterRepo->FindByArgument($data, $isfound);
                    if (count($vehicle) == 0 && !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Vehicle No or Vehicle not found'), 442);
                    }
                    return response($this->GenerateResponse(200, $vehicle, '', true), 200);
                }
            } else {
                // All Site Vehicles
                $vehicles = $this->vehicleMasterRepo->Select($isfound);
                if ($vehicles === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                
                // if (in_array('gzip', $request->getEncodings()) && function_exists('gzencode')) {
                    // $test = $product->toJson(JSON_PRETTY_PRINT);
                    // $test = (string) $product;
                    $temp = gzencode(json_encode($vehicles));
                    //$temp2 = json_encode($product);
                    return response($temp, 200, ['Content-Encoding' => 'gzip', 'X-Vapor-Base64-Encode' => 'True']);
                // } else {
                //     return response($this->GenerateResponse(200, $vehicles, '', true), 200);
                // }
                // return response()->json($this->GenerateResponse(200, $vehicles, '', true));
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
