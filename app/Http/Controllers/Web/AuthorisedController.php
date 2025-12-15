<?php

namespace App\Http\Controllers\Web;

use App\Helper\APIHelper;
use App\Helper\CustomerAuthorisedHelper;
use App\Helper\MemberHelper;
use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessageJob;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CountryList\Methods\CountryListInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\DistrictList\Methods\DistrictListInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\ORM_Model\UserMaster\Methods\UserMasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;


class AuthorisedController extends Controller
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
    private $customerRepo;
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
        CustomerDetailsInterface $customerDetailsInterface,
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
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }


    //Authorised for index
    public function getAuthorised()
    {
        try {
            $isfound = true;
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country  
            $userarr = $this->userRepo->SelectAuthorised($divisionlist, $isfound);
            if ($userarr === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $userarr, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get Customer list
    public function getcustomer()
    {
        try {
            $isfound = true;
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country  
            $customer = $this->customerRepo->GetCustomerList($divisionlist, $isfound);
            if ($customer === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $customer, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Authorised Create
    public function createAuthorised(Request $request)
    {
        $isfound = true;
        $issaved = true;
        $isreturn = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            $Customer_Authorised = $this->userRepo->GetCustomerAuthorised($params, $isfound);
            $Finddata = [
                'Customer_No' => $params['Customer_Details']['Customer_No'],
                'lastCustomer_Authorised' => $Customer_Authorised[0]['Customer_No'],
            ];
            // Generate the Customer_Authorised using the Customer_AuthorisedHelper
            $generatedAuthorisedNo = CustomerAuthorisedHelper::GenrateCustomerAuthorisedNo($Finddata);
            $savedata = [
                'Name' => $params['firstName'],
                'Login_Id' => $generatedAuthorisedNo,
                'Access' => $generatedAuthorisedNo,
                'password' => Hash::make($generatedAuthorisedNo),
                'Email' => $params['lastName'],
                'Role_Id' => 7,
                'User_Type' => 7,
                'Mobile_No' => $params['Mobile_No'],
                'Create_By' => Auth::guard('admin')->user()->Login_Id,
                'Create_Date' => date('Y-m-d H:i:s'),
                'Custid' => $params['Customer_Details']['id']
            ];
            $save = $this->userRepo->Save($savedata, $issaved, $isreturn);
            $templogin_Id = $save['Login_Id'];
            if ($save && $issaved) {
                $userid = $save['id'];
                $sids = explode(',', $params['Customer_Details']['Sid']);

                foreach ($sids as $sid) {
                    $data = [
                        'User_Id' => $userid,
                        'Sid' => $sid
                    ];
                    $exists = $this->siteAccessRepo->FindByArgument($data, $isfound);

                    if (!$exists) {
                        $save = $this->siteAccessRepo->SaveSiteAccess($userid, trim($sid));
                    }
                }
                if ($save !== true || !$issaved) {
                    throw new Exception("Error saving user site access.");
                }
                if ($params['Mobile_No'] != null) {
                    $datawp = [
                        'Auth_Name' => $savedata['Name'], //get value from updateorder
                        'Username' => $savedata['Login_Id'], //get value from updateorder
                        'Password' => $savedata['Login_Id'],
                        'Mobile_No' => $savedata['Mobile_No'],
                        'Customer_Name' => $params['Customer_Details']['Customer_Name']
                    ];
                    $type = 3; // for Authorized Person
                    if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                        // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                        //New developed using queue send wpmsg(Gaurav (04032025))
                        // Dispatch Wp message job to the queue
                        SendWhatsAppMessageJob::dispatch($type, $datawp);
                    }
                }
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'Authorised Create',
                    'Operation' => 'Save',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'AuthorisedId_' . $savedata['Login_Id'],
                    'Old_Value' => 'CustomerNo_' . $Finddata['Customer_No'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "Authorised " . $templogin_Id . " Created Successfully..."), 200);
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get primary Authorised by id
    public function getprimaryAuthorised($id)
    {
        $isfound = true;
        try {
            $user = $this->userRepo->SearchOrFail($id, $isfound);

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

    //update Authorised
    public function updateAuthorised(Request $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id', 'Confirm_Password');
            $data = [
                'Name' => $params['firstName'],
                'Role_Id' => 7,
                'User_Type' => 7,
                'Mobile_No' => $params['Mobile_No'],
                'Create_By' => Auth::guard('admin')->user()->Login_Id,
                'Create_Date' => date('Y-m-d H:i:s')
            ];
            $update = $this->userRepo->Update($id, $data, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " user update failed");
            } else {
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'Authorised Update',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'UpdRowId_' . $id,
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response($this->GenerateResponse(200, [], "Authorised detail updated successfully"), 200);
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

    //Authorised Delete
    public function deleteAuthorised($RowId)
    {
        $isfound = true;
        $issaved = true;
        $removecount = 0;
        try {
            $user = $this->userRepo->SearchOrFail($RowId, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for User Id : " . $RowId);
            } else {
                $delete = $this->userRepo->DeleteUser($user['id'], $isfound, $removecount);
                $delete = $this->siteAccessRepo->DeleteSiteAccess($user['id']);
                if (!$delete) {
                    return response($this->GenerateResponse(442, [], 'Authorised Delete Operation Faild Please Try Again..'), 442);
                }
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'Authorised Delete',
                    'Operation' => 'Delete',
                    'Created_By' => Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'Authorised_' . $user['Login_Id'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response($this->GenerateResponse(200, [], 'Authorised Deleted SuccessFully..'), 200);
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

    //using Excel Upload Authorized Person Save/Update
    public function UploadAuthorisedPersonExcel(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');
            if (!is_array($params) || empty($params)) {
                return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
            }
            foreach ($params as $authorizedata) {
                // Ensure that required fields exist
                if (!isset($authorizedata['Customer_No'], $authorizedata['Name'], $authorizedata['Login_Id'], $authorizedata['Password'], $authorizedata['Email'], $authorizedata['Mobile_No'])) {
                    $responses[] = $this->GenerateResponse(442, [], "Missing required fields in input data.");
                    continue;
                }
                $cust_no = ['Customer_No' => $authorizedata['Customer_No']];
                $Custid = $this->customerRepo->FindFirstByArgument($cust_no, $isfound);
                // Skip this Authorized if customer is not found
                if (empty($Custid) || !isset($Custid['id'])) {
                    // $responses[] = $this->GenerateResponse(442, [], "Customer Number " . $authorizedata['Customer_No'] . " not found. Skipping Authorized " . $authorizedata['Login_Id']);
                    continue;
                }
                //Now Find Authorize Person in user Table if found then update otherwise save

                $Findfirstauthorized = ['Login_Id' => $authorizedata['Login_Id'], 'Role_Id' => 7];
                $FindAuthorized = $this->userRepo->FindFirstByArgument($Findfirstauthorized, $isfound);
                if ($FindAuthorized) {
                    // continue; //temp skip
                    //if data Found then update
                    $updateauthorizedata = [
                        'Name' => $authorizedata['Name'],
                        'Login_Id' => $authorizedata['Login_Id'],
                        'Access' =>  $authorizedata['Password'],
                        'password' => Hash::make($authorizedata['Password']),
                        'Email' => $authorizedata['Email'],
                        'Role_Id' => 7,
                        'User_Type' => 7,
                        'Mobile_No' => $authorizedata['Mobile_No'],
                        'Create_By' => Auth::guard('admin')->user()->Login_Id,
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Custid' => $Custid['id']
                    ];
                    $update = $this->userRepo->Update($FindAuthorized['id'], $updateauthorizedata, $issaved, $isreturn);
                    if ($update && $issaved) { //add in audit trails table
                        $auditarray = [
                            'Module' =>  'Authorised Excel',
                            'Operation' => 'Update',
                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'New_Value' => 'AuthorisedId_' . $authorizedata['Login_Id'],
                            'Old_Value' => 'CustomerNo_' . $authorizedata['Customer_No'],
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        DB::commit();
                    }
                } else {
                    //save authorize person
                    $saveauthorizedata = [
                        'Name' => $authorizedata['Name'],
                        'Login_Id' => $authorizedata['Login_Id'],
                        'Access' =>  $authorizedata['Password'],
                        'password' => Hash::make($authorizedata['Password']),
                        'Email' => $authorizedata['Email'],
                        'Role_Id' => 7,
                        'User_Type' => 7,
                        'Mobile_No' => $authorizedata['Mobile_No'],
                        'Create_By' => Auth::guard('admin')->user()->Login_Id,
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Custid' => $Custid['id']
                    ];
                    $save = $this->userRepo->Save($saveauthorizedata, $issaved, $isreturn);
                    if ($save && $issaved) {
                        $userid = $save['id'];
                        $sids = explode(',', $Custid['Sid']);

                        foreach ($sids as $sid) {
                            $data = [
                                'User_Id' => $userid,
                                'Sid' => $sid
                            ];
                            $exists = $this->siteAccessRepo->FindByArgument($data, $isfound);

                            if (!$exists) {
                                $save = $this->siteAccessRepo->SaveSiteAccess($userid, trim($sid));
                            }
                        }
                        if ($save !== true || !$issaved) {
                            throw new Exception("Error saving user site access.");
                        }
                        //add in audit trails table
                        $auditarray = [
                            'Module' =>  'Authorised Excel',
                            'Operation' => 'Save',
                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'New_Value' => 'AuthorisedId_' . $authorizedata['Login_Id'],
                            'Old_Value' => 'CustomerNo_' . $authorizedata['Customer_No'],
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        DB::commit();
                    }
                }
            }
            return response()->json($this->GenerateResponse(200, [], "Authorized Person File Upload successfully."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response()->json($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
}
