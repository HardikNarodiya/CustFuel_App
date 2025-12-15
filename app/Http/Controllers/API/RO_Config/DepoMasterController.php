<?php

namespace App\Http\Controllers\API\RO_Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\DepoRequest;
use App\ORM_Model\DepoMaster\Methods\DepoMasterInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class DepoMasterController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $depoMasterRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        DepoMasterInterface $depoMasterInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->depoMasterRepo = $depoMasterInterface;
    }

    // Get Depo Details from site_list table (Depo_Master is not in use)

    /**
     * Get Depo Master
     * @OA\Get (
     *     path="/relcon-tech-ksrtc/ro-config/get-depo-detail",
     *     tags={"RO_Master"},
     *     operationId= "getRODepo",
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
     *                      title="Depo",
     *                      type="object",
     *                      @OA\Property(property="Site_Id", type="string", example="RIL1234"),
     *                      @OA\Property(property="Site_Name", type="string", example="Relcon Lab"),
     *                      @OA\Property(property="Depo_No", type="string", example="1"),
     *                  ),
     *          )
     *      )
     * )
     */

    function getdepo(Request $request)
    {
        try {
            $rocode = $request->input('rocode');
            $isfound = true;
            // RO Code is Optional - if null then select all record
            $siteid = null;
            if ($rocode)
                $siteid = $rocode;
            $result = $this->siteListRepo->FindDepoDetail($siteid, $isfound);       
            if ($result === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $result, '', true));
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    // function storedepo(DepoRequest $request, $rocode)
    // {
    //     try {
    //         $isfound = true;
    //         $issaved = true;
    //         $wantreturn = false;
    //         $params = $request->except('_method', '_token');
    //         $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
    //         $message = '';
    //         if (count($site) == 0 && $this->issuccess) {
    //             return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
    //         } elseif (count($site) == 0 && !$this->issuccess) {
    //             return response($this->GenerateResponse(500), 500);
    //         } else {
    //             for ($i = 0; $i < count($params); $i++) {
    //                 $code = 200;
    //                 $data = $params[$i];
    //                 $data['Sid'] = $site['id'];
    //                 $data['Site_Id'] = $rocode;
    //                 $finddata = [
    //                     'Sid' => $site['id'],
    //                     'DepoNo' => $data['DepoNo']
    //                 ];
    //                 $depo = $this->depoMasterRepo->FindFirstByArgument($finddata, $isfound);
    //                 if (!$isfound) {
    //                     $code = 442;
    //                     $message = 'Depo No ' . $data['DepoNo'] . ' find failed';
    //                     break;
    //                 } elseif (count($depo) > 0 && $isfound) {
    //                     // update Depot
    //                     $data['Modified_Date'] = date('Y-m-d H:i:s');
    //                     $update = $this->depoMasterRepo->Update($depo['id'], $data, $issaved, $wantreturn);
    //                     if (!$issaved) {
    //                         $code = 501;
    //                         $message = "Model Exception : " . __METHOD__ . " exception for Depo id : " . $depo['id'] . " Depot update failed";
    //                         break;
    //                     }
    //                     $message = "Depot Updated Successfully";
    //                 } else {
    //                     //save Depot
    //                     $data['Created_Date'] = date('Y-m-d H:i:s');
    //                     $save = $this->depoMasterRepo->Save($data, $issaved, $wantreturn);
    //                     if ($save === null && !$issaved || !$issaved) {
    //                         $code = 501;
    //                         $message = "Model Exception : " . __METHOD__ . " exception saving depo";
    //                         break;
    //                     }
    //                     $message = "Depot Saved Successfully";
    //                 }
    //             }
    //             if ($code == 200) {
    //                 return response($this->GenerateResponse(200, [], $message), 200);
    //             } else {
    //                 return response($this->GenerateResponse($code, [], $message), $code);
    //             }
    //         }
    //     } catch (Exception $e) {
    //         $this->WriteGeneralException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }



}
