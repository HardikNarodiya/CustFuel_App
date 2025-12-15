<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Http\Controllers\Controller;
use App\Helper\DateTimeHelper;
use App\ORM_Model\ConnectionStatus\Methods\ConnectionInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class DeviceStatusController extends Controller
{
   use OtherTrait;
   private $issuccess = true;
   private $siteListRepo;
   private $connectionRepo;
   public function __construct(SiteListInterface $siteListInterface, ConnectionInterface $connectionInterface)
   {
      $this->siteListRepo = $siteListInterface;
      $this->connectionRepo = $connectionInterface;
   }

   /**
    * Send Device Status
    * @OA\Post (
    *     path="/relcon-tech-ksrtc/ro-transaction/store-devicestatus/{rocode}",
    *     tags={"RO_Data"},
    *     operationId= "storeRODeviceStatus",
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
    *                 title="Device_Status",
    *                 type="object",
    *                 @OA\Property(property="BOS_Version", type="string", example="3.0.1"),
    *                 @OA\Property(property="FCC_Version", type="string", example="3.0.1"),
    *                 @OA\Property(property="IO_Status", type="string", example="1"),
    *                 @OA\Property(property="IO_Version", type="string", example="01.00.00"),
    *                 @OA\Property(
    *                     property="DU",
    *                     type="array",
    *                     @OA\Items(
    *                          title="DUStatus",
    *                          type="object",
    *                              @OA\Property(property="DU_No", type="integer", example=1),
    *                              @OA\Property(property="Status", type="string", example="0"),
    *                              @OA\Property(
    *                                  property="Pump",
    *                                  type="array",
    *                                  @OA\Items(
    *                                       title="PumpStatus",
    *                                       type="object",
    *                                       @OA\Property(property="Pump_No", type="integer", example=1),
    *                                       @OA\Property(property="Status", type="string", example="0"),
    *                                       @OA\Property(
    *                                            property="Nozzle",
    *                                            type="array",
    *                                            @OA\Items(
    *                                                title="NozzleStatus",
    *                                                type="object",
    *                                                @OA\Property(property="Nozzle_No", type="integer", example=1),
    *                                                @OA\Property(property="Status", type="string", example="0"),
    *                                            ),
    *                                       ),
    *                                    ),
    *                              ),
    *                         ),
    *                  ),
    *                 @OA\Property(
    *                     property="Tank",
    *                     type="array",
    *                     @OA\Items(
    *                         title="TankStatus",
    *                         type="object",
    *                         @OA\Property(property="Tank_No", type="integer", example="1"),
    *                         @OA\Property(property="Status", type="string", example="1"),
    *                     ),
    *                 ),
    *                 @OA\Property(
    *                     property="Wireless",
    *                     type="array",
    *                     @OA\Items(
    *                         title="WirelessStatus",
    *                         type="object",
    *                         @OA\Property(property="Wireless_No", type="integer", example="1"),
    *                         @OA\Property(property="Status", type="string", example="1"),
    *                         @OA\Property(property="Module_Add", type="string", example="000D6F001442811D"),
    *                         @OA\Property(property="Module_Ver", type="string", example="03.00.46"),
    *                     ),
    *                 ),
    *                 @OA\Property(
    *                     property="RFID",
    *                     type="array",
    *                     @OA\Items(
    *                         title="RFIDStatus",
    *                         type="object",
    *                         @OA\Property(property="RFID_No", type="integer", example="1"),
    *                         @OA\Property(property="Status", type="string", example="1"),
    *                         @OA\Property(property="Version", type="string", example=""),
    *                     ),
    *                 ),
    *                 @OA\Property(property="IPAddress", type="string", example="192.168.0.188"),
    *                 @OA\Property(property="GPRSIPAddress", type="string", example="192.168.0.188")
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

   // // Sample payload for status -
   //     {
   //       "BOS_Version": "3.0.1",
   //       "FCC_Version": "3.0.1",
   //       "IO_Status": "1",
   //       "IO_Version": "01.00.00",
   //       "DU": [
   //           {
   //               "DU_No": 1,
   //               "Status": "0",
   //               "Pump": [
   //                   {
   //                       "Pump_No": 1,
   //                       "Status": "0",
   //                       "Nozzle": [{ "Nozzle_No": 1, "Status": "0" }]
   //                   },
   //                   {
   //                       "Pump_No": 2,
   //                       "Status": "0",
   //                       "Nozzle": [{ "Nozzle_No": 1, "Status": "0" }]
   //                   }
   //               ]
   //           }
   //       ],
   //       "Tank": [{ "Tank_No": 1, "Status": "1" }],
   //       "Wireless": [
   //           {
   //               "Wireless_No": 1,
   //               "Status": "1",
   //               "Module_Add": "000D6F00170F5807",
   //               "Module_Ver": "03.00.46"
   //           }
   //       ],
   //       "RFID": [
   //           { "RFID_No": 1, "Status": 1, "Version": "" },
   //           { "RFID_No": 2, "Status": 1, "Version": "" }
   //       ],
   //       "IPAddress": "192.168.0.188",
   //       "GPRSIPAddress": "192.168.0.188"
   //   }

   public function storedevicestatus(Request $request, $rocode)
   {
      try {
         $params = $request->except('_method', '_token');
         $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
         $message = '';
         $issaved = true;
         $isfound = true;
         // $device = Redis::get($rocode);
         if (count($site) == 0 && $this->issuccess) {
            return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
         } elseif (count($site) == 0 && !$this->issuccess) {
            return response($this->GenerateResponse(500), 500);
         } else {
            $findby = [
               'Sid' => $site['id']
            ];
            $connection = $this->connectionRepo->FindFirstByArgument($findby, $isfound);
            if (!$isfound) {
               return response($this->GenerateResponse(442, [], 'Invalid Site id or Site not found'), 442);
            }
            $datetime = DateTimeHelper::ZambiaDateTime();
            //  $datetime = date("Y-m-d H:i:s", strtotime("-3 hours -30 minutes", strtotime($currenttime)));
            // Store data in Connection Status table -
            $data = [
               'Sid' => $site['id'],
               'Site_Id' => $rocode,
               'Status' => 1,
               'lastConnection' => $datetime,
               'Device_Status' => json_encode($params),      // jsonb
               'Eod_Date1' => date("Y-m-d H:i:s") //Store current time to identify difference
            ];
            $savestatus = $this->connectionRepo->Update($connection['id'], $data, $issaved, false);
            if (!$issaved) {
               $message = "Model Exception : " . __METHOD__ . " exception for connection id : " . $connection['id'] . " connection update failed";
               return response($this->GenerateResponse(500, [], $message), 500);
            }
            $message = "Device Status Data Saved Successfully";
            return response($this->GenerateResponse(200, [], $message), 200);

            // // Store status in Redis -
            // // $data[$rocode] = $params;
            // $deviceStatus = json_encode($params);
            // $result = Redis::set($rocode, $deviceStatus);
            // // $device = Redis::get($rocode);        // to get the Device Status from Redis
            // // $test = json_decode($device);
            // if ($result == "OK") {
            //    $message = "Device Status Data Saved Successfully";
            //    return response($this->GenerateResponse(200, [], $message), 200);
            // } else {
            //    $message = "Redis Error: Device Status Update Failed";
            //    return response($this->GenerateResponse(501, [], $message), 501);
            // }
         }
      } catch (Exception $e) {
         $this->WriteGeneralException($e);
         $message = $e->getMessage();
         return response($this->GenerateResponse(500, [], $message), 500);
      }
   }

   // function getdevicestatus($rocode)
   // {
   //    try {
   //       $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
   //       if (count($site) == 0 && $this->issuccess) {
   //          return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
   //       } elseif (count($site) == 0 && !$this->issuccess) {
   //          return response($this->GenerateResponse(500), 500);
   //       } else {
   //          $dStatus = Redis::get($rocode);
   //          $result = array(json_decode($dStatus));
   //          if (count($result) == 0) {
   //             return response($this->GenerateResponse(442, [], 'Device Status not found'), 442);
   //          }
   //          return response($this->GenerateResponse(200, $result, '', true), 200);
   //       }
   //    } catch (Exception $e) {
   //       $this->WriteGeneralException($e);
   //       $message = $e->getMessage();
   //       return response($this->GenerateResponse(500, [], $message), 500);
   //    }
   // }
}
