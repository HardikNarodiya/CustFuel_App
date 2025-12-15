<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\User\Createuserrequest;
use App\Http\Requests\Web\User\Updateuserrequest;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\DistrictList\Methods\DistrictListInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class AttendantController extends Controller
{
    use OtherTrait;
    private $userroleRepo;
    private $pageListRepo;
    private $userRepo;
    private $siteAccessRepo;
    private $siteListRepo;
    private $divisionListRepo;
    private $districtListRepo;
    private $UsermasterRepo;
    private $auditTrailsRepo;

    public function __construct(
        UserroleInterface $userroleInterface,
        PageListInterface $pageListInterface,
        UsersInterface $userInterface,
        SiteAccessInterface $siteAccessInterface,
        SiteListInterface $siteListInterface,
        DivisionListInterface $divisionListInterface,
        DistrictListInterface $districtListInterface,
        UserMasterInterface $userMasterInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->userroleRepo = $userroleInterface;
        $this->pageListRepo = $pageListInterface;
        $this->userRepo = $userInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->siteListRepo = $siteListInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->districtListRepo = $districtListInterface;
        $this->UsermasterRepo = $userMasterInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }



    //Attendant index page
    public function getAttendant()
    {
        try {
            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $userarr = $this->UsermasterRepo->Select($sitelist, $isfound);
            if ($userarr === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            // $userarr = [];
            // foreach ($user as $val) {
            //     $usertype = '';
            //     if ($val['User_Type'] == 2) {
            //         $usertype = 'District User';
            //     } else if ($val['User_Type'] == 3) {
            //         $usertype = 'State User';
            //     } else if ($val['User_Type'] == 4) {
            //         $usertype = 'Dealer User';
            //     }
            //     $userarr[] = [
            //         'id' => $val['id'],
            //         'Name' => $val['Name'],
            //         'Login_Id' => $val['Login_Id'],
            //         'Role_Name' => $val['Role_Name'],
            //         'Email' => $val['Email'],
            //         'User_Type' => $usertype,
            //         'Create_By' => $val['Create_By']
            //     ];
            // }
            return response()->json($this->GenerateResponse(200, $userarr, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Attendant Create
    public function createAttendant(Request $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token', 'id');
            $data = [
                'Sid' => $params['Ro_Name']['Sid'],
                'Site_Id' => $params['Ro_Name']['Site_Id'],
                'First_Name' => $params['firstName'],
                'Last_Name' => $params['lastName'],
                'Tag_Id' => $params['TAGID'],
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s')
            ];
            $save = $this->UsermasterRepo->Save($data, $issaved, $wantreturn = true);
            if ($save === null && !$issaved || !$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception saving user");
            } else {
                //save auditrails
                $auditarray = [
                    'Sid' => $data['Sid'],
                    'Site_Id' => $data['Site_Id'],
                    'Module' =>  'Create Attendant',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'Name_' . $data['First_Name'],
                    // 'New_Value' => 
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "Attendant saved successfully"), 200);
            }
            // }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Attendant Get Primary by id
    public function getprimaryAttendant($id)
    {
        $isfound = true;
        try {
            $user = $this->UsermasterRepo->SearchOrFail($id, $isfound);

            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $user, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }
    //Attendant Update
    public function updateAttendant(Request $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            DB::beginTransaction();
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id', 'Confirm_Password');
            if (is_array($params['Ro_Name'])) {
                // If Ro_Name is an array, take Sid and Site_Id from Ro_Name array
                $Sid = $params['Ro_Name']['Sid'];
                $Site_Id = $params['Ro_Name']['Site_Id'];
            } else {
                // If Ro_Name is not an array, use the default values
                $Sid = $params['Sid'];
                $Site_Id = $params['Ro_Name'];
            }
            $data = [
                'Sid' => $Sid,
                'Site_Id' => $Site_Id,
                'First_Name' => $params['firstName'],
                'Last_Name' => $params['lastName'],
                'Tag_Id' => $params['TAGID'],
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s')
            ];
            // $params['password'] = Hash::make($params['password']);
            // $update = $this->userRepo->Update($id, $params, $issaved, $isreturn);
            $update = $this->UsermasterRepo->Update($id, $data, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " user update failed");
            } else {
                //save auditrails
                $auditarray = [
                    'Sid' => $Sid,
                    'Site_Id' => $Site_Id,
                    'Module' =>  'Update Attendant',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('admin')->user()->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'Name_' . $data['First_Name'],
                    // 'New_Value' => 
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "Attendant updated successfully"), 200);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }
    //Attendant Delete
    public function deleteAttendant($RowId)
    {
        $isfound = true;
        $issaved = true;
        $removecount = 0;
        try {
            DB::beginTransaction();
            $user = $this->UsermasterRepo->SearchOrFail($RowId, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for User Id : " . $RowId);
            } else {
                $delete = $this->UsermasterRepo->DeleteUser($user['id'], $isfound, $removecount);
                if (!$delete) {
                    return response($this->GenerateResponse(442, [], 'Attendant Delete Operation Faild Please Try Again..'), 442);
                }
                //save auditrails
                $auditarray = [
                    'Sid' => $user['Sid'],
                    'Site_Id' => $user['Site_Id'],
                    'Module' =>  'Delete Attendant',
                    'Operation' => 'Delete',
                    'Created_By' => Auth::guard('admin')->user()->Name,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'Name_' . $user['First_Name'],
                    // 'New_Value' => 
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], 'Attendant Deleted SuccessFully..'), 200);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }
}
