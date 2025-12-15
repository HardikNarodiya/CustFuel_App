<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StockInventoryRequest;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class StockInventoryController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $inventoryRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        InventoryInterface $inventoryInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->inventoryRepo = $inventoryInterface;
    }

    /**
     * Store Stock Inventory Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-stock-inventory/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROStock", 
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
     *                   title="Stock",
     *                   type="object",
     *                   @OA\Property(
     *                       property="Inventory_Id",
     *                       type="string",
     *                       example="1"
     *                   ),
     *                   @OA\Property(
     *                       property="Inventory_Date",
     *                       type="string",
     *                       example="2022-02-15 14:36:09"
     *                   ),
     *                   @OA\Property(
     *                       property="Tank_No",
     *                       type="integer",
     *                       example=1
     *                   ),
     *                   @OA\Property(
     *                       property="Volume",
     *                       type="number",
     *                       example=5
     *                   ),
     *                   @OA\Property(
     *                       property="TCVolume",
     *                       type="number",
     *                       example=0
     *                   ),
     *                   @OA\Property(
     *                       property="Ullage",
     *                       type="number",
     *                       example=0
     *                   ),
     *                   @OA\Property(
     *                       property="Height",
     *                       type="number",
     *                       example=500
     *                   ),	 
     *                   @OA\Property(
     *                       property="Temperature",
     *                       type="number",
     *                       example=28.5
     *                   ),	 
     *                   @OA\Property(
     *                       property="Water",
     *                       type="number",
     *                       example=0
     *                   ),	 
     *                   @OA\Property(
     *                       property="Water_Height",
     *                       type="number",
     *                       example=0
     *                   ),	
     *                   @OA\Property(
     *                       property="Tank_Status",
     *                       type="integer",
     *                       example=0
     *                   ),	
     *                       @OA\Property(
     *                       property="Density_Status",
     *                       type="integer",
     *                       example=0
     *                   ),	
     * 	
     *                       @OA\Property(
     *                       property="DensityActual",
     *                       type="number",
     *                       example=2.0000
     *                   ),	
     * 		
     *                       @OA\Property(
     *                       property="DensityAt15Deg",
     *                       type="number",
     *                       example=2.0000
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

    function storestockinventory(StockInventoryRequest $request, $rocode)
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
                        'Inventory_Id' => $data['Inventory_Id']
                    ];
                    $result = $this->inventoryRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Inventory Id ' . $data['Inventory_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Inventory
                        $update = $this->inventoryRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Inventory id : " .  $data['Inventory_Id'] . " Inventory update failed";
                            break;
                        }
                        $message = "Inventory Updated Successfully";
                    } else {
                        //save Inventory
                        $save = $this->inventoryRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Inventory";
                            break;
                        }
                        $message = "Inventory Saved Successfully";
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
}
