<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Http\Controllers\Controller;
use App\ORM_Model\DayEnd\Methods\DayEndInterface;
use App\ORM_Model\MeterData\Methods\MeterDataInterface;
use App\ORM_Model\ShiftEnd\Methods\ShiftEndInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\ShiftInventory\Methods\ShiftInventoryInterface;
use App\ORM_Model\ShiftTotalizer\Methods\ShiftTotInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\StockData\Methods\StockDataInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;


class DayShiftController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $dayendRepo;
    private $meterDataRepo;
    private $stockdataRepo;
    private $shiftendRepo;
    private $shifttotRepo;
    private $shiftinventoryRepo;
    private $shiftEndManualRepo;
    private $tankListRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        DayEndInterface $dayEndInterface,
        MeterDataInterface $meterDataInterface,
        StockDataInterface $stockDataInterface,
        ShiftEndInterface $shiftEndInterface,
        ShiftTotInterface $shiftTotInterface,
        ShiftInventoryInterface $shiftInventoryInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        TankListInterface $tankListInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->dayendRepo = $dayEndInterface;
        $this->meterDataRepo = $meterDataInterface;
        $this->stockdataRepo = $stockDataInterface;
        $this->shiftendRepo = $shiftEndInterface;
        $this->shifttotRepo = $shiftTotInterface;
        $this->shiftinventoryRepo = $shiftInventoryInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->tankListRepo = $tankListInterface;
    }

    /**
     * Store DayEnd Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-dayend/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeRODayend", 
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
     *                     title="Dayend",
     *                     type="object",
     *                     @OA\Property(property="Day_Id", type="integer", example=1),
     *                     @OA\Property(property="Day_Type", type="string", example="CLOSE"),
     *                     @OA\Property(property="Open_Time", type="string", example="2022-03-28 06:00:00"),
     *                     @OA\Property(property="Close_Time", type="string", example="2022-03-28 23:59:59"),
     *                     @OA\Property(
     *                         property="DayendTotalizer",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DayendTotalizer",
     *                              type="object",
     *                              @OA\Property(property="DU_No", type="integer", example=1),
     *                              @OA\Property(property="Pump_No", type="integer", example=1),
     *                              @OA\Property(property="Nozzle_No", type="integer", example=1),
     *                              @OA\Property(property="Start_Totalizer", type="number", example=0),	 
     *                              @OA\Property(property="End_Totalizer", type="number", example=0),	 
     *                              @OA\Property(property="Is_StartTOT_Valid", type="integer", example=0),	 
     *                              @OA\Property(property="Is_EndTOT_Valid", type="integer", example=0)
     *                           ),
     *                     ),
     *                     @OA\Property(
     *                         property="DayendInventory",
     *                         type="array",
     *                         @OA\Items(
     *                              title="DayendInventory",
     *                              type="object",
     *                              @OA\Property(property="Tank_No", type="integer", example=1),
     *                              @OA\Property(property="Ini_Volume", type="number", example=1),
     *                              @OA\Property(property="Ini_TCVolume", type="number", example=1),
     *                              @OA\Property(property="Ini_Height", type="number", example=0),	 
     *                              @OA\Property(property="Ini_Ullage", type="number", example=0),	 
     *                              @OA\Property(property="Ini_WaterVolume", type="number", example=0),	 
     *                              @OA\Property(property="Ini_WaterHeight", type="number", example=0),
     *                              @OA\Property(property="Ini_Temperature", type="number", example=0),
     *                              @OA\Property(property="Is_Ini_Density_Valid", type="number", example=0),
     *                              @OA\Property(property="Ini_Density", type="number", example=0),
     *                              @OA\Property(property="Ini_DensityAT15", type="number", example=0),
     *                              @OA\Property(property="Is_Ini_Data_Valid", type="number", example=0),
     *                              @OA\Property(property="Ini_Final_Volume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_TCVolume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Height", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Ullage", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_WaterHeight", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_WaterVolume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Temperature", type="number", example=0), 
     *                              @OA\Property(property="Is_Ini_Final_DensityValid", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Density", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_DensityAT15", type="number", example=0), 
     *                              @OA\Property(property="Ini_Is_Final_DataValid", type="number", example=0), 
     *                        ),
     *                    ),
     *             ),
     *         ),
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


    //**Dayend Data  */
    public function storedaydata(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $data = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $code = 200;
                $message = '';
                $DayEndList = $data;
                $DayEndList['Sid'] = $site['id'];
                $DayEndList['RO_Code'] = $rocode;
                $DayEndList['ReceivedDate'] = date('Y-m-d H:i:s');
                $type = 0;
                if (array_key_exists('Day_Type', $DayEndList)) {
                    if ($DayEndList['Day_Type'] == "CLOSE") {
                        $type = 1;
                    } else {
                        $type = 0;
                    }
                }
                $DayEndList['Status'] = $type;
                $findby = [
                    'Sid' => $site['id'],
                    'Day_Id' => $DayEndList['Day_Id']
                ];
                $dayend = $this->dayendRepo->FindFirstByArgument($findby, $isfound);
                if (!$isfound) {
                    $code = 500;
                    $message = 'storedaydata:Day Id ' . $DayEndList['Day_Id'] . 'Day Data Find Failed';
                } elseif (count($dayend) > 0 && $isfound) {
                    //update dayend details
                    $update = $this->dayendRepo->Update($dayend['id'], $DayEndList, $issaved, $wantreturn);
                    if (!$issaved) {
                        $code = 501;
                        $message = 'storedaydata:Day Id ' . $DayEndList['Day_Id'] . 'Day Data Update Failed';
                    }
                } else {
                    //save dayend details
                    $save = $this->dayendRepo->Save($DayEndList, $issaved, $wantreturn);
                    if ($save === null && !$issaved || !$issaved) {
                        $code = 501;
                        $message = 'storedaydata:Day Id ' . $DayEndList['Day_Id'] . 'Day Data Save Failed';
                    }
                }
                if ($code == 200) {
                    //**Day Totalizer */
                    $params = $data['DayendTotalizer'];
                    for ($i = 0; $i < count($params); $i++) {
                        $code = 200;
                        $totdata = $params[$i];
                        $totdata['Sid'] = $site['id'];
                        $totdata['RO_Code'] = $rocode;
                        $totdata['Day_Id'] = $DayEndList['Day_Id'];
                        $findby = [
                            'Sid' => $site['id'],
                            'Record_Id' => $totdata['Day_Id'],
                            'DU_No' => $totdata['DU_No'],
                            'Pump_No' => $totdata['Pump_No'],
                            'Nozzle_No' => $totdata['Nozzle_No'],
                        ];
                        $daytot = $this->meterDataRepo->FindFirstByArgument($findby, $isfound);
                        if (!$isfound) {
                            $code = 500;
                            $message = 'storedaydata:Day Id ' . $totdata['Day_Id'] . ' Day Totalizer Find Failed';
                            break;
                        } elseif (count($daytot) > 0 && $this->issuccess) {
                            //update day tot details                          
                        } else {
                            //save day tot details
                            $save = $this->meterDataRepo->Save($totdata, $issaved, $wantreturn);
                            if (!$issaved) {
                                $code = 501;
                                $message = 'storedaydata:Day Id ' . $totdata['Day_Id'] . 'Day Totalizer Save Failed';
                                break;
                            }
                        }
                    }
                    if ($code == 200) {
                        //**Day inventory */
                        $params = $data['DayendInventory'];
                        for ($i = 0; $i < count($params); $i++) {
                            $code = 200;
                            $invdata = $params[$i];
                            $invdata['Sid'] = $site['id'];
                            $invdata['RO_Code'] = $rocode;
                            $invdata['Day_Id'] = $DayEndList['Day_Id'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Record_Id' => $invdata['Day_Id'],
                                'Tank_No' => $invdata['Tank_No']
                            ];
                            $dayinventory = $this->stockdataRepo->FindFirstByArgument($findby, $isfound);
                            if (!$isfound) {
                                $code = 500;
                                $message = 'storedaydata:Day Id ' . $invdata['Day_Id'] . 'Day Inventory Find Failed';
                                break;
                            } elseif (count($dayinventory) > 0 && $this->issuccess) {
                                //update day inventory details                          
                            } else {
                                //save day inventory details
                                $save = $this->stockdataRepo->Save($invdata, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = 'storedaydata:Day Id ' . $invdata['Day_Id'] . 'Day Inventory Save Failed';
                                    break;
                                }
                            }
                        }
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                    if ($code == 200) {
                        return response($this->GenerateResponse(200, [], 'Day end data saved successfully'), 200);
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    /**
     * Store ShiftEnd Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-shiftend/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROShiftend", 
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
     *                     title="Shiftend",
     *                     type="object",
     *                     @OA\Property(property="Shift_Id", type="integer", example=1),
     *                     @OA\Property(property="Shift_Type", type="string", example="CLOSE"),
     *                     @OA\Property(property="Open_Time", type="string", example="2022-03-28 06:00:00"),
     *                     @OA\Property(property="Close_Time", type="string", example="2022-03-28 23:59:59"),
     *                     @OA\Property(
     *                         property="ShiftendTotalizer",
     *                         type="array",
     *                         @OA\Items(
     *                              title="ShiftendTotalizer",
     *                              type="object",
     *                              @OA\Property(property="DU_No", type="integer", example=1),
     *                              @OA\Property(property="Pump_No", type="integer", example=1),
     *                              @OA\Property(property="Nozzle_No", type="integer", example=1),
     *                              @OA\Property(property="Start_Totalizer", type="number", example=0),	 
     *                              @OA\Property(property="End_Totalizer", type="number", example=0),	 
     *                              @OA\Property(property="Is_StartTOT_Valid", type="integer", example=0),	 
     *                              @OA\Property(property="Is_EndTOT_Valid", type="integer", example=0)
     *                           ),
     *                     ),
     *                     @OA\Property(
     *                         property="ShiftendInventory",
     *                         type="array",
     *                         @OA\Items(
     *                              title="ShiftendInventory",
     *                              type="object",
     *                              @OA\Property(property="Tank_No", type="integer", example=1),
     *                              @OA\Property(property="Ini_Volume", type="number", example=1),
     *                              @OA\Property(property="Ini_TCVolume", type="number", example=1),
     *                              @OA\Property(property="Ini_Height", type="number", example=0),	 
     *                              @OA\Property(property="Ini_Ullage", type="number", example=0),	 
     *                              @OA\Property(property="Ini_WaterVolume", type="number", example=0),	 
     *                              @OA\Property(property="Ini_WaterHeight", type="number", example=0),
     *                              @OA\Property(property="Ini_Temperature", type="number", example=0),
     *                              @OA\Property(property="Is_Ini_Density_Valid", type="number", example=0),
     *                              @OA\Property(property="Ini_Density", type="number", example=0),
     *                              @OA\Property(property="Ini_DensityAT15", type="number", example=0),
     *                              @OA\Property(property="Is_Ini_Data_Valid", type="number", example=0),
     *                              @OA\Property(property="Ini_Final_Volume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_TCVolume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Height", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Ullage", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_WaterHeight", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_WaterVolume", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Temperature", type="number", example=0), 
     *                              @OA\Property(property="Is_Ini_Final_DensityValid", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_Density", type="number", example=0), 
     *                              @OA\Property(property="Ini_Final_DensityAT15", type="number", example=0), 
     *                              @OA\Property(property="Ini_Is_Final_DataValid", type="number", example=0), 
     *                        ),
     *                    ),
     *             ),
     *         ),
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

    //**Shiftend Data  */
    // Not working
    public function storeshiftdataold(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $data = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $code = 200;
                $message = '';
                $ShiftEndList = $data;
                $ShiftEndList['Sid'] = $site['id'];
                $ShiftEndList['RO_Code'] = $rocode;
                $ShiftEndList['ReceivedDate'] = date('Y-m-d H:i:s');
                $type = 0;
                if (array_key_exists('Shift_Type', $ShiftEndList)) {
                    if ($ShiftEndList['Shift_Type'] == "CLOSE") {
                        $type = 1;
                    } else {
                        $type = 0;
                    }
                }
                //Fcc Side shift end api save on shiftend manual table
                $NewShiftData = [
                    'Sid' => $ShiftEndList['Sid'],
                    'Site_Id' => $ShiftEndList['RO_Code'],
                    'Shift_Id' => $ShiftEndList['Shift_Id'], //Add (+ 1) For Generate New Shift
                    'Shift_No' => $ShiftEndList['Shift_No'],
                    'Open_Time' =>  $ShiftEndList['Open_Time'], //$params['Close_Time'],
                    'Close_Time' =>  $ShiftEndList['Close_Time'],
                    'Status' => $type,
                    'Pump_Json' => json_encode($data['ShiftendTotalizer']), //Add new Pump json with new shift
                    'Tank_Json' => json_encode($data['ShiftendInventory']), //Add new Tank json with new shift
                    'Create_By' => 'API',
                    'Create_Date' => date('Y-m-d H:i:s'),
                ];
                $saveNewShift = $this->shiftEndManualRepo->Save($NewShiftData, $issaved, $wantreturn);

                $ShiftEndList['Status'] = $type;
                $findby = [
                    'Sid' => $site['id'],
                    'Shift_Id' => $ShiftEndList['Shift_Id']
                ];
                $shiftend = $this->shiftendRepo->FindFirstByArgument($findby, $isfound);
                if (!$isfound) {
                    $code = 500;
                    $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . ' Shift Data Find Failed';
                } elseif (count($shiftend) > 0 && $isfound) {
                    //update shiftend details
                    $update = $this->shiftendRepo->Update($shiftend['id'], $ShiftEndList, $issaved, $wantreturn);
                    if (!$issaved) {
                        $code = 501;
                        $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . ' Shift Data Update Failed';
                    }
                } else {
                    //save shiftend details
                    $save = $this->shiftendRepo->Save($ShiftEndList, $issaved, $wantreturn);
                    if ($save === null && !$issaved || !$issaved) {
                        $code = 501;
                        $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . 'Shift Data Save Failed';
                    }
                }
                if ($code == 200) {
                    //**Shift Totalizer */
                    $params = $data['ShiftendTotalizer'];
                    for ($i = 0; $i < count($params); $i++) {
                        $code = 200;
                        $totdata = $params[$i];
                        $totdata['Sid'] = $site['id'];
                        $totdata['RO_Code'] = $rocode;
                        $totdata['Shift_Id'] = $ShiftEndList['Shift_Id'];
                        $findby = [
                            'Sid' => $site['id'],
                            'Record_Id' => $totdata['Shift_Id'],
                            'DU_No' => $totdata['DU_No'],
                            'Pump_No' => $totdata['Pump_No'],
                            'Nozzle_No' => $totdata['Nozzle_No'],
                        ];
                        $shifttot = $this->shifttotRepo->FindFirstByArgument($findby, $isfound);
                        if (!$isfound) {
                            $code = 500;
                            $message = 'storeshiftdata:Shift Id ' . $totdata['Shift_Id'] . ' Shift Totalizer Find Failed';
                            break;
                        } elseif (count($shifttot) > 0 && $this->issuccess) {
                            //update shift tot details                          
                        } else {
                            //save shift tot details
                            $save = $this->shifttotRepo->Save($totdata, $issaved, $wantreturn);
                            if (!$issaved) {
                                $code = 501;
                                $message = 'storeshiftdata:Shift Id ' . $totdata['Shift_Id'] . ' Shift Totalizer Save Failed';
                                break;
                            }
                        }
                    }
                    if ($code == 200) {
                        //**Shift inventory */
                        $params = $data['ShiftendInventory'];
                        for ($i = 0; $i < count($params); $i++) {
                            $code = 200;
                            $invdata = $params[$i];
                            $invdata['Sid'] = $site['id'];
                            $invdata['RO_Code'] = $rocode;
                            $invdata['Shift_Id'] = $ShiftEndList['Shift_Id'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Record_Id' => $invdata['Shift_Id'],
                                'Tank_No' => $invdata['Tank_No']
                            ];
                            $shiftinventory = $this->shiftinventoryRepo->FindFirstByArgument($findby, $isfound);
                            if (!$isfound) {
                                $code = 500;
                                $message = 'storeshiftdata:Shift Id ' . $invdata['Shift_Id'] . ' Shift Inventory Find Failed';
                                break;
                            } elseif (count($shiftinventory) > 0 && $this->issuccess) {
                                //update shift inventory details                          
                            } else {
                                //save shift inventory details
                                $save = $this->shiftinventoryRepo->Save($invdata, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = 'storeshiftdata:Shift Id ' . $invdata['Shift_Id'] . ' Shift Inventory Save Failed';
                                    break;
                                }
                            }
                        }
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                    if ($code == 200) {
                        return response($this->GenerateResponse(200, [], 'Shift end data saved successfully'), 200);
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }


          
                
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function storeshiftdata(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $issaved = true;
            $wantreturn = false;
            $data = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $code = 200;
                $message = '';
                $ShiftEndList = $data;
                $ShiftEndList['Sid'] = $site['id'];
                $ShiftEndList['RO_Code'] = $rocode;
                $ShiftEndList['ReceivedDate'] = date('Y-m-d H:i:s');
                $type = 0;
                if (array_key_exists('Shift_Type', $ShiftEndList)) {
                    if ($ShiftEndList['Shift_Type'] == "CLOSE") {
                        $type = 1;
                    } else {
                        $type = 0;
                    }
                }
                //Fcc Side shift end api save on shiftend manual table                
                //ADD PRODUCT NO AND NAME INTO TANK_JSON(01022025)(Drashti) form our side until FCC Side Developed Logic
                // add new logic in shiftinventory json which is be like := if end vol found zero then put initial_vol(start_vol) in place of 0(zero)
                // same as it is in initial(start)vol and endvol. (Gaurav)(03032025)
                if (isset($data['ShiftendInventory'])) {
                    for ($a = 0; $a < count($data['ShiftendInventory']); $a++) {
                        $TankInventory = $data['ShiftendInventory'][$a];
                        $tankno = $TankInventory['Tank_No'];
                        $isfound = true;
                        $data_product = [
                            'Sid' => $site['id'],
                            'Tank_No' => $tankno
                        ];
                        $product = $this->tankListRepo->FindProductByTankNo($data_product, $isfound);
                        if (count($product) > 0) {
                            if (isset($product[0]['Product_No']) && isset($product[0]['Product_Name'])) {
                                $data['ShiftendInventory'][$a]['Product_No'] = $product[0]['Product_No'];
                                $data['ShiftendInventory'][$a]['Product_Name'] = $product[0]['Product_Name'];
                            }
                        }
                        // ********************************************************************************************                        
                        // if start_vol(Ini_Volume) found zero then put end vol(Ini_Final_Volume) value in place of 0(zero)
                        if ($TankInventory['Ini_Volume'] === 0) {
                            $data['ShiftendInventory'][$a]['Ini_Volume'] = $TankInventory['Ini_Final_Volume']; //Replace new value
                        }
                        // if end vol(Ini_Final_Volume) found zero then put start_vol(Ini_Volume) value in place of 0(zero)
                        if ($TankInventory['Ini_Final_Volume'] === 0) {
                            $data['ShiftendInventory'][$a]['Ini_Final_Volume'] = $TankInventory['Ini_Volume']; //Replace new value
                        }
                        // ***********************************************************************************************
                    }
                }
                $NewShiftData = [
                    'Sid' => $ShiftEndList['Sid'],
                    'Site_Id' => $ShiftEndList['RO_Code'],
                    'Shift_Id' => $ShiftEndList['Shift_Id'],
                    'Shift_No' => isset($ShiftEndList['Shift_No']) ? $ShiftEndList['Shift_No'] : '1',
                    // 'Shift_No' => $Final_ShiftNo,
                    'Open_Time' =>  $ShiftEndList['Open_Time'], //$params['Close_Time'],
                    'Close_Time' =>  $ShiftEndList['Close_Time'],
                    'Status' => $type,
                    'Pump_Json' => json_encode($data['ShiftendTotalizer']), //Add new Pump json with new shift
                    'Tank_Json' => json_encode($data['ShiftendInventory']), //Add new Tank json with new shift
                    'Create_By' => 'API',
                    'Create_Date' => date('Y-m-d H:i:s'),
                ];
                $saveNewShift = $this->shiftEndManualRepo->Save($NewShiftData, $issaved, $wantreturn);

                $ShiftEndList['Status'] = $type;
                $findby = [
                    'Sid' => $site['id'],
                    'Shift_Id' => $ShiftEndList['Shift_Id']
                ];
                $shiftend = $this->shiftendRepo->FindFirstByArgument($findby, $isfound);
                if (!$isfound) {
                    $code = 500;
                    $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . ' Shift Data Find Failed';
                } elseif (count($shiftend) > 0 && $isfound) {
                    //update shiftend details
                    $update = $this->shiftendRepo->Update($shiftend['id'], $ShiftEndList, $issaved, $wantreturn);
                    if (!$issaved) {
                        $code = 501;
                        $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . ' Shift Data Update Failed';
                    }
                } else {
                    //save shiftend details
                    $save = $this->shiftendRepo->Save($ShiftEndList, $issaved, $wantreturn);
                    if ($save === null && !$issaved || !$issaved) {
                        $code = 501;
                        $message = 'storeshiftdata:Shift Id ' . $ShiftEndList['Shift_Id'] . 'Shift Data Save Failed';
                    }
                }
                if ($code == 200) {
                    //**Shift Totalizer */
                    $params = $data['ShiftendTotalizer'];
                    for ($i = 0; $i < count($params); $i++) {
                        $code = 200;
                        $totdata = $params[$i];
                        $totdata['Sid'] = $site['id'];
                        $totdata['RO_Code'] = $rocode;
                        $totdata['Shift_Id'] = $ShiftEndList['Shift_Id'];
                        $findby = [
                            'Sid' => $site['id'],
                            'Record_Id' => $totdata['Shift_Id'],
                            'DU_No' => $totdata['DU_No'],
                            'Pump_No' => $totdata['Pump_No'],
                            'Nozzle_No' => $totdata['Nozzle_No'],
                        ];
                        $shifttot = $this->shifttotRepo->FindFirstByArgument($findby, $isfound);
                        if (!$isfound) {
                            $code = 500;
                            $message = 'storeshiftdata:Shift Id ' . $totdata['Shift_Id'] . ' Shift Totalizer Find Failed';
                            break;
                        } elseif (count($shifttot) > 0 && $this->issuccess) {
                            //update shift tot details                          
                        } else {
                            //save shift tot details
                            $save = $this->shifttotRepo->Save($totdata, $issaved, $wantreturn);
                            if (!$issaved) {
                                $code = 501;
                                $message = 'storeshiftdata:Shift Id ' . $totdata['Shift_Id'] . ' Shift Totalizer Save Failed';
                                break;
                            }
                        }
                    }
                    if ($code == 200) {
                        //**Shift inventory */
                        $params = $data['ShiftendInventory'];
                        for ($i = 0; $i < count($params); $i++) {
                            $code = 200;
                            $invdata = $params[$i];
                            $invdata['Sid'] = $site['id'];
                            $invdata['RO_Code'] = $rocode;
                            $invdata['Shift_Id'] = $ShiftEndList['Shift_Id'];
                            $findby = [
                                'Sid' => $site['id'],
                                'Record_Id' => $invdata['Shift_Id'],
                                'Tank_No' => $invdata['Tank_No']
                            ];
                            $shiftinventory = $this->shiftinventoryRepo->FindFirstByArgument($findby, $isfound);
                            if (!$isfound) {
                                $code = 500;
                                $message = 'storeshiftdata:Shift Id ' . $invdata['Shift_Id'] . ' Shift Inventory Find Failed';
                                break;
                            } elseif (count($shiftinventory) > 0 && $this->issuccess) {
                                //update shift inventory details                          
                            } else {
                                //save shift inventory details
                                $save = $this->shiftinventoryRepo->Save($invdata, $issaved, $wantreturn);
                                if (!$issaved) {
                                    $code = 501;
                                    $message = 'storeshiftdata:Shift Id ' . $invdata['Shift_Id'] . ' Shift Inventory Save Failed';
                                    break;
                                }
                            }
                        }
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                    if ($code == 200) {
                        return response($this->GenerateResponse(200, [], 'Shift end data saved successfully'), 200);
                    } else {
                        return response($this->GenerateResponse($code, [], $message), $code);
                    }
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
