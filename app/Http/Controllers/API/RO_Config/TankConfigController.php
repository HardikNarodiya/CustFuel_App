<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\TankRequest;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class TankConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $tankListRepo;
    private $siteListRepo;
    public function __construct(TankListInterface $tankListInterface, SiteListInterface $siteListInterface)
    {
        $this->tankListRepo = $tankListInterface;
        $this->siteListRepo = $siteListInterface;
    }

    /**
     * Create Tank
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-tank/{rocode}",
     *     tags={"RO_Master"},
     *     operationId="storeROTank",  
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
     *               type="array",
     *               @OA\Items(
     *                   title="Tank",
     *                   type="object",
     *                   @OA\Property(
     *                       property="Tank_No",
     *                       type="integer",
     *                       example=1
     *                   ),
     *                   @OA\Property(
     *                       property="Product_No",
     *                       type="integer",
     *                       example=1
     *                   ),
     *                   @OA\Property(
     *                       property="Tank_Dia",
     *                       type="number",
     *                       example=2000
     *                   ),
     *                   @OA\Property(
     *                       property="Capacity",
     *                       type="number",
     *                       example=16000
     *                   ),
     *                   @OA\Property(
     *                       property="Delivery_Delay",
     *                       type="integer",
     *                       example=5
     *                   ),
     *                   @OA\Property(
     *                       property="Probe_Type",
     *                       type="integer",
     *                       example=29
     *                   ),
     *                   @OA\Property(
     *                       property="Probe_Address",
     *                       type="string",
     *                       example="9629"
     *                   ),	 
     *                   @OA\Property(
     *                       property="Probe_Offset",
     *                       type="number",
     *                       example=-15
     *                   ),	 
     *                   @OA\Property(
     *                       property="Water_Offset",
     *                       type="number",
     *                       example=-17
     *                   ),	 
     *                   @OA\Property(
     *                       property="IsWater_Float",
     *                       type="integer",
     *                       example=0
     *                   ),	 
     *                   @OA\Property(
     *                       property="Overflow_Capacity",
     *                       type="number",
     *                       example=15500
     *                   ),
     *                   @OA\Property(
     *                       property="Min_Capacity",
     *                       type="number",
     *                       example=500
     *                   ),
     *                   @OA\Property(
     *                       property="Max_Capacity",
     *                       type="number",
     *                       example=15900
     *                   ),
     *                   @OA\Property(
     *                       property="Low_Product",
     *                       type="number",
     *                       example=10
     *                   ),
     *                   @OA\Property(
     *                       property="High_Volume",
     *                       type="number",
     *                       example=15999
     *                   ),
     *                   @OA\Property(
     *                       property="High_Water",
     *                       type="number",
     *                       example=50
     *                   ),
     *               )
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

    function storetank(TankRequest $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $issuccess);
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
                        'Tank_No' => $data['Tank_No']
                    ];
                    $tank = $this->tankListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Tank No ' . $data['Tank_No'] . ' find failed';
                        break;
                    } elseif (count($tank) > 0 && $isfound) {
                        // update tank
                        $update = $this->tankListRepo->Update($tank['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for tank id : " . $tank['id'] . " Tank update failed";
                            break;
                        }
                        $message = "Tank Updated Successfully";
                    } else {
                        //save tank
                        $save = $this->tankListRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving tank";
                            break;
                        }
                        $message = "Tank Saved Successfully";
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
     * Get Detail Tank
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-tank-detail/{rocode}",
     *     tags={"RO_Master"},
     *     operationId="getROTank",  
     *     @OA\Parameter(
     *         in="path",
     *         name="rocode",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="success",
     *         @OA\JsonContent(
     *               type="array",
     *               @OA\Items(
     *                   title="Tank",
     *                   type="object",
     *                   @OA\Property(
     *                       property="Tank_No",
     *                       type="integer",
     *                       example=1
     *                   ),
     *                   @OA\Property(
     *                       property="Product_No",
     *                       type="integer",
     *                       example=1
     *                   ),
     *                   @OA\Property(
     *                       property="Tank_Dia",
     *                       type="number",
     *                       example=2000
     *                   ),
     *                   @OA\Property(
     *                       property="Capacity",
     *                       type="number",
     *                       example=16000
     *                   ),
     *                   @OA\Property(
     *                       property="Delivery_Delay",
     *                       type="integer",
     *                       example=5
     *                   ),
     *                   @OA\Property(
     *                       property="Probe_Type",
     *                       type="integer",
     *                       example=29
     *                   ),
     *                   @OA\Property(
     *                       property="Probe_Address",
     *                       type="string",
     *                       example="9629"
     *                   ),	 
     *                   @OA\Property(
     *                       property="Probe_Offset",
     *                       type="number",
     *                       example=-15
     *                   ),	 
     *                   @OA\Property(
     *                       property="Water_Offset",
     *                       type="number",
     *                       example=-17
     *                   ),	 
     *                   @OA\Property(
     *                       property="IsWater_Float",
     *                       type="integer",
     *                       example=0
     *                   ),	 
     *                   @OA\Property(
     *                       property="Overflow_Capacity",
     *                       type="number",
     *                       example=15500
     *                   ),
     *                   @OA\Property(
     *                       property="Min_Capacity",
     *                       type="number",
     *                       example=500
     *                   ),
     *                   @OA\Property(
     *                       property="Max_Capacity",
     *                       type="number",
     *                       example=15900
     *                   ),
     *                   @OA\Property(
     *                       property="Low_Product",
     *                       type="number",
     *                       example=10
     *                   ),
     *                   @OA\Property(
     *                       property="High_Volume",
     *                       type="number",
     *                       example=15999
     *                   ),
     *                   @OA\Property(
     *                       property="High_Water",
     *                       type="number",
     *                       example=50
     *                   ),
     *               )
     *          )
     *      )
     * )
     */

    function gettankdetail($rocode)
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
                $tank = $this->tankListRepo->FindByArgument($data, $isfound);
                if (count($tank) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, [], 'Invalid Tank No or Tank not found'), 442);
                }
                return response($this->GenerateResponse(200, $tank, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
