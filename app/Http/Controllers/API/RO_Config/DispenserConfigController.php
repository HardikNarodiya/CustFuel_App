<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\DispenserRequest;
use App\ORM_Model\DispenserList\Methods\DispenserListInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\ProductDetail\Methods\ProductDetailInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\PumpList\Methods\PumpListInterface;
use App\ORM_Model\PumpType\Methods\PumpTypeInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\Tools\OtherTrait;
use Exception;

class DispenserConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $duListRepo;
    private $siteListRepo;
    private $nozzleListRepo;
    private $pumpListRepo;
    private $pumpTypeRepo;
    private $productDetailRepo;
    private $productListRepo;
    private $tankListRepo;
    public function __construct(
        DispenserListInterface $dispenserListInterface,
        SiteListInterface $siteListInterface,
        PumpListInterface $pumpListInterface,
        NozzleListInterface $nozzleListInterface,
        PumpTypeInterface $pumpTypeInterface,
        ProductDetailInterface $productDetailInterface,
        ProductListInterface $productListInterface,
        TankListInterface $tankListInterface
    ) {
        $this->duListRepo = $dispenserListInterface;
        $this->siteListRepo = $siteListInterface;
        $this->pumpListRepo = $pumpListInterface;
        $this->nozzleListRepo = $nozzleListInterface;
        $this->pumpTypeRepo = $pumpTypeInterface;
        $this->productDetailRepo = $productDetailInterface;
        $this->productListRepo = $productListInterface;
        $this->tankListRepo = $tankListInterface;
    }

    /**
     * Create Dispenser
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-du/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeRODispenser", 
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
     *                     title="Dispenser",
     *                     type="object",
     *                     @OA\Property(property="DU_No", type="integer", example=1),
     *                     @OA\Property(property="DU_Make", type="integer", example=3),
     *                     @OA\Property(property="Module_Address", type="string", example="1111111111111111"),
     *                     @OA\Property(property="Model_No", type="string", example="12345"),
     *                     @OA\Property(property="DU_Serial_No", type="string", example="0101"),
     *                     @OA\Property(property="OnWire", type="integer", example=0),
     *                     @OA\Property(
     *                         property="Pump",
     *                         type="array",
     *                         @OA\Items(
     *                              title="Pump",
     *                              type="object",
     *                              @OA\Property(property="Pump_No", type="integer", example=1),
     *                              @OA\Property(property="Pump_Type", type="integer", example=4),
     *                              @OA\Property(property="Phy_Add", type="integer", example=64),
     *                              @OA\Property(property="Loop_Id", type="integer", example=1),
     *                              @OA\Property(property="Phy_Opt_Add", type="integer", example=0),	 
     *                              @OA\Property(property="Price_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Amount_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Volume_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Meter_Devider", type="integer", example=0),
     *                              @OA\Property(property="Enable", type="number", example=0),
     *                              @OA\Property(property="Max_TrxVolume", type="number", example=99999),
     *                              @OA\Property(property="Min_TrxVolume", type="number", example=0.1),
     *                              @OA\Property(property="Max_TrxAmount", type="number", example=9999999),
     *                              @OA\Property(
     *                                   property="Nozzle",
     *                                   type="array",
     *                                   @OA\Items(
     *                                       title="Nozzle",
     *                                       type="object",
     *                                       @OA\Property(property="Nozzle_No", type="integer", example=1),
     *                                       @OA\Property(property="Physical_Id", type="integer", example=1),
     *                                       @OA\Property(property="Product_No", type="integer", example=1),
     *                                       @OA\Property(property="Tank_No", type="integer", example=1),   
     *                                   ),
     *                              ),
     *                           ),
     *                     ),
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

    function storedu(DispenserRequest $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $issuccess);
            $code = 442;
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

                    //Save Dispenser Data    
                    $finddata = [
                        'Sid' => $site['id'],
                        'DU_No' => $data['DU_No']
                    ];
                    $dispenser = $this->duListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'DUStoreStaus: DU No ' . $data['DU_No'] . ' find failed';
                        break;
                    } elseif (count($dispenser) > 0 && $isfound) {
                        // update dispenser
                        $update = $this->duListRepo->Update($dispenser['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for dispenser id : " . $dispenser['id'] . " dispenser update failed";
                            break;
                        }
                    } else {
                        //save dispenser with return
                        $dispenser = $this->duListRepo->Save($data, $issaved, $wantreturn = true);
                        if ($dispenser === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving dispenser";
                            break;
                        }
                        $wantreturn = false;
                    }
                    $pumpRequestArr = $params[$i]['Pump'];
                    for ($j = 0; $j < count($pumpRequestArr); $j++) {
                        $pumpArray = $pumpRequestArr[$j];
                        //Save Pump Data     
                        $pumpdata['Pump_Id'] = $pumpArray['Pump_Type'];  // Pump Type Id Saved in Pump_Type Field
                        $pumptype = $this->pumpTypeRepo->FindFirstByArgument($pumpdata, $isfound);      // - to find pump type name                    
                        if (!$isfound) {
                            $code = 442;
                            $message = 'Pump Type ' . $pumpArray['Pump_Type'] . ' not found';
                            break;
                        }
                        $pumpArray['Sid'] = $site['id'];
                        $pumpArray['Site_Id'] = $rocode;
                        $pumpArray['DU_No'] = $data['DU_No'];
                        $pumpArray['DU_Make'] = $data['DU_Make'];
                        $pumpArray['Type'] = $pumptype['Pump_Type'];     // Pump Type Name Saved in Type Field 
                        $pumpArray['DU_Id'] = $dispenser['id'];
                        $finddata = [
                            'Sid' => $site['id'],
                            'Pump_No' => $pumpArray['Pump_No']
                        ];
                        $pump = $this->pumpListRepo->FindFirstByArgument($finddata, $isfound);
                        if (!$isfound) {
                            $code = 442;
                            $message = 'PumpStoreStatus: Pump No ' . $pumpArray['Pump_No'] . ' find failed';
                            break;
                        } elseif (count($pump) > 0 && $isfound) {
                            // update pump
                            $update = $this->pumpListRepo->Update($pump['id'], $pumpArray, $issaved, $wantreturn);
                            if (!$issaved) {
                                $code = 501;
                                $message = "Model Exception : " . __METHOD__ . " exception for pump id : " . $pump['id'] . " pump update failed";
                                break;
                            }
                        } else {
                            //save pump
                            $save = $this->pumpListRepo->Save($pumpArray, $issaved, $wantreturn);
                            if ($save === null && !$issaved || !$issaved) {
                                $code = 501;
                                $message = "Model Exception : " . __METHOD__ . " exception saving pump";
                                break;
                            }
                        }
                        $nozzleReqArr = $pumpArray['Nozzle'];
                        for ($k = 0; $k < count($nozzleReqArr); $k++) {
                            $nozzleArray = $nozzleReqArr[$k];
                            $finddata = [
                                'Sid' => $site['id'],
                                'Product_No' => $nozzleArray['Product_No']
                            ];
                            $product = $this->productListRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Product No ' . $nozzleArray['Product_No'] . ' find failed';
                                break;
                            } elseif (count($product) == 0) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Product No ' . $nozzleArray['Product_No'] . ' Missing In Product List';
                                break;
                                return;
                            }

                            $finddata = [
                                'Sid' => $site['id'],
                                'Tank_No' => $nozzleArray['Tank_No']
                            ];
                            $tank = $this->tankListRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Tank No ' . $nozzleArray['Tank_No'] . ' find failed';
                                break;
                            } elseif (count($tank) == 0) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Tank No ' . $nozzleArray['Tank_No'] . ' Missing';
                                break;
                            }
                            $finddata = [
                                'Sid' => $site['id'],
                                'Pump_No' => $pumpArray['Pump_No']
                            ];
                            $pump = $this->pumpListRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Pump No ' . $pumpArray['Pump_No'] . ' find failed';
                                break;
                            } elseif (count($pump) == 0) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Pump No ' . $pumpArray['Pump_No'] . ' Missing';
                                break;
                            }
                            $nozzleArray['Sid'] = $site['id'];
                            $nozzleArray['Site_Id'] = $rocode;
                            $nozzleArray['Pump_No'] = $pumpArray['Pump_No'];
                            $nozzleArray['DU_No'] = $data['DU_No'];             //
                            $nozzleArray['Pump_Id'] = $pump['id'];
                            $nozzleArray['Date'] = date('Y-m-d H:i:s');
                            $finddata = [
                                'Sid' => $site['id'],
                                'DU_No' => $nozzleArray['DU_No'],
                                'Pump_No' => $nozzleArray['Pump_No'],
                                'Nozzle_No' => $nozzleArray['Nozzle_No']
                            ];
                            $nozzle = $this->nozzleListRepo->FindFirstByArgument($finddata, $isfound);
                            if (!$isfound) {
                                $code = 442;
                                $message = 'NozzleStoreStatus: Nozzle No ' . $nozzleArray['Nozzle_No'] . ' find failed';
                                break;
                            } elseif (count($nozzle) > 0 && $isfound) {
                                // update nozzle
                                $update = $this->nozzleListRepo->Update($nozzle['id'], $nozzleArray, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception for nozzle id : " . $nozzle['id'] . " nozzle update failed";
                                    break;
                                }
                            } else {
                                //save nozzle
                                $save = $this->nozzleListRepo->Save($nozzleArray, $issaved, $wantreturn);
                                if ($save === null && !$issaved || !$issaved) {
                                    $code = 501;
                                    $message = "Model Exception : " . __METHOD__ . " exception saving nozzle";
                                    break;
                                }
                            }
                            $message = "Dispenser Data Saved Successfully";
                        }
                    }
                    // $message = "Dispenser Data Saved Successfully";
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
     * Get Detail Despenser
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-du-detail/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "getRODispenser", 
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
     *                 type="array",
     *                 @OA\Items(
     *                     title="Dispenser",
     *                     type="object",
     *                     @OA\Property(property="DU_No", type="integer", example=1),
     *                     @OA\Property(property="DU_Make", type="integer", example=3),
     *                     @OA\Property(property="Module_Address", type="string", example="1111111111111111"),
     *                     @OA\Property(property="Model_No", type="string", example="12345"),
     *                     @OA\Property(property="DU_Serial_No", type="string", example="0101"),
     *                     @OA\Property(property="OnWire", type="integer", example=0),
     *                     @OA\Property(
     *                         property="Pump",
     *                         type="array",
     *                         @OA\Items(
     *                              title="Pump",
     *                              type="object",
     *                              @OA\Property(property="Pump_No", type="integer", example=1),
     *                              @OA\Property(property="Pump_Type", type="integer", example=4),
     *                              @OA\Property(property="Phy_Add", type="integer", example=64),
     *                              @OA\Property(property="Loop_Id", type="integer", example=1),
     *                              @OA\Property(property="Phy_Opt_Add", type="integer", example=0),	 
     *                              @OA\Property(property="Price_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Amount_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Volume_Devider", type="integer", example=0),	 
     *                              @OA\Property(property="Meter_Devider", type="integer", example=0),
     *                              @OA\Property(property="Enable", type="number", example=0),
     *                              @OA\Property(property="Max_TrxVolume", type="number", example=99999),
     *                              @OA\Property(property="Min_TrxVolume", type="number", example=0.1),
     *                              @OA\Property(property="Max_TrxAmount", type="number", example=9999999),
     *                              @OA\Property(
     *                                   property="Nozzle",
     *                                   type="array",
     *                                   @OA\Items(
     *                                       title="Nozzle",
     *                                       type="object",
     *                                       @OA\Property(property="Nozzle_No", type="integer", example=1),
     *                                       @OA\Property(property="Physical_Id", type="integer", example=1),
     *                                       @OA\Property(property="Product_No", type="integer", example=1),
     *                                       @OA\Property(property="Tank_No", type="integer", example=1),   
     *                                   ),
     *                              ),
     *                           ),
     *                     ),
     *                 )
     *          )
     *      )
     * )
     */

     // Get all Dispenser, Pump and Nozzle Data
    function getdudetail($rocode)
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
                $dispenser = $this->duListRepo->FindByArgument($data, $isfound);
                if (count($dispenser) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, [], 'Invalid Dispenser No or Dispenser not found'), 442);
                }
                $finalduArray = [];
                $finalpumpArray = [];
                $finalnozzleArray = [];
                for ($i = 0; $i < count($dispenser); $i++) {
                    $duArray = $dispenser[$i];
                    $finalduArray[] = [
                        'DU_No' => $duArray['DU_No'],
                        'DU_Make' => $duArray['DU_Make'],
                        'Module_Address' => $duArray['Module_Address'],
                        'Model_No' => $duArray['Model_No'],
                        'DU_Serial_No' => $duArray['DU_Serial_No'],
                        'OnWire' => $duArray['OnWire']
                    ];

                    $finddata = [
                        'Sid' => $site['id'],
                        'DU_No' => $duArray['DU_No']
                    ];
                    $pump = $this->pumpListRepo->FindByArgument($finddata, $isfound);
                    if (!$isfound) {
                        return response($this->GenerateResponse(442, [], 'GetPumpStatus: DU No ' . $duArray['DU_No'] . ' find failed in pump list'), 442);
                    } elseif (count($pump) == 0 && $isfound) {
                        return response($this->GenerateResponse(442, [], 'GetPumpStatus: DU No ' . $duArray['DU_No'] . ' missing in pump list'), 442);
                    }
                    for ($j = 0; $j < count($pump); $j++) {
                        $pumpArray = $pump[$j];
                        $finalpumpArray[$j] = [
                            'Pump_No' => $pumpArray['Pump_No'],
                            'Pump_Type' => $pumpArray['Pump_Type'],
                            'Phy_Add' => $pumpArray['Phy_Add'],
                            'Loop_Id' => $pumpArray['Loop_Id'],
                            'Phy_Opt_Add' => $pumpArray['Phy_Opt_Add'],
                            'Price_Devider' => $pumpArray['Price_Devider'],
                            'Amount_Devider' => $pumpArray['Amount_Devider'],
                            'Volume_Devider' => $pumpArray['Volume_Devider'],
                            'Meter_Devider' => $pumpArray['Meter_Devider'],
                            'Enable' => $pumpArray['Enable'],
                            'Max_TrxVolume' => $pumpArray['Max_TrxVolume'],
                            'Min_TrxVolume' => $pumpArray['Min_TrxVolume'],
                            'Max_TrxAmount' => $pumpArray['Max_TrxAmount']
                        ];

                        $finddata = [
                            'Sid' => $site['id'],
                            'Pump_No' => $pumpArray['Pump_No']
                        ];
                        $nozzle = $this->nozzleListRepo->FindByArgument($finddata, $isfound);
                        if (!$isfound) {
                            return response($this->GenerateResponse(442, [], 'GetNozzleStatus: Pump No ' . $pumpArray['Pump_No'] . ' find failed in nozzle list'), 442);
                        } elseif (count($pump) == 0 && $isfound) {
                            return response($this->GenerateResponse(442, [], 'GetNozzleStatus: Pump No ' . $pumpArray['Pump_No'] . ' missing in nozzle list'), 442);
                        }
                        for ($k = 0; $k < count($nozzle); $k++) {
                            $nozzleArray = $nozzle[$k];
                            $finalnozzleArray[$k] = [
                                'Nozzle_No' => $nozzleArray['Nozzle_No'],
                                'Physical_Id' => $nozzleArray['Physical_Id'],
                                'Product_No' => $nozzleArray['Product_No'],
                                'Tank_No' => $nozzleArray['Tank_No']
                            ];
                            $finalpumpArray[$j]['Nozzle'] = $finalnozzleArray; 
                        }
                        $finalduArray[$i]['Pump'] = $finalpumpArray;
                    }
                }
                return response($this->GenerateResponse(200, $finalduArray, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
