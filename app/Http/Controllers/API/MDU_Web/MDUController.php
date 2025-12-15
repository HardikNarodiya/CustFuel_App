<?php

namespace App\Http\Controllers\API\MDU_Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\MDUMaster\Methods\MduMasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class MDUController extends Controller
{

    use OtherTrait;
    private $issuccess = true;
    private $mduMasterRepo;
    private $auditTrailsRepo;
    private $userRepo;
    private $divisionListRepo;

    public function __construct(
        MduMasterInterface $mduMasterInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UsersInterface $usersInterface,
        DivisionListInterface $divisionListInterface
    ) {
        $this->mduMasterRepo = $mduMasterInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->userRepo = $usersInterface;
        $this->divisionListRepo = $divisionListInterface;
    }


    //Get All MDU list for index page
    public function GetMDUIndex()
    {
        try {
            $isfound = true;
            $MduDataList = [];
            $MduDataList = $this->mduMasterRepo->FindMDUIndex($isfound);
            return response()->json($this->GenerateResponse(200, ['MduDataList' => $MduDataList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Fetch Country(Division_List)    
    public function FetchCountryList()
    {
        try {
            $isfound = true;
            $division = [];
            $division = $this->divisionListRepo->Select($isfound);
            if ($division === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['CountryList' => $division], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create MDU
    public function CreateMDUData(Request $request)
    {

        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');

            $Findmdu = ['Mdu_No' => $params['Mdu_No']];
            $MDU = $this->mduMasterRepo->FindFirstByArgument($Findmdu, $isfound);

            if ($MDU) {
                return response()->json($this->GenerateResponse(442, [], "MDU No " . $params['Mdu_No'] . " Already Exists..."), 442);
            }
            $params['Create_By'] = Auth::guard('webapi')->user()->Name;
            $params['Createdate'] = date('Y-m-d H:i:s');
            $params['Create_Date'] = date('Y-m-d H:i:s');
            $savecustomer = $this->mduMasterRepo->Save($params, $issaved);
            if ($savecustomer && $issaved) {
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'MDU Create',
                    'Operation' => 'Save',
                    'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'MduNo_' . $params['Mdu_No'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "New MDU " . $params['Mdu_No'] . " Created Successfully..."), 200);
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }


    // Fetch MDU Record For Update by id 
    public function FetchMDUById($RowId)
    {
        $isfound = true;
        try {
            $FindMDU = [];
            $findRow = ['id' => $RowId];
            $FindMDU = $this->mduMasterRepo->FindFirstByArgument($findRow, $isfound);
            if ($FindMDU) {
                return response()->json($this->GenerateResponse(200, ['MDURow' => $FindMDU], '', true), 200);
            }
            return response()->json($this->GenerateResponse(442, [], "MDU id " . $RowId . " Not Found..."), 442);
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    //Update MDU
    public function UpdateMDUData(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');
            $params['Modified_By'] = Auth::guard('webapi')->user()->Name;
            $params['Modified_Date'] = date('Y-m-d H:i:s');
            $updatecustomer = $this->mduMasterRepo->Update($params['rowid'], $params, $issaved, $isreturn);
            if ($updatecustomer && $issaved) {
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'MDU Update',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'MduNo_' . $params['Mdu_No'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "MDU " . $params['Mdu_No'] . " Updated Successfully..."), 200);
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
    //Delete MDU Customer
    public function DeleteMDU($Rowid)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $findRow = ['id' => $Rowid];
            $FindMDU = $this->mduMasterRepo->FindFirstByArgument($findRow, $isfound);
            if (!$FindMDU || !$isfound) {
                throw new Exception("MDU not found with ID: " . $Rowid);
            }
            $removecount = 0;
            // Delete the mdu
            $deleteMDU = $this->mduMasterRepo->Remove($FindMDU['id'], $isfound, $removecount);
            if (!$deleteMDU) {
                DB::rollback();
                return response($this->GenerateResponse(442, [], 'MDU delete operation failed. Please try again.'), 442);
            }
            //add in audit trails table
            $auditarray = [
                'Module' =>  'MDU Delete',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'MDUNo_' . $FindMDU['Mdu_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response($this->GenerateResponse(200, [], 'MDU deleted successfully.'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
}
