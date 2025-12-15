<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\InterlockRequest;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class InterlockConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $pumpListRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        PumpListInterface $pumpListInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->pumpListRepo = $pumpListInterface;
    }

    /**
     * Store Interlock Config Detail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-interlock/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeROInterlock", 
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
     *                      title="Interlock",
     *                      type="object",
     *                      @OA\Property(property="Pump_No", type="number", example="1"),
     *                      @OA\Property(property="PumpTestLock", type="number", example="0"),
     *                      @OA\Property(property="PumpTestValue", type="string", example="5"),
     *                      @OA\Property(property="PumpTestTimeLock", type="number", example="0"),
     *                      @OA\Property(property="PumpTestTime", type="string", example="13:00"),
     *                      @OA\Property(property="TTReceiptLock", type="number", example="0"),
     *                      @OA\Property(property="TTReceiptTime", type="string", example="13:00"),
     *                      @OA\Property(property="NPNDLock", type="number", example="0"),
     *                      @OA\Property(property="NPNDType", type="number", example="1"),
     *                      @OA\Property(property="NPNDValue", type="number", example="5"),
     *                      @OA\Property(property="NANFLock", type="number", example="0"),
     *                      @OA\Property(property="LowProduct", type="number", example="0"),
     *                      @OA\Property(property="HighWater", type="number", example="0"),
     *                      @OA\Property(property="DeliveryLock", type="number", example="0"),
     *                      @OA\Property(property="ITPSLock", type="number", example="0"),
     *                      @OA\Property(property="PresetLock", type="number", example="0"),
     *                      @OA\Property(property="PriceLock", type="number", example="0")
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

    public function storeinterlock(InterlockRequest $request, $rocode)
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
                        'Pump_No' => $data['Pump_No']
                    ];
                    $result = $this->pumpListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Pump No ' . $data['Pump_No'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Interlock data in pump_list
                        $update = $this->pumpListRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Pump No : " .  $data['Pump_No'] . " Pump update failed";
                            break;
                        }
                        $message = "Interlock Data Updated Successfully";
                    } else {
                        $code = 400;
                        $message = 'storeinterlock: Pump No. ' . $data['Pump_No'] . ' Missing';
                        break;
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
     * Get Interlock Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-interlock-detail/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "getROInterlock",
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
     *               type="array",
     *                  @OA\Items(
     *                      title="Interlock",
     *                      type="object",
     *                      @OA\Property(property="Pump_No", type="number", example="1"),
     *                      @OA\Property(property="PumpTestLock", type="number", example="0"),
     *                      @OA\Property(property="PumpTestValue", type="string", example="5"),
     *                      @OA\Property(property="PumpTestTimeLock", type="number", example="0"),
     *                      @OA\Property(property="PumpTestTime", type="string", example="13:00"),
     *                      @OA\Property(property="TTReceiptLock", type="number", example="0"),
     *                      @OA\Property(property="TTReceiptTime", type="string", example="13:00"),
     *                      @OA\Property(property="NPNDLock", type="number", example="0"),
     *                      @OA\Property(property="NPNDType", type="number", example="1"),
     *                      @OA\Property(property="NPNDValue", type="number", example="5"),
     *                      @OA\Property(property="NANFLock", type="number", example="0"),
     *                      @OA\Property(property="LowProduct", type="number", example="0"),
     *                      @OA\Property(property="HighWater", type="number", example="0"),
     *                      @OA\Property(property="DeliveryLock", type="number", example="0"),
     *                      @OA\Property(property="ITPSLock", type="number", example="0"),
     *                      @OA\Property(property="PresetLock", type="number", example="0"),
     *                      @OA\Property(property="PriceLock", type="number", example="0")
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

    public function getinterlock($rocode)
    {
        try {
            $isfound = true;
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $data['Sid'] = $site['id'];
                $pump = $this->pumpListRepo->FindByArgument($data, $isfound);
                if (count($pump) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, [], 'Invalid Pump No or Pump not found'), 442);
                }
                $result = [];
                for ($j = 0; $j < count($pump); $j++) {
                    $pumpArray = $pump[$j];
                    $result[] = [
                        'Pump_No' => $pumpArray['Pump_No'],
                        'PumpTestLock' => $pumpArray['Pump_Test_Flag'],
                        'PumpTestValue' => $pumpArray['Pump_Test_Value'],
                        'PumpTestTimeLock' => $pumpArray['Pump_Test_Time_Flag'],
                        'PumpTestTime' => $pumpArray['Pump_Test_Time'],
                        'TTReceiptLock' => $pumpArray['TT_Receipt_Lock_Flag'],
                        'TTReceiptTime' => $pumpArray['TT_Receipt_Lock_Tm'],
                        'NPNDLock' => $pumpArray['NPND_Flag'],
                        'NPNDType' => $pumpArray['NPND_Type'],
                        'NPNDValue' => $pumpArray['NPND_Value'],
                        'NANFLock' => $pumpArray['NANF_Flag'],
                        'LowProduct' => $pumpArray['Product_Low_Flag'],
                        'HighWater' => $pumpArray['Water_High_Flag'],
                        'DeliveryLock' => $pumpArray['In_Delivery_Flag'],
                        'ITPSLock' => $pumpArray['ITPS_Lock'],
                        'PresetLock' => $pumpArray['Preset_Lock_Flag'],
                        'PriceLock' => $pumpArray['Price_Lock_Flag']
                    ];
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
