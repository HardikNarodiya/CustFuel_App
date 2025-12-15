<?php

namespace App\Http\Controllers\API\RO_Config;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\AttendantRequest;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\Tools\OtherTrait;
use Exception;

class AttendantConfigController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $userMasterRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        UserMasterInterface $userMasterInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->userMasterRepo = $userMasterInterface;
    }

    /**
     * Create Attendant
     * @OA\Post (
     *     path="/relcon-tech-ksrtc/ro-config/store-attendant/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "storeROAttendant",  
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
     *                   title="Attendant",
     *                   type="object",
     *                   @OA\Property(property="First_Name", type="string", example="Attendant1"),
     *                   @OA\Property(property="Last_Name", type="string", example="Attendant1"),
     *                   @OA\Property(property="Login_Id", type="string", example="attendant1"),
     *                   @OA\Property(property="Password", type="string", example="******"),
     *                   @OA\Property(property="Role_Id", type="string", example=6),
     *                   @OA\Property(property="Tag_Id", type="string", example="Tag Id"),
     *                   @OA\Property(property="Credit_Limit", type="string", example="100"),
     *                   @OA\Property(property="Current_Balance", type="string", example="200")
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

    //New API for store attendant
    // http://karan_hos.localhost/relcon-tech/ro-config/store-attendant/KP14
    // [
    //     {
    //         "First_Name": "test1",
    //         "Last_Name": "test1",
    //         "Login_Id":"test1",
    //         "Password":"test1",
    //         "Role_Id":"12",
    //         "Tag_Id": "1234" //there is might be string value found
    //     },
    //     {
    //         "First_Name": "test12",
    //         "Last_Name": "test12",
    //         "Login_Id":"test12",
    //         "Password":"test12",
    //         "Role_Id":"123",
    //         "Tag_Id": "12345"  //there is might be string value found
    //     }
    // ]

    function storeattendant(AttendantRequest $request, $rocode)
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
                        'Login_Id' => $data['Login_Id']
                    ];
                    $user = $this->userMasterRepo->FindFirstByArgument($finddata, $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = 'Attendant Login Id ' . $data['Login_Id'] . ' find failed';
                        break;
                    } elseif (count($user) > 0 && $isfound) {
                        // update attendant
                        $data['Updated_Date'] = date('Y-m-d H:i:s');
                        $update = $this->userMasterRepo->Update($user['id'], $data, $issaved, $wantreturn);
                        if (!$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception for attendant id : " . $user['id'] . " attendant update failed";
                            break;
                        }
                        $message = "Attendant Updated Successfully";
                    } else {
                        //save attendant
                        $data['Created_Date'] = date('Y-m-d H:i:s');
                        $save = $this->userMasterRepo->Save($data, $issaved, $wantreturn);
                        if ($save === null && !$issaved || !$issaved) {
                            $code = 501;
                            $message = "Model Exception : " . __METHOD__ . " exception  saving attendant";
                            break;
                        }
                        $message = "Attendant Saved Successfully";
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
     * Get Detail Attendant
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-attendant-detail/{rocode}",
     *     tags={"RO_Master"},
     *     operationId= "getROAttendant",   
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
     *                   title="Attendant",
     *                   type="object",
     *                   @OA\Property(property="First_Name", type="string", example="Attendant1"),
     *                   @OA\Property(property="Last_Name", type="string", example="Attendant1"),
     *                   @OA\Property(property="Login_Id", type="string", example="attendant1"),
     *                   @OA\Property(property="Password", type="string", example="******"),
     *                   @OA\Property(property="Role_Id", type="string", example=6),
     *                   @OA\Property(property="Tag_Id", type="string", example="Tag Id"),
     *                   @OA\Property(property="Credit_Limit", type="string", example="100"),
     *                   @OA\Property(property="Current_Balance", type="string", example="200")
     *               )
     *          )
     *      )
     * )
     */

    //New Api to get attendant
    //  http://karan_hos.localhost/relcon-tech/ro-config/get-attendant-detail/KP14
    function getattendant($rocode)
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
                $attendant = $this->userMasterRepo->FindByArgument($data, $isfound);
                if (count($attendant) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, [], 'Invalid attendant no or attendant not found'), 442);
                }
                return response($this->GenerateResponse(200, $attendant, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // public function createAttendant(Request $request)
    // {
    //     $isfound = true;
    //     $issaved = true;
    //     $wantreturn = false;
    //     try {
    //         $params = $request->except('_method', '_token', 'id');
    //         foreach ($params as $param) {
    //             $rocode = $param['Site_Id'];
    //             $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
    //             if (count($site) == 0 && $this->issuccess) {
    //                 return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
    //             } elseif (count($site) == 0 && !$this->issuccess) {
    //                 return response($this->GenerateResponse(500), 500);
    //             }
    //             $attendantData = [
    //                 'Sid' => $site['id'],
    //                 'Site_Id' => $site['Site_Id'],
    //                 'First_Name' => $param['FirstName'],
    //                 'Last_Name' => $param['LastName'],
    //                 'Tag_Id' => $param['TagId'],
    //                 // 'Created_By' => Auth::guard('admin')->user()->Login_Id,
    //                 'Created_By' => 'API',
    //                 'Created_Date' => date('Y-m-d H:i:s')
    //             ];

    //             $save = $this->userMasterRepo->Save($attendantData, $issaved, $wantreturn = true);
    //             if ($save === null && !$issaved || !$issaved) {
    //                 throw new Exception("Model Exception : " . __METHOD__ . " exception saving user");
    //             }
    //         }
    //         return response($this->GenerateResponse(200, [], "Attendant detail saved successfully"), 200);
    //     } catch (Exception $e) {
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }
}
