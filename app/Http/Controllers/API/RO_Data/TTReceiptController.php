<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Helper\DateTimeHelper;
use App\Helper\ImageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\DeliveryRequest;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\DecanmasterData\Methods\DecanmasterDataInterface;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ShiftDataList\Methods\ShiftDataListInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class TTReceiptController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $deliveryRepo;
    private $invoiceDataRepo;
    private $shiftDataListRepo;
    private $productListRepo;
    private $decanmasterDataRepo;
    private $deliveryDataManualRepo;
    private $auditTrailsRepo;
    private $tankListRepo;
    private $siteAccessRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        DeliveryDataInterface $deliveryDataInterface,
        InvoiceDataInterface $invoiceDataInterface,
        ShiftDataListInterface $shiftDataListInterface,
        ProductListInterface $productListInterface,
        DecanmasterDataInterface $decanmasterDataInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        AuditTrailsInterface $auditTrailsInterface,
        TankListInterface $tankListInterface,
        SiteAccessInterface $siteAccessInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->deliveryRepo = $deliveryDataInterface;
        $this->invoiceDataRepo = $invoiceDataInterface;
        $this->shiftDataListRepo = $shiftDataListInterface;
        $this->productListRepo = $productListInterface;
        $this->decanmasterDataRepo = $decanmasterDataInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->tankListRepo = $tankListInterface;
        $this->siteAccessRepo = $siteAccessInterface;
    }

    /**
     * Store Delivery Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-delivery-data/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeRODelivery", 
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
     *                   title="Delivery",   
     *                   type="object",
     *                   @OA\Property(
     *                       property="Delivery_Id",
     *                       type="integer",
     *                       example=1
     *                   ),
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
     *                       property="Product_SAP_Code",
     *                       type="string",
     *                       example="1683000"
     *                   ),
     *                   @OA\Property(
     *                       property="Start_Time",
     *                       type="string",
     *                       example="2022-01-29 19:11:39"
     *                   ),
     *                   @OA\Property(
     *                       property="End_Time",
     *                       type="string",
     *                       example="2022-01-29 19:39:26"
     *                   ),
     *                   @OA\Property(
     *                       property="Sys_Gen_Time",
     *                       type="string",
     *                       example="2022-01-29 19:39:26"
     *                   ),
     *                   @OA\Property(
     *                       property="Start_Volume",
     *                       type="number",
     *                       example=500
     *                   ),	 
     *                   @OA\Property(
     *                       property="End_Volume",
     *                       type="number",
     *                       example=2500
     *                   ),	
     *                   @OA\Property(
     *                       property="Start_Tc_Volume",
     *                       type="number",
     *                       example=0
     *                   ),	
     *                   @OA\Property(
     *                       property="End_Tc_Volume",
     *                       type="number",
     *                       example=0
     *                   ),	
     *                   @OA\Property(
     *                       property="Start_Height",
     *                       type="number",
     *                       example=651.4
     *                   ),	
     *                   @OA\Property(
     *                       property="End_Height",
     *                       type="number",
     *                       example=940.2
     *                   ),	
     *                   @OA\Property(
     *                       property="Start_Water_Vol",
     *                       type="number",
     *                       example=0
     *                   ),	
     *                   @OA\Property(
     *                       property="End_Water_Vol",
     *                       type="number",
     *                       example=0
     *                   ),	
     *                   @OA\Property(
     *                       property="Start_Temp",
     *                       type="number",
     *                       example=26.05
     *                   ),	 
     *                   @OA\Property(
     *                       property="End_Temp",
     *                       type="number",
     *                       example=25.60
     *                   ),	 
     *                   @OA\Property(
     *                       property="Net_Volume",
     *                       type="number",
     *                       example=2000
     *                   ),	 
     *                   @OA\Property(
     *                       property="Status",
     *                       type="integer",
     *                       example=0
     *                   ),	 
     *                   @OA\Property(
     *                       property="Invoice_No",
     *                       type="string",
     *                       example="20025888-RI-11775"
     *                   ),	 
     *                   @OA\Property(
     *                       property="Invoice_Date",
     *                       type="string",
     *                       example="2022-01-29 19:39:26"
     *                   ),	 
     *                   @OA\Property(
     *                       property="Invoice_Qty",
     *                       type="number",
     *                       example=2000
     *                   ),	 
     *                   @OA\Property(
     *                       property="Invoice_Density",
     *                       type="integer",
     *                       example=0
     *                   ),	 
     *                   @OA\Property(
     *                       property="Location_Name",
     *                       type="string",
     *                       example="Vadodara"
     *                   ),	 
     *                   @OA\Property(
     *                       property="Transaporter_Code",
     *                       type="string",
     *                       example="28138697"
     *                   ),
     *                   @OA\Property(
     *                       property="Transaporter_Name",
     *                       type="string",
     *                       example="CITY SERVICE STATION"
     *                   ),
     *                   @OA\Property(
     *                       property="Truck_No",
     *                       type="string",
     *                       example="GJ06PT9449"
     *                   ),
     *                   @OA\Property(
     *                       property="Compartment_Nos",
     *                       type="string",
     *                       example="1"
     *                   ),
     *                   @OA\Property(
     *                       property="Manual_Density",
     *                       type="number",
     *                       example=0
     *                   ),
     *                   @OA\Property(
     *                       property="Manual_Qty",
     *                       type="number",
     *                       example=15900
     *                   ),
     *                   @OA\Property(
     *                       property="SummaryDate",
     *                       type="string",
     *                       example="2022-01-29 19:39:26"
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

    function storedelivery(DeliveryRequest $request, $rocode)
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
                        'Delivery_Id' => $data['Delivery_Id']
                    ];
                    $result = $this->deliveryRepo->FindFirstByArgument($finddata, $isfound);

                    //ADD ACTUAL PRODUCT NO IN DELIVERY_DATA AND DELIVERYDATA_MANUAL TABLE (04022025)(GAURAV)
                    if (isset($data['Product_No'])) {
                        $tankno = $data['Tank_No'];
                        $isfound = true;
                        $data_product = [
                            'Sid' => $site['id'],
                            'Tank_No' => $tankno
                        ];
                        $product = $this->tankListRepo->FindProductByTankNo($data_product, $isfound);
                        if (count($product) > 0) {
                            if (isset($product[0]['Product_No']) && isset($product[0]['Product_Name'])) {
                                $data['Product_No'] = $product[0]['Product_No'];
                            }
                        }
                    }

                    if (!$isfound) {
                        $code = 442;
                        $message = 'Delivery Id ' . $data['Delivery_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Delivery
                        $update = $this->deliveryRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Delivery id : " .  $data['Delivery_Id'] . " Delivery update failed";
                            break;
                        } else {
                            $result2 = $this->deliveryDataManualRepo->FindFirstByArgument($finddata, $isfound);
                            $data["Go_Status"] = 1;
                            if (count($result2) > 0 && $isfound) {
                                //update
                                $update = $this->deliveryDataManualRepo->Update($result2['id'], $data, $issaved, $wantreturn);
                            } else {
                                $save = $this->deliveryDataManualRepo->Save($data, $issaved, $wantreturn);
                            }
                        }
                        $message = "Delivery Updated Successfully";
                    } else {
                        //save Delivery
                        $save = $this->deliveryRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Delivery";
                            break;
                        } else {
                            $result2 = $this->deliveryDataManualRepo->FindFirstByArgument($finddata, $isfound);
                            $data["Go_Status"] = 1;
                            if (count($result2) > 0 && $isfound) {
                                //update
                                $update = $this->deliveryDataManualRepo->Update($result2['id'], $data, $issaved, $wantreturn);
                            } else {
                                $save = $this->deliveryDataManualRepo->Save($data, $issaved, $wantreturn);
                            }
                        }
                        $message = "Delivery Saved Successfully";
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


    function getinvoicedata($rocode)
    {
        try {
            $isfound = true;
            $invoicedata = $this->invoiceDataRepo->FindInvoiceByRocode($rocode, $isfound);

            if (count($invoicedata) == 0) {
                return response($this->GenerateResponse(442, [], 'Data not found'), 442);
            }
            return response($this->GenerateResponse(200, $invoicedata, '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    function updateinvoicedata(Request $request)
    {
        //payload for api
        // [
        //     {
        //         "Site_Id":"KP09",
        //         "Invoice_No":"111"
        //     },
        //     {
        //         "Site_Id": "KP09",
        //         "Invoice_No":"11111"
        //     }
        // ]
        try {
           
            $redis = Redis::connection();
            if ($redis->ping()) {
                echo "Connected to Redis!";
            }
            // $redisput = Redis::set('KARAN_KP01', "{\n  \"updatedDate\": \"2024-09-05T10:07:58.903955+05:30\",\n  \"dispensers\": [\n    {\n      \"duNo\": 1,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 1,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 675.5,\n          \"volume\": 8.46,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 322699.74\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 68418.19\n            }\n          ]\n        },\n        {\n          \"pumpNo\": 2,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 405.6,\n          \"volume\": 5.08,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 148261.94\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 40550.89\n            }\n          ]\n        }\n      ]\n    },\n    {\n      \"duNo\": 2,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 3,\n          \"pumpSt\": 5,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 0.0,\n          \"amount\": 0.0,\n          \"volume\": 0.0,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 0.0\n            }\n          ]\n        }\n      ]\n    }\n  ],\n  \"tanks\": [\n    {\n      \"tankNo\": 1,\n      \"status\": 0,\n      \"netVolume\": 0.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 0.0,\n      \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 2,\n      \"status\": 0,\n      \"netVolume\": 0.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 0.0,\n      \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 3,\n      \"status\": 0,\n      \"netVolume\": 0.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 0.0,\n      \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    }\n  ]\n}");
            $rocode = 'KP14';
            $redis = Redis::get($rocode);
            // Log::alert($redis);
            $obj = json_decode($redis);

            // $ping = Redis::connection()->ping();
            // if ($ping === 'PONG') {
            //     echo 'Redis is connected';
            // }
            // $redis = Redis::get('FetchFccData');
            $params = $request->except('_method', '_token');
            $issaved = true;
            $code = 200;
           
            $update = $this->invoiceDataRepo->UpdateInvoiceData($params, $issaved);

            // if array comes on req
            // $update = $this->invoiceDataRepo->UpdateInvoiceData($params[0], $issaved);

            if ($update == true) {
                $code = 200;
            } else {
                $code = 501;
            }
            //for multiple payload
            // for ($i = 0; $i < count($params); $i++) {
            //     $params[$i]['FCC_Ack'] = 1;
            //     $update = $this->invoiceDataRepo->UpdateInvoiceData($params[$i], $issaved);
            //     if ($update == true) {
            //         $code = 200;
            //     } else {
            //         $code = 501;
            //         break;
            //     }
            // }

            if ($code == 200) {
                $message = "Invoice Updated Sucessfully !";
                return response($this->GenerateResponse(200, [], $message), 200);
            } else {
                $message = "Model Exception : " . __METHOD__ . " exception saving Invoice";
                return response($this->GenerateResponse($code, [], $message), $code);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    // //for testing api from FCC side
    // function savedsmsalesdata(Request $request, $rocode)
    // {
    //     try {
    //         $params = $request->except('_method', '_token');
    //         $issaved = true;
    //         $code = 200;
    //         foreach ($params as $index => $data) {
    //             if(isset($data['shiftid'])) {
    //                 $shiftid = $data['shiftid'];
    //             }
    //             if(isset($data['dsmdate'])) {
    //                 $dsmdate = $data['dsmdate'];
    //             }
    //             if (isset($data['card_slip_photo'])) {
    //                 $base64Image = $data['image'];
    //                 $imageData = base64_decode($base64Image);
    //                 // Generate a unique file name
    //                 $imageName = 'image_' . time() . '_' . $index . '.jpg';

    //                 // Save the image to the public/uploads directory
    //                 $imagePath = public_path('uploads/' . $imageName);
    //                 file_put_contents($imagePath, $imageData);

    //                 // Optionally, you can store the path in the database or process further
    //                 // $data['image_path'] = $imagePath;
    //             }
    //              if (isset($data['deposit_slip_photo'])) {
    //                 $base64Image = $data['image'];
    //                 // Decode the base64 image
    //                 $imageData = base64_decode($base64Image);
    //                 // Generate a unique file name
    //                 $imageName = 'image_' . time() . '_' . $index . '.jpg';

    //                 // Save the image to the public/uploads directory
    //                 $imagePath = public_path('uploads/' . $imageName);
    //                 file_put_contents($imagePath, $imageData);
    //                 // Optionally, you can store the path in the database or process further
    //                 // $data['image_path'] = $imagePath;
    //             }


    //         }


    //         if ($code == 200) {
    //             $message = "DSM Details Saved Sucessfully !";
    //             return response($this->GenerateResponse(200, [], $message), 200);
    //         } else {
    //             $message = "Model Exception : " . __METHOD__ . " exception saving DSM Details";
    //             return response($this->GenerateResponse($code, [], $message), $code);
    //         }
    //     } catch (Exception $e) {
    //         $this->WriteGeneralException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }



    //for testing api from FCC side
    function savedsmsalesdata(Request $request, $rocode)
    {
        try {
            $params = $request->except('_method', '_token');
            $issaved = true;
            $issuccess = true;
            $code = 200;
            $card_slip_photo = [];
            $deposit_slip_photo = [];
            $sitelist = $this->siteListRepo->FindByROCode($rocode, $issuccess);
            $Sid = $sitelist['id'];

            $uploaddsmDirectory = public_path('uploaddsm');
            // $uploaddsmDirectory = 'uploaddsm';

            if (!file_exists($uploaddsmDirectory)) {
                mkdir($uploaddsmDirectory, 0777, true);
            }
            foreach ($params as $index => $data) {
                if (isset($data['shiftid'])) {
                    $shiftid = $data['shiftid'];
                }
                if (isset($data['dsmdate'])) {
                    $dsmdate_dmy = $data['dsmdate'];
                    $dsmdate = date("Y-m-d", strtotime($dsmdate_dmy));
                }

                $baseDirectory = $uploaddsmDirectory . '/' . $rocode . '/' . $dsmdate;


                if (isset($data['card_slip_photo'])) {
                    if (!file_exists($baseDirectory . '/card_slip_photo')) {
                        mkdir($baseDirectory . '/card_slip_photo', 0777, true);
                    }
                    $imageData = base64_decode($data['card_slip_photo']);
                    $imageName = $dsmdate . '_' . $shiftid . '_card_' . uniqid() . '.png'; //uniqid is imp in case of multiple images 

                    $imagePath = $baseDirectory . '/card_slip_photo/' . $imageName;
                    file_put_contents($imagePath, $imageData);
                    $FoladerPath = "uploaddsm/{$rocode}/{$dsmdate}/card_slip_photo/{$imageName}";
                    $card_slip_photo[] = $FoladerPath;
                }
                if (isset($data['deposit_slip_photo'])) {
                    if (!file_exists($baseDirectory . '/deposit_slip_photo')) {
                        mkdir($baseDirectory . '/deposit_slip_photo', 0777, true);
                    }
                    $imageData = base64_decode($data['deposit_slip_photo']);
                    $imageName = $dsmdate . '_' . $shiftid . '_deposit_' . time() . '.png';
                    $imagePath = $baseDirectory . '/deposit_slip_photo/' . $imageName;
                    file_put_contents($imagePath, $imageData);
                    $FoladerPath = "uploaddsm/{$rocode}/{$dsmdate}/deposit_slip_photo/{$imageName}";
                    $deposit_slip_photo[] = $FoladerPath;
                }

                if (isset($data['User_Name'])) {
                    $try[] = $data;
                }
            }

            $wrappedJson = [
                'shiftdata_dsm' => $try,
                'image' => [
                    'card' => $card_slip_photo,
                    'deposit' => $deposit_slip_photo
                ]
            ];

            $json = json_encode($wrappedJson, JSON_PRETTY_PRINT);
            $data_1 = [];
            $data_1['Sid'] = $Sid;
            $data_1['Site_Id'] = $rocode;
            $data_1['Shift_Id'] = $shiftid;
            $data_1['Shift_Date'] = $dsmdate;
            $data_1['shiftjson'] = $json;
            $data_1['Created_By'] = "API";
            $data_1['Created_Date'] = date('Y-m-d H:i:s');

            $isreturn = true;
            $isfound = true;
            $dsmdata = [];
            $dsmdata['Site_Id'] = $rocode;
            $dsmdata['Shift_Id'] = $shiftid;
            $dsmdata['Shift_Date'] = $dsmdate;

            $prevdsmdata = $this->shiftDataListRepo->FindByArgument($dsmdata, $isfound);
            if (count($prevdsmdata) > 0) {
                $primarykey = $prevdsmdata[0]['id'];
                $updateshift = $this->shiftDataListRepo->Update($primarykey, $data_1, $issaved, $isreturn);
            } else {
                $saveshift = $this->shiftDataListRepo->Save($data_1, $issaved, $isreturn);
            }


            if ($code == 200 && $issaved != false) {
                $message = "DSM Details Saved Sucessfully !";
                return response($this->GenerateResponse($code, [], $message), $code);
            } else {
                $message = "Model Exception : " . __METHOD__ . " exception saving DSM Details";
                return response($this->GenerateResponse($code, [], $message), $code);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //get decantation data from redis Start
    function RediscurrentData(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');


            // last record

            // check if status is 0 so error  

            // $SiteStatus = $this->decanmasterDataRepo->FindByArgument($CheckSiteStatus, $isfound);

            // if (count($SiteStatus) > 0) {
            //     $message = 'First End Decantation After Start';
            //     return response($this->GenerateResponse(400, [], $message), 400);
            // }
            // End logic
            // $jsonData2 = '{"updatedDate":"2024-09-05T10:07:58.903955+05:30","dispensers":[{"duNo":1,"duSt":0,"pumps":[{"pumpNo":1,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":675.5,"volume":8.46,"nozzles":[{"nozNo":1,"totalizer":322699.74},{"nozNo":2,"totalizer":68418.19}]},{"pumpNo":2,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":405.6,"volume":5.08,"nozzles":[{"nozNo":1,"totalizer":148261.94},{"nozNo":2,"totalizer":40550.89}]}]},{"duNo":2,"duSt":0,"pumps":[{"pumpNo":3,"pumpSt":5,"rfidStatus":0,"activeNoz":0,"rate":0.0,"amount":0.0,"volume":0.0,"nozzles":[{"nozNo":1,"totalizer":0.0}]}]}],"tanks":[{"tankNo":1,"status":0,"netVolume":510.0,"grossVolume":0.0,"prodHeight":11.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":2,"status":0,"netVolume":1010.0,"grossVolume":0.0,"prodHeight":21.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":3,"status":0,"netVolume":2510.0,"grossVolume":0.0,"prodHeight":41.0,"productNo":2,"productName":"Diesel","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0}]}';
            $reddis = Redis::set('KARAN_' . $params['rocode'], "{\n  \"updatedDate\": \"2024-09-05T10:07:58.903955+05:30\",\n  \"dispensers\": [\n    {\n      \"duNo\": 1,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 1,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 675.5,\n          \"volume\": 8.46,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 322699.74\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 68418.19\n            }\n          ]\n        },\n        {\n          \"pumpNo\": 2,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 405.6,\n          \"volume\": 5.08,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 148261.94\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 40550.89\n            }\n          ]\n        }\n      ]\n    },\n    {\n      \"duNo\": 2,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 3,\n          \"pumpSt\": 5,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 0.0,\n          \"amount\": 0.0,\n          \"volume\": 0.0,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 0.0\n            }\n          ]\n        }\n      ]\n    }\n  ],\n  \"tanks\": [\n    {\n      \"tankNo\": 1,\n      \"status\": 0,\n      \"netVolume\": 500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 10.0,\n     \"productNo\": 1,\n    \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 2,\n      \"status\": 0,\n      \"netVolume\": 1000.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 20.0,\n    \"productNo\": 1,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 3,\n      \"status\": 0,\n      \"netVolume\": 2500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 40.0,\n   \"productNo\": 2,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    }\n  ]\n}");
            // $reddis = Redis::set('KARAN_KM01', $jsonData2);
            // $reddis = Redis::set('KARAN_KP14', $jsonData2);
            // $reddis = Redis::get('KARAN_KP01');
            $redis = Redis::get('KARAN_' . $params['rocode']);
            // Log::info($redis);
            if ($redis == null) {
                return response($this->GenerateResponse(400, [], 'Site Data is Not Available '), 400);
            }
            if (isset($params['user']['Name'])) {
                $User = $params['user'];
            } else {
                $User = json_decode($params['user'], true);
            }

            $userName = $User['Name'];
            // $userName = $params['user']['Name'];

            $json = json_decode($redis, true);

            $finalDecantatonArray = [];
            // $currenttime = date('Y-m-d H:i:s');
            $currenttime = DateTimeHelper::ZambiaDateTime();
            $finalDecantatonArray = [];
            $productData = [];
            $sitelist = $this->siteListRepo->FindByROCode($params['rocode'], $this->issuccess);
            $Sid = $sitelist['id'];
            if ($json == null) {
                return response($this->GenerateResponse(400, [], 'Site Data is Not Available '), 400);
            }
            for ($i = 0; $i < count($json['tanks']); $i++) {

                $proid = $json['tanks'][$i]['productNo'];  // gaurav 
                // $proid = $json['tanks'][$i]['prono']; // drashti
                $data['Product_No'] = $proid;
                $data['Site_Id'] = $params['rocode'];
                if (isset($json['tanks'][$i]['productName'])) {
                    $proname  = $json['tanks'][$i]['productName'];
                } else {
                    $proinfo = $this->productListRepo->FindByArgument($data, $isfound);
                    $proname = count($proinfo) > 0 ? $proinfo[0]['Product_Name'] : '';
                }

                if (!isset($productData[$proid])) {
                    $productData[$proid] = [
                        'Current_Volume' => 0,
                        'Current_Height' => 0,
                        'Sid' => $Sid,
                        'Site_Id' => $params['rocode'],
                        'Product_No' => $proid,
                        'Product_Name' => $proname,
                        'Current_Time' => $currenttime,
                    ];
                }
                // number_format($finalDecantatonArray[$a]['End_Volume'], 2, '.', ""),
                $productData[$proid]['Current_Volume'] += number_format($json['tanks'][$i]['netVolume'], 2, '.', "");
                $productData[$proid]['Current_Height'] += number_format($json['tanks'][$i]['prodHeight'], 2, '.', "");
            }
            $CheckSiteStatus = [
                'Site_Id' => $params['rocode'],
                // 'Go_Status' => 1
            ];
            $SiteStatusLAst = $this->deliveryDataManualRepo->FindlastByArgument($CheckSiteStatus,  $isfound);
            $lastRecord = $this->deliveryDataManualRepo->lastRecordByProduct($CheckSiteStatus,  $isfound);
            $lastManualDelivery = json_decode(json_encode($lastRecord), true);
            if ($SiteStatusLAst == null) {
                $SiteStatusLAst['Go_Status'] = 5;
            }

            $final = [
                'redisData' => $productData,
                'lastStatus' => $SiteStatusLAst,
                'LastDeliveryDataManual' => $lastManualDelivery
            ];



            return response($this->GenerateResponse(200, $final, '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Start decantation data 
    function StartDecantationdata(Request $request)
    {
        try {
            $isfound = true;
            $current_date = date('Y-m-d H:i:s');
            $params = $request->except('_method', '_token');
            $CheckSiteStatus = [
                'Site_Id' => $params['rocode'],
                'Status' => 0
            ];
            // check if status is 0 so error  
            // $SiteStatus = $this->decanmasterDataRepo->FindByArgument($CheckSiteStatus, $isfound);
            // if (count($SiteStatus) > 0) {
            //     $message = 'First End Decantation After Start';
            //     return response($this->GenerateResponse(400, [], $message), 400);
            // }
            // End logic


            // $jsonData = '{"updatedDate":"2024-09-05T10:07:58.903955+05:30","dispensers":[{"duNo":1,"duSt":0,"pumps":[{"pumpNo":1,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":675.5,"volume":8.46,"nozzles":[{"nozNo":1,"totalizer":322699.74},{"nozNo":2,"totalizer":68418.19}]},{"pumpNo":2,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":405.6,"volume":5.08,"nozzles":[{"nozNo":1,"totalizer":148261.94},{"nozNo":2,"totalizer":40550.89}]}]},{"duNo":2,"duSt":0,"pumps":[{"pumpNo":3,"pumpSt":5,"rfidStatus":0,"activeNoz":0,"rate":0.0,"amount":0.0,"volume":0.0,"nozzles":[{"nozNo":1,"totalizer":0.0}]}]}],"tanks":[{"tankNo":1,"status":0,"netVolume":500.0,"grossVolume":0.0,"prodHeight":10.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":2,"status":0,"netVolume":1000.0,"grossVolume":0.0,"prodHeight":20.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":3,"status":0,"netVolume":2500.0,"grossVolume":0.0,"prodHeight":40.0,"productNo":2,"productName":"Diesel","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0}]}';
            // $jsonData2 = '{"updatedDate":"2024-09-05T10:07:58.903955+05:30","dispensers":[{"duNo":1,"duSt":0,"pumps":[{"pumpNo":1,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":675.5,"volume":8.46,"nozzles":[{"nozNo":1,"totalizer":322699.74},{"nozNo":2,"totalizer":68418.19}]},{"pumpNo":2,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":405.6,"volume":5.08,"nozzles":[{"nozNo":1,"totalizer":148261.94},{"nozNo":2,"totalizer":40550.89}]}]},{"duNo":2,"duSt":0,"pumps":[{"pumpNo":3,"pumpSt":5,"rfidStatus":0,"activeNoz":0,"rate":0.0,"amount":0.0,"volume":0.0,"nozzles":[{"nozNo":1,"totalizer":0.0}]}]}],"tanks":[{"tankNo":1,"status":0,"netVolume":510.0,"grossVolume":0.0,"prodHeight":11.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":2,"status":0,"netVolume":1010.0,"grossVolume":0.0,"prodHeight":21.0,"productNo":1,"productName":"Petrol","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":3,"status":0,"netVolume":2510.0,"grossVolume":0.0,"prodHeight":41.0,"productNo":2,"productName":"Diesel","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0}]}';
            // $reddis = Redis::set('KARAN_KM01', "{\n  \"updatedDate\": \"2024-09-05T10:07:58.903955+05:30\",\n  \"dispensers\": [\n    {\n      \"duNo\": 1,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 1,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 675.5,\n          \"volume\": 8.46,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 322699.74\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 68418.19\n            }\n          ]\n        },\n        {\n          \"pumpNo\": 2,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 405.6,\n          \"volume\": 5.08,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 148261.94\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 40550.89\n            }\n          ]\n        }\n      ]\n    },\n    {\n      \"duNo\": 2,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 3,\n          \"pumpSt\": 5,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 0.0,\n          \"amount\": 0.0,\n          \"volume\": 0.0,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 0.0\n            }\n          ]\n        }\n      ]\n    }\n  ],\n  \"tanks\": [\n    {\n      \"tankNo\": 1,\n      \"status\": 0,\n      \"netVolume\": 500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 10.0,\n     \"prono\": 1,\n    \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 2,\n      \"status\": 0,\n      \"netVolume\": 1000.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 20.0,\n    \"prono\": 1,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 3,\n      \"status\": 0,\n      \"netVolume\": 2500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 40.0,\n   \"prono\": 2,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    }\n  ]\n}");
            // $reddis = Redis::set('KARAN_KM01', $jsonData2);
            // $reddis = Redis::get('KARAN_KP01');
            $redis = Redis::get('KARAN_' . $params['rocode']);

            // Log::info($redis);
            if (isset($params['user']['Name'])) {
                $User = $params['user'];
            } else {
                $User = json_decode($params['user'], true);
            }
            // $User = json_decode($params['user'], true);
            $userName = $User['Name'];
            $json = json_decode($redis, true);
            $finalDecantatonArray = [];
            // $currenttime = date('Y-m-d H:i:s');
            $currenttime = DateTimeHelper::ZambiaDateTime();
            $finalDecantatonArray = [];
            $productData = [];
            $sitelist = $this->siteListRepo->FindByROCode($params['rocode'], $this->issuccess);
            $Sid = $sitelist['id'];
            if ($json == null) {
                return response($this->GenerateResponse(400, [], 'Redis Data Is NUll '), 400);
            }
            for ($i = 0; $i < count($json['tanks']); $i++) {

                $proid = $json['tanks'][$i]['productNo'];  // gaurav 
                // $proid = $json['tanks'][$i]['prono']; // drashti

                $data['Product_No'] = $proid;
                $data['Site_Id'] = $params['rocode'];
                if (isset($json['tanks'][$i]['productName'])) {
                    $proname  = $json['tanks'][$i]['productName'];
                } else {
                    $proinfo = $this->productListRepo->FindByArgument($data, $isfound);
                    $proname = count($proinfo) > 0 ? $proinfo[0]['Product_Name'] : '';
                }

                if (!isset($productData[$proid])) {
                    $productData[$proid] = [
                        'Start_Volume' => 0,
                        'Start_Height' => 0,
                        'End_Height' => 0,
                        'End_Volume' => 0,
                        'Sid' => $Sid,
                        'Site_Id' => $params['rocode'],
                        'Product_No' => $proid,
                        'Product_Name' => $proname,
                        'Start_Time' => $currenttime,
                        'Status' => 0,
                        'Create_Date' => $currenttime,
                        'Create_By' => $userName
                    ];
                }
                // number_format($finalDecantatonArray[$a]['End_Volume'], 2, '.', ""),
                $productData[$proid]['Start_Volume'] += number_format($json['tanks'][$i]['netVolume'], 2, '.', "");
                $productData[$proid]['Start_Height'] += number_format($json['tanks'][$i]['prodHeight'], 2, '.', "");
            }


            foreach ($productData as $productEntry) {
                $finalDecantatonArray[] = $productEntry;
            }
            // $StoreDeliveryManual =;
            for ($a = 0; $a < count($finalDecantatonArray); $a++) {
                $issaved =  true;
                $isreturn = true;
                $data['Site_Id'] = $finalDecantatonArray[$a]['Site_Id'];
                $data['Product_No'] = $finalDecantatonArray[$a]['Product_No'];
                $data['Go_Status'] = 0;

                $prevdata = $this->deliveryDataManualRepo->FindlastByArgument($data, $isfound);
                if (count($prevdata) > 0) {
                    $message = 'First End Decantation After Start';
                    return response($this->GenerateResponse(400, [], $message), 400);
                    // $primarykey = $prevdata[0]['id'];
                    // $finaldata[$a] = $this->decanmasterDataRepo->Update($primarykey, $finalDecantatonArray[$a], $issaved, $isreturn);
                } else {
                    // dd($prevdata);
                    $ManualData = [
                        'Sid' => $finalDecantatonArray[$a]['Sid'],
                        'Site_Id' => $finalDecantatonArray[$a]['Site_Id'],
                        'Product_No' => $finalDecantatonArray[$a]['Product_No'],
                        'Start_Time' => $finalDecantatonArray[$a]['Start_Time'],
                        // 'End_Time' => $finalDecantatonArray[$a]['End_Time'],
                        'Start_Volume' => $finalDecantatonArray[$a]['Start_Volume'],
                        'End_Volume' => 0.00,
                        'Status' => 0,
                        'Go_Status' => 0,
                        'Start_Height' => $finalDecantatonArray[$a]['Start_Height'],
                        // 'End_Height' => $finalDecantatonArray[$a]['End_Height'],
                        'Create_Date' => $finalDecantatonArray[$a]['Create_Date'],
                        'Create_By' => $finalDecantatonArray[$a]['Create_By'],
                        'Delivery_Id' => 0,
                        'Tank_No' => 0,
                        'Invoice_Qty' => 0,
                        'Start_Tc_Volume' => 0.00,
                        'Start_Water_Vol' => 0.00,
                        'Start_Water_Height' => 0.00,
                        'Start_Temp' => 0.00,
                        'End_Tc_Volume' => 0.00,
                        'End_Water_Vol' => 0.00,
                        'End_Water_Height' => 0.00,
                        'End_Temp' => 0.00,
                        'Density_Valid' => 0,
                        'Density_Actual' => 0.00,
                        'Density_At15deg' => 0.00,
                        'Invoice_Density' => 0.00,
                        'Manual_Density' => 0.00,
                        'Manual_Qty' => 0.00,
                    ];
                    $StoreDeliveryManual[$a] =  $this->deliveryDataManualRepo->Save($ManualData, $issaved, $isreturn);
                    // show only return response for vue page
                    $StoreDeliveryManual[$a]['Product_Name'] = $finalDecantatonArray[$a]['Product_Name'];
                    // $finaldata[$a] =  $this->decanmasterDataRepo->Save($finalDecantatonArray[$a], $issaved, $isreturn);
                }
            }


            if (count($StoreDeliveryManual) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, [], "Data Not Found !"), 442);
            }

            $auditarray = [
                'Site_Id' => $params['rocode'],
                'Module' =>  'Auto Decantation',
                'Operation' => 'Start',
                'Created_By' => $userName,
                'Created_Date' => $current_date,
                'Old_Value' => '',
                'New_Value' => ''
            ];
            $isreturn = true;
            $issaved = true;

            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            return response($this->GenerateResponse(200,  ['Startdecantation' => $StoreDeliveryManual, 'message' => 'Decantation Started Sucessfully !'], '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //get decantation data from redis END 
    function EndDecantationdata(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $StoreDeliveryManuual = [];
            // $user = Auth::guard('admin')->user();
            // $username = $user->Name;
            $current_date = date('Y-m-d H:i:s');
            // $CheckSiteStatus = [
            //     'Site_Id' => $params['rocode'],
            //     'Status' => 1
            // ];
            // check if status is 0 so error  
            // $SiteStatus = $this->decanmasterDataRepo->FindByArgument($CheckSiteStatus, $isfound);
            // if (count($SiteStatus) > 0) {
            //     $message = 'First Start Decantation After END';
            //     return response($this->GenerateResponse(400, [], $message), 400);
            // }

            // $jsonData = '{"updatedDate":"2024-09-05T10:07:58.903955+05:30","dispensers":[{"duNo":1,"duSt":0,"pumps":[{"pumpNo":1,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":675.5,"volume":8.46,"nozzles":[{"nozNo":1,"totalizer":322699.74},{"nozNo":2,"totalizer":68418.19}]},{"pumpNo":2,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":405.6,"volume":5.08,"nozzles":[{"nozNo":1,"totalizer":148261.94},{"nozNo":2,"totalizer":40550.89}]}]},{"duNo":2,"duSt":0,"pumps":[{"pumpNo":3,"pumpSt":5,"rfidStatus":0,"activeNoz":0,"rate":0.0,"amount":0.0,"volume":0.0,"nozzles":[{"nozNo":1,"totalizer":0.0}]}]}],"tanks":[{"tankNo":1,"status":0,"netVolume":500.0,"grossVolume":0.0,"prodHeight":10.0,"productNo":1,"productName":"HSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":2,"status":0,"netVolume":1000.0,"grossVolume":0.0,"prodHeight":20.0,"productNo":1,"productName":"HSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":3,"status":0,"netVolume":2500.0,"grossVolume":0.0,"prodHeight":40.0,"productNo":2,"productName":"MSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0}]}';
            // $jsonData2 = '{"updatedDate":"2024-09-05T10:07:58.903955+05:30","dispensers":[{"duNo":1,"duSt":0,"pumps":[{"pumpNo":1,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":675.5,"volume":8.46,"nozzles":[{"nozNo":1,"totalizer":322699.74},{"nozNo":2,"totalizer":68418.19}]},{"pumpNo":2,"pumpSt":0,"rfidStatus":0,"activeNoz":0,"rate":79.85,"amount":405.6,"volume":5.08,"nozzles":[{"nozNo":1,"totalizer":148261.94},{"nozNo":2,"totalizer":40550.89}]}]},{"duNo":2,"duSt":0,"pumps":[{"pumpNo":3,"pumpSt":5,"rfidStatus":0,"activeNoz":0,"rate":0.0,"amount":0.0,"volume":0.0,"nozzles":[{"nozNo":1,"totalizer":0.0}]}]}],"tanks":[{"tankNo":1,"status":0,"netVolume":510.0,"grossVolume":0.0,"prodHeight":11.0,"productNo":1,"productName":"HSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":2,"status":0,"netVolume":1010.0,"grossVolume":0.0,"prodHeight":21.0,"productNo":1,"productName":"HSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0},{"tankNo":3,"status":0,"netVolume":2510.0,"grossVolume":0.0,"prodHeight":41.0,"productNo":2,"productName":"MSD","temperature":0.0,"waterVolume":0.0,"waterHeight":0.0}]}';
            // $reddis = Redis::set('KARAN_KM01', "{\n  \"updatedDate\": \"2024-09-05T10:07:58.903955+05:30\",\n  \"dispensers\": [\n    {\n      \"duNo\": 1,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 1,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 675.5,\n          \"volume\": 8.46,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 322699.74\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 68418.19\n            }\n          ]\n        },\n        {\n          \"pumpNo\": 2,\n          \"pumpSt\": 0,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 79.85,\n          \"amount\": 405.6,\n          \"volume\": 5.08,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 148261.94\n            },\n            {\n              \"nozNo\": 2,\n              \"totalizer\": 40550.89\n            }\n          ]\n        }\n      ]\n    },\n    {\n      \"duNo\": 2,\n      \"duSt\": 0,\n      \"pumps\": [\n        {\n          \"pumpNo\": 3,\n          \"pumpSt\": 5,\n          \"rfidStatus\": 0,\n          \"activeNoz\": 0,\n          \"rate\": 0.0,\n          \"amount\": 0.0,\n          \"volume\": 0.0,\n          \"nozzles\": [\n            {\n              \"nozNo\": 1,\n              \"totalizer\": 0.0\n            }\n          ]\n        }\n      ]\n    }\n  ],\n  \"tanks\": [\n    {\n      \"tankNo\": 1,\n      \"status\": 0,\n      \"netVolume\": 500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 10.0,\n     \"prono\": 1,\n    \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 2,\n      \"status\": 0,\n      \"netVolume\": 1000.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 20.0,\n    \"prono\": 1,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    },\n    {\n      \"tankNo\": 3,\n      \"status\": 0,\n      \"netVolume\": 2500.0,\n      \"grossVolume\": 0.0,\n      \"prodHeight\": 40.0,\n   \"prono\": 2,\n   \"temperature\": 0.0,\n      \"waterVolume\": 0.0,\n      \"waterHeight\": 0.0\n    }\n  ]\n}");
            // $reddis = Redis::set('KARAN_KM01', $jsonData2);
            // $reddis = Redis::get('KARAN_KP01');
            $redis = Redis::get('KARAN_' . $params['rocode']);
            if (isset($params['user']['Name'])) {
                $User = $params['user'];
            } else {
                $User = json_decode($params['user'], true);
            }
            // $User = json_decode($params['user'], true);
            $userName = $User['Name'];
            $json = json_decode($redis, true);
            $finalDecantatonArray = [];

            // $currenttime = date('Y-m-d H:i:s');
            $currenttime = DateTimeHelper::ZambiaDateTime();

            $finalDecantatonArray = [];
            $productData = [];

            $sitelist = $this->siteListRepo->FindByROCode($params['rocode'], $this->issuccess);
            $Sid = $sitelist['id'];

            if ($json == null) {
                return response($this->GenerateResponse(500, [], 'Redis Data Is NUll '), 500);
            }
            for ($i = 0; $i < count($json['tanks']); $i++) {

                $proid = $json['tanks'][$i]['productNo'];  // gaurav 
                // $proid = $json['tanks'][$i]['prono']; // drashti

                $data['Product_No'] = $proid;
                $data['Site_Id'] = $params['rocode'];
                if (isset($json['tanks'][$i]['productName'])) {
                    $proname  = $json['tanks'][$i]['productName'];
                } else {
                    $proinfo = $this->productListRepo->FindByArgument($data, $isfound);
                    $proname = count($proinfo) > 0 ? $proinfo[0]['Product_Name'] : '';
                }

                if (!isset($productData[$proid])) {
                    $productData[$proid] = [
                        'End_Volume' => 0,
                        'End_Height' => 0,
                        'Sid' => $Sid,
                        'Site_Id' => $params['rocode'],
                        'Product_No' => $proid,
                        'Product_Name' => $proname,
                        'End_Time' => $currenttime,
                        'Status' => 1,
                        'Modified_Date' => $currenttime,
                        'Modified_By' => $userName
                    ];
                }
                // number_format($finalDecantatonArray[$a]['End_Volume'], 2, '.', ""),
                $productData[$proid]['End_Volume'] += number_format($json['tanks'][$i]['netVolume'], 2, '.', "");
                $productData[$proid]['End_Height'] += number_format($json['tanks'][$i]['prodHeight'], 2, '.', "");
            }
            foreach ($productData as $productEntry) {
                $finalDecantatonArray[] = $productEntry;
            }

            for ($a = 0; $a < count($finalDecantatonArray); $a++) {
                $issaved =  true;
                $isreturn = true;
                $data['Site_Id'] = $finalDecantatonArray[$a]['Site_Id'];
                $data['Product_No'] = $finalDecantatonArray[$a]['Product_No'];
                $data['Go_Status'] = 0;

                $prevdata = $this->deliveryDataManualRepo->FindlastByArgument($data, $isfound);
                // dd($prevdata);
                if (count($prevdata) > 0) {
                    $Start_Volume = $prevdata['Start_Volume'];
                    $End_Volume = $finalDecantatonArray[$a]['End_Volume'];
                    $difference = $End_Volume - $Start_Volume;
                    $primarykey = $prevdata['id'];
                    if ($difference > 200) {
                        $ManualData = [

                            'End_Time' => $finalDecantatonArray[$a]['End_Time'],

                            'End_Volume' => number_format($finalDecantatonArray[$a]['End_Volume'], 2, '.', ""),
                            'Net_Volume' =>  number_format(($finalDecantatonArray[$a]['End_Volume'] - $prevdata['Start_Volume']), 2, '.', ""),
                            'Go_Status' => 1,
                            'End_Height' =>  number_format($finalDecantatonArray[$a]['End_Height'], 2, '.', ""),
                            'Modified_Date' =>  $finalDecantatonArray[$a]['Modified_Date'],
                            'Modified_By' =>  $finalDecantatonArray[$a]['Modified_By'],

                        ];
                        $StoreDeliveryManuual[$a] =  $this->deliveryDataManualRepo->Update($primarykey, $ManualData, $isreturn);
                        $StoreDeliveryManuual[$a]['Product_Name'] = $finalDecantatonArray[$a]['Product_Name'];
                    } else {
                        $DeleteRecord =  $this->deliveryDataManualRepo->DeleteRecord($primarykey, $isreturn);
                    }
                } else {
                    // $finaldata[$a] =  $this->decanmasterDataRepo->Save($finalDecantatonArray[$a], $issaved, $isreturn);
                }
            }
            if (count($StoreDeliveryManuual) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, [], "Data Not Found !"), 442);
            }
            $response = [
                'Enddecantation' => $StoreDeliveryManuual,
                'message' => 'Decantation Ended Sucessfully !'
            ];

            $auditarray = [
                'Site_Id' => $params['rocode'],
                'Module' =>  'Auto Decantation',
                'Operation' => 'End',
                'Created_By' => $userName,
                'Created_Date' => $current_date,
                'Old_Value' => '',
                'New_Value' => ''
            ];
            $isreturn = true;
            $issaved = true;

            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            return response($this->GenerateResponse(200, $response, '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // Get Invoice List
    public function GetInvoiceList(Request $request)
    {

        try {
            //code...
            $isfound = true;
            $params = $request->except('_method', '_token');
            // dd($params);
            $invoicedata = $this->invoiceDataRepo->FindInvoiceByProduct($params, $isfound);
            if ($invoicedata == null) {
                $invoicedata = [];
            }
            $response = [
                'invoiceList' => $invoicedata
            ];
            return response($this->GenerateResponse(200, $response, '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Prev Dnote Qty 

    public function PrevDnoteQtyByInvoiceNo(Request $request)
    {
        try {
            //code...
            $isfound = true;
            $params = $request->except('_method', '_token');
            $invoice_data = [
                'Sid' => $params['Sid'],
                'Invoice_No' => $params['Invoice_No']
            ];
            $previnvoiceqty = $this->deliveryDataManualRepo->SelectSumInvoiceQtyByNo($invoice_data, $isfound);
            if (count($previnvoiceqty) > 0) {
                $sumprevinvoice = $previnvoiceqty[0]['sum'];
            }
            return response($this->GenerateResponse(200, ['previnvoicesumtab1' => $sumprevinvoice], '', true), 200);
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    public function UpdateInvoice(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved =  true;
            $isreturn = true;
            $CurrentDateTime = DateTimeHelper::ZambiaDateTime();
            $isfound = true;


            $paramsData = $request->except('_method', '_token');
            $params = json_decode($paramsData['Data'], true);
            $invoiceDetails = $params['invoiceDetails'];
            $ManualData = $params['ManualData'];
            $action = $params['MeterData']['BtnValue'];
            unset($params['MeterData']['BtnValue']);
            $dip_qty = $params['MeterData']['Dip_Qty'];
            unset($params['MeterData']['Dip_Qty']);
            $compartment_data = $params['MeterData']['CompartmentData'];
            unset($params['MeterData']['CompartmentData']);
            $MeterData = $params['MeterData'];
            $UserInfo = json_decode(json_encode($params['user']), true);
            $json_compartment = json_encode($compartment_data);
            // dd($ManualData,$invoiceDetails,$UserInfo);
            $newnetvol = $params['MeterData']['New_Received_Qty'];  // new net vol

            //added for approval status
            if ($action == "Save Changes") {
                $status_deliverydata = 1;
            } else {
                $status_deliverydata = 2; //send for approval(pending btn)
            }

            $Fcc_Ack_invoicedata = 0;
            //for finding Fcc_Ack do sum of Invoice_Qty in table Deliverydata_Manual 
            $invoice_data = [
                'Sid' => $invoiceDetails['Sid'],
                'Invoice_No' => $invoiceDetails['Invoice_No']
            ];

            $DeliverywiseSumOfDnote = $this->deliveryDataManualRepo->SelectSumInvoiceQtyByNo($invoice_data, $isfound);
            if (count($DeliverywiseSumOfDnote) > 0 && $DeliverywiseSumOfDnote[0]['sum'] != null) {
                $sum_deliverudnote = $DeliverywiseSumOfDnote[0]['sum'];
            } else {
                $sum_deliverudnote = 0;
            }
            $diff_invoicenddelivery = $invoiceDetails['Product_Quantity'] - ($sum_deliverudnote + $dip_qty);

            if ($diff_invoicenddelivery >= 0 && $diff_invoicenddelivery <= 500) {
                $Fcc_Ack_invoicedata = 1; //when difference of Product Quantity from Invoice_data and sum of Invoice_Qty from Deliverydata_Manual is within 500 then set Fcc_Ack in Invoice_Data = 1
            }

            $invoicedata = [
                'id' => $invoiceDetails['id'],
                'FCC_Ack' => $Fcc_Ack_invoicedata, //update
                'Receive_Date' => $CurrentDateTime
            ];

            $UpdateInvoiceData = $this->invoiceDataRepo->UpdateInvoice($invoicedata, $isfound);

            $ImageUpload = [];
            if (isset($paramsData['Image'])) {
                foreach ($paramsData['Image'] as  $Files) {
                    $UploadInvoice =  ImageHelper::InvoiceUpload($Files, $invoiceDetails['Site_Id']);
                    //  $returnFile = $this->common($Files, $Folder, $FolderLocation);
                    $ImageUpload[] = $UploadInvoice;
                }
            }

            $ddmprimarykey = $ManualData['id'];
            $ManualdeliveryUpdate = [
                'Net_Volume' => $newnetvol,
                'Invoice_No' => $invoiceDetails['Invoice_No'],
                'Invoice_Date' => $invoiceDetails['Invoice_Date'],
                'Invoice_Qty' => $dip_qty,
                // 'Status' => 1, // prev
                'Status' => $status_deliverydata,
                'Transaporter_Name' => $invoiceDetails['Transporter'],
                'Driver_Name' => $invoiceDetails['Driver_Name'],
                'Truck_No' => $invoiceDetails['Truck_Number'],
                'Location_Name' => $invoiceDetails['Location_Name'],
                'Modified_By' => $UserInfo['Name'],
                'Modified_Date' => $CurrentDateTime,
                'Meter_No' => $MeterData['Meter_No'],
                'Meter_Start' => $MeterData['Meter_Start'],
                'Meter_End' => $MeterData['Meter_End'],
                'Meter_Offloaded_Qty' => $MeterData['Meter_Offloaded_Qty'],
                'image' => json_encode($ImageUpload),
                'extra' => $json_compartment
            ];
            $Updateinvoice = $this->deliveryDataManualRepo->Update($ddmprimarykey, $ManualdeliveryUpdate, $isreturn);
            if (count($Updateinvoice) > 0) {
                $response = [
                    'message' => 'Save Sucessfully Invoice No :' . $invoiceDetails['Invoice_No']
                ];

                $auditarray = [
                    'Sid' =>  $invoiceDetails['Sid'],
                    'Site_Id' => $invoiceDetails['Site_Id'],
                    'Module' =>  'Add Donte(Automation)',
                    'Operation' => 'Save',
                    'Created_By' => $UserInfo['Name'],
                    'Created_Date' => $CurrentDateTime,
                    'Old_Value' => 'Delivery Id ' . $ManualData['id'] . ' - Dnote_No | Dnote Qty ' . $invoiceDetails['invoicenoqty'],
                    'New_Value' => 'Dip Qty ' . $dip_qty
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, $response, '', true), 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetPendingOffloadings(Request $request)
    {

        $params = $request->except('_method', '_token');
        $isfound = true;

        $siteAccess = $this->siteAccessRepo->GetSiteAccessList($params['User_Id']);
        $sitelist = [];
        if ($params['User_Id'] == 1) {
            $sitelist = 'All';
        }
        for ($i = 0; $i < count($siteAccess); $i++) {
            $sites = explode(',', $siteAccess[$i]['Sid']);
            $sitelist = array_merge($sitelist, $sites);
        }
        $pending_offloading = $this->deliveryDataManualRepo->GetPendingOffloadingByDate($sitelist, $params, $isfound);
        $array_pendingoffloading = json_decode(json_encode($pending_offloading), true);

        $response = [
            'pendingoffloading' => $array_pendingoffloading
        ];
        return response($this->GenerateResponse(200, $response, '', true), 200);
    }

    //approve pending offloading
    public function ApproveOffloading(Request $request)
    {
        $issaved = true;
        $isreturn = true;
        $params = $request->except('_method', '_token');
        $primarykey = $params['id'];
        $approvedata = [
            'Status' => 4, //approved
            'Modified_By' => $params['UserName'],
            'Modofied_Date' => DateTimeHelper::ZambiaDateTime()
        ];
        $update = $this->deliveryDataManualRepo->Update($primarykey, $approvedata, $issaved, $isreturn);

        if (count($update) == 0 && $issaved != true) {
            return response($this->GenerateResponse(442, [], 'Unable To Approve Data'), 442);
        } else {

            $auditarray = [
                'Site_Id' => $params['Site_Id'],
                'Module' =>  'Pending Offloading',
                'Operation' => 'Approved',
                'Created_By' => $params['UserName'],
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'RowId_' . $primarykey,
                'New_Value' => 'ProductNo_' . $update['Product_No']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);

            return response($this->GenerateResponse(200, [], 'Offloading Approved Successfully'), 200);
        }
    }

    //delete pending offloading
    public function DeleteOffloading(Request $request)
    {
        $issaved = true;
        $isreturn = true;
        $params = $request->except('_method', '_token');
        $primarykey = $params['id'];
        $deletedata = [
            'Status' => 3,
            'Modified_By' => $params['UserName'],
            'Modofied_Date' => DateTimeHelper::ZambiaDateTime()
        ];
        $update = $this->deliveryDataManualRepo->Update($primarykey, $deletedata, $issaved, $isreturn);

        if (count($update) == 0 && $issaved != true) {
            return response($this->GenerateResponse(442, [], 'Unable To Delete Data'), 442);
        } else {
            $auditarray = [
                // 'Sid' =>  ,
                'Site_Id' => $params['Site_Id'],
                'Module' =>  'Pending Offloading',
                'Operation' => 'Deleted',
                'Created_By' => $params['UserName'],
                'Created_Date' => date('Y-m-d H:i:s'),
                // 'Old_Value' => ,
                // 'New_Value' => 
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            return response($this->GenerateResponse(200, [], 'Offloading Deleted Successfully'), 200);
        }
    }
}
