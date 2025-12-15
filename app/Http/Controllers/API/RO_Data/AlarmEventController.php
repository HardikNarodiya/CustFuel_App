<?php

namespace App\Http\Controllers\API\RO_Data;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\AlarmRequest;
use App\Http\Requests\API\AuditTrailRequest;
use App\Http\Requests\API\EventRequest;
use App\ORM_Model\AlarmList\Methods\AlarmListInterface;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\EventList\Methods\EventListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class AlarmEventController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $alarmListRepo;
    private $eventListRepo;
    private $auditTrailsRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        AlarmListInterface $alarmListInterface,
        EventListInterface $eventListInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->alarmListRepo = $alarmListInterface;
        $this->eventListRepo = $eventListInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }

    /**
     * Store Alarm Data
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-alarm/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROAlarm",  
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
     *                     title="Alarm",
     *                     type="object",
     *                     @OA\Property(property="Alarm_Id", type="integer", example=1),
     *                     @OA\Property(property="Date", type="string", example="2022-02-15 15:33:32"),
     *                     @OA\Property(property="Discription", type="string", example="FCC Communication Failure"),
     *                     @OA\Property(property="Type", type="string", example="Normal"),
     *                     @OA\Property(property="Is_Clear", type="integer", example=0),
     *                     @OA\Property(property="Clear_Time", type="string", example="2022-02-15 15:33:32"),
     *                     @OA\Property(property="Is_Ack", type="integer", example=0),	 
     *                     @OA\Property(property="ACK_By", type="string", example=""),	 
     *                     @OA\Property(property="ACK_Time", type="string", example="2022-02-15 15:33:32"),
     *                     @OA\Property(property="Priority", type="string",example="High"),	 
     *                     @OA\Property(property="UID", type="integer", example=50),	 
     *                     @OA\Property(property="DeviceId", type="integer", example=1),	 
     *                     @OA\Property(property="DeviceType", type="string", example="FCC"),	 
     *                     @OA\Property(property="Alarm_Enable", type="integer", example=1),	 
     *                     @OA\Property(property="Action", type="integer", example=0),	 
     *                     @OA\Property(property="Alarm_Value", type="number", example=0)	 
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

    function storealarm(AlarmRequest $request, $rocode)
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
                        'Alarm_Id' => $data['Alarm_Id']
                    ];
                    $result = $this->alarmListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Alarm Id ' . $data['Alarm_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Alarm
                        $update = $this->alarmListRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Alarm id : " .  $data['Alarm_Id'] . " Alarm update failed";
                            break;
                        }
                        $message = "Alarm Updated Successfully";
                    } else {
                        //save Alarm
                        $save = $this->alarmListRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Alarm";
                            break;
                        }
                        $message = "Alarm Saved Successfully";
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
     * Store Event Data 
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-event/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROEvent", 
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
     *                      type="array",
     *                      @OA\Items(
     *                          title="Event",
     *                          type="object",
     *                          @OA\Property(property="Event_Id", type="integer", example=1),
     *                          @OA\Property(property="Date", type="string", example="2022-02-15 15:00:23"),
     *                          @OA\Property(property="Event_Type", type="string", example="1"),
     *                          @OA\Property(property="Device_Id", type="integer", example=11),
     *                          @OA\Property(property="Device_Type", type="string", example="PUMP"),
     *                          @OA\Property(property="Discription", type="string", example="Pump Nozzle Preset Authorize From BOS")
     *                 ),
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

    function storeevent(EventRequest $request, $rocode)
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
                        'Event_Id' => $data['Event_Id']
                    ];
                    $result = $this->eventListRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Event Id ' . $data['Event_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Event
                        $update = $this->eventListRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Event id : " .  $data['Event_Id'] . " Event update failed";
                            break;
                        }
                        $message = "Event Updated Successfully";
                    } else {
                        //save Event
                        $save = $this->eventListRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Event";
                            break;
                        }
                        $message = "Event Saved Successfully";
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
     * Store Audit Trail
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-transaction/store-audittrail/{rocode}",
     *     tags={"RO_Data"},
     *     operationId= "storeROAuditTrail", 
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
     *                      type="array",
     *                      @OA\Items(
     *                          title="AuditTrail",
     *                          type="object",
     *                          @OA\Property(property="Audit_Id", type="integer", example=1),
     *                          @OA\Property(property="Module", type="string", example="Operation/TTReceiptEntry"),
     *                          @OA\Property(property="Operation", type="string", example="ADD"),
     *                          @OA\Property(property="Date_Time", type="string", example="2022-02-14 13:33:21"),
     *                          @OA\Property(property="Created_By", type="string", example="DEALER"),
     *                          @OA\Property(property="Old_Value", type="string", example=""),
     *                          @OA\Property(property="New_Value", type="string", example="")
     *                 ),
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

    function storeaudittrail(AuditTrailRequest $request, $rocode)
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
                        'Audit_Id' => $data['Audit_Id']
                    ];
                    $result = $this->auditTrailsRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Audit Id ' . $data['Audit_Id'] . ' find failed';
                        break;
                    } elseif (count($result) > 0 && $isfound) {
                        // update Audit
                        $update = $this->auditTrailsRepo->Update($result['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for Audit id : " .  $data['Audit_Id'] . " Audit update failed";
                            break;
                        }
                        $message = "Audit Updated Successfully";
                    } else {
                        //save Audit
                        $save = $this->auditTrailsRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception saving Audit";
                            break;
                        }
                        $message = "Audit Saved Successfully";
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
