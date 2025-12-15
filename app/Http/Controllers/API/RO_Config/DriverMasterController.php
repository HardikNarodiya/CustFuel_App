<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\DriverRequest;
use App\ORM_Model\DriverMaster\Methods\DriverMasterInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\SyncRecord\Methods\SyncRecordInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class DriverMasterController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $driverMasterRepo;
    private $syncRecordRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        DriverMasterInterface $driverMasterInterface,
        SyncRecordInterface $syncRecordInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->driverMasterRepo = $driverMasterInterface;
        $this->syncRecordRepo = $syncRecordInterface;
    }
    /**
     * Store Driver Master Detail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-driver/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeRODriver", 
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
     *                      title="Driver",
     *                      type="object",
     *                      @OA\Property(property="Driver_Id", type="string", example="1"),
     *                      @OA\Property(property="Name", type="string", example="Driver1"),
     *                      @OA\Property(property="DepoNo", type="string", example="1"),
     *                      @OA\Property(property="MobileNo", type="string", example="9999999999"),
     *                      @OA\Property(property="Flag", type="number", example="0")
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

    function storedriver(DriverRequest $request, $rocode)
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
                        'Driver_Id' => $data['Driver_Id']
                    ];
                    $driver = $this->driverMasterRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Driver Id ' . $data['Driver_Id'] . ' find failed';
                        break;
                    } elseif (count($driver) > 0 && $isfound) {
                        // update Driver
                        $data['Modified_Date'] = date('Y-m-d H:i:s');
                        $update = $this->driverMasterRepo->Update($driver['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Driver id : " . $driver['id'] . " Driver update failed";
                            break;
                        }
                        $message = "Driver Updated Successfully";
                    } else {
                        //save Driver
                        $data['Created_Date'] = date('Y-m-d H:i:s');
                        $save = $this->driverMasterRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving driver";
                            break;
                        }
                        $message = "Driver Saved Successfully";
                    }

                    // Sync Record Check-
                    $sitelist = $this->siteListRepo->SelectAll($isfound);
                    if ($sitelist === null || !$isfound) {
                        $code = 442;
                        $message = "SyncDriverRecord: Model Exception : " . __METHOD__ . " get/fetch site exception";
                        break;
                    }
                    foreach ($sitelist as $val) {
                        $finddata = [
                            // 'Sid' => $site['id'],
                            'Record_Id' => $data['Driver_Id'],
                            'Sync' => 0,
                            'Dest_SiteId' => $val['Site_Id'],
                            'Record_Type' => 1
                        ];
                        $syncdriver = $this->syncRecordRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            $code = 442;
                            $message = 'SyncDriverRecord: Record Id ' . $data['Driver_Id'] . ' find failed';
                            break;
                        } elseif (count($syncdriver) > 0 && $isfound) {
                            // Nothing to do if found

                            // Update Op_Type = 0 only if try to insert/update deleted driver again -
                            if ($syncdriver['Op_Type'] == 1) {
                                // Update Op_Type = 0
                                $syncupddata = [
                                    'Op_Type' => 0
                                ];
                                $update = $this->syncRecordRepo->Update($syncdriver['id'], $syncupddata, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception for Sync record id : " . $syncdriver['id'] . " Sync update failed";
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
                                    'Record_Id' => $data['Driver_Id'],
                                    'Record_Type' => 1,                     // 0 for Vehicle, 1 for Driver, 2 for Txns, 3 for Route, 4 for Depo
                                    'Dest_SiteId' => $val['Site_Id'],
                                    'Sync' => 0,
                                    'ReceivedDate' => date('Y-m-d H:i:s'),
                                    'Op_Type' => 0                          // 0 for Insert/Update, 1 for Delete
                                ];
                                $save = $this->syncRecordRepo->Save($syncdatainsrt, $issaved, $wantreturn);
                                if ($save === null && !$issaved || !$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception saving sync driver record";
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
     * Get Driver Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-driver-detail",
     *     tags={"RO_Master"},
     *     operationId= "getRODriver",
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
     *               type="array",
     *                  @OA\Items(
     *                      title="Driver",
     *                      type="object",
     *                      @OA\Property(property="Driver_Id", type="string", example="1"),
     *                      @OA\Property(property="Name", type="string", example="Driver1"),
     *                      @OA\Property(property="DepoNo", type="string", example="1"),
     *                      @OA\Property(property="MobileNo", type="string", example="9999999999"),
     *                      @OA\Property(property="Flag", type="number", example="0")
     *                  ),
     *          )
     *      )
     * )
     */

    function getdriver(Request $request)
    {
        try {
            $rocode = $request->input('rocode');
            $isfound = true;
            if ($rocode) {
                $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                } elseif (count($site) == 0 && !$this->issuccess) {
                    return response($this->GenerateResponse(500), 500);
                } else {
                    $data['Sid'] = $site['id'];
                    $result = $this->driverMasterRepo->FindByArgument($data, $isfound);
                    if (count($result) == 0 && !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Driver Id or Driver not found'), 442);
                    }
                    return response($this->GenerateResponse(200, $result, '', true), 200);
                }
            } else {
                // All Site Drivers
                $result = $this->driverMasterRepo->Select($isfound);
                if ($result === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                return response()->json($this->GenerateResponse(200, $result, '', true));
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
