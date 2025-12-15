<?php

namespace App\Http\Controllers\API\MDU_Web;

use App\Helper\CustomerHelper;
use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerTemp\Methods\CustomerTempInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MDUCustomerController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $customerRepo;
    private $auditTrailsRepo;
    private $customerTempRepo;

    private $userRepo;
    public function __construct(
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UsersInterface $usersInterface,
        CustomerTempInterface $customerTempInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->userRepo = $usersInterface;
        $this->customerTempRepo = $customerTempInterface;
    }

    //Get All MDU customer list for index page
    public function GetMDUCustomerIndex()
    {
        try {
            $isfound = true;
            $CustomerList = [];
            $CustomerList = $this->customerRepo->FindMDUCustomerIndex($isfound);
            return response()->json($this->GenerateResponse(200, ['CustomerList' => $CustomerList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get Customer_No from Customer_Details Table
    public function GetCustomerno()
    {
        try {
            $isfound = true;
            $Customerno = [];
            $Customerno = $this->customerRepo->GetCustomerno($isfound);

            // Generate the Customer_No using the CustomerHelper
            $generatedCustomerNo = CustomerHelper::GenrateCustomerNo($Customerno);

            return response()->json($this->GenerateResponse(200, ['Customerno' => $generatedCustomerNo], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create MDU Customer
    public function CreateMDUCustomer(Request $request)
    {

        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');

            $customer = ['Customer_No' => $params['Customer_No']];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);

            if ($FindCustomerNo) {
                return response()->json($this->GenerateResponse(442, [], "Customer No " . $params['Customer_No'] . " Already Exists..."), 442);
            }
            $params['Create_By'] = Auth::guard('webapi')->user()->Name;
            $params['Create_Date'] = date('Y-m-d H:i:s');
            $params['Sid'] = 1; //set default 1 (because it is notnull field)
            $params['Ismducustomer'] = 1; //set default 1 (because it is MDU Customer)

            if ($params['Customer_Type'] == 'Credit') {
                //we store negative value in customer_amount when customer is credit
                $params['Customer_Amount'] = (-1) * $params['Customer_Amount'];
            }

            $savecustomer = $this->customerRepo->Save($params, $issaved);
            if ($savecustomer && $issaved) {
                $savedata = [
                    'Name' => $params['Customer_No'],
                    'Login_Id' => $params['Customer_No'],
                    'Access' => $params['Customer_No'],
                    'password' => Hash::make($params['Customer_No']),
                    'Email' => $params['Email'],
                    'Role_Id' => 8, //MDU Customer
                    'User_Type' => 8, //MDU Customer
                    'Custid' => $savecustomer['id'],
                    'Create_By' => $params['Create_By'],
                    'Create_Date' => $params['Create_Date'],
                ];
                $saveuser = $this->userRepo->Save($savedata, $issaved, $isreturn);

                // $issaved = true;
                // //Set approve flag in custtemp table
                // $Custsavedata = [
                //     'Name' => $params['Customer_Name'],
                //     'Isapprove' => 2, //Approved
                //     'Mobile_No' => $params['Mobile_No'],
                //     'Cust_Json1' => json_encode($params),
                //     'Create_Date' => date('Y-m-d H:i:s'),
                // ];
                // $updateFlag = $this->customerTempRepo->Save($Custsavedata, $issaved, $isreturn);
                // if (!$issaved) {
                //     return response()->json($this->GenerateResponse(442, [], "Please Try again Later.."), 442);
                // }
                if ($saveuser && $issaved) {
                    //add in audit trails table
                    $auditarray = [
                        'Module' =>  'MDUCustomer Create',
                        'Operation' => 'Save',
                        'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], "MDU Customer " . $params['Customer_Name'] . " Created Successfully..."), 200);
                }
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    // Fetch Customer Record For Update by id 
    public function FetchMDUCustomerById($RowId)
    {
        $isfound = true;
        try {
            $FindCustomer = [];
            $findRow = ['id' => $RowId];
            $FindCustomer = $this->customerRepo->FindFirstByArgument($findRow, $isfound);
            if ($FindCustomer) {
                return response()->json($this->GenerateResponse(200, ['CustomerRow' => $FindCustomer], '', true), 200);
            }
            return response()->json($this->GenerateResponse(442, [], "Customer id " . $RowId . " Not Found..."), 442);
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    //Update MDU Customer
    public function UpdateMDUCustomer(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');
            $params['Modified_By'] = Auth::guard('webapi')->user()->Name;
            $params['Modified_Date'] = date('Y-m-d H:i:s');
            if ($params['Customer_Type'] == 'Credit') {
                //we store negative value in customer_amount when customer is credit
                $params['Customer_Amount'] = (-1) * $params['Customer_Amount'];
            }
            $updatecustomer = $this->customerRepo->Update($params['rowid'], $params, $issaved, $isreturn);
            if ($updatecustomer && $issaved) {
                //add in audit trails table
                $auditarray = [
                    'Module' =>  'MDUCustomer Update',
                    'Operation' => 'Update',
                    'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s'),
                    'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "MDU Customer " . $params['Customer_Name'] . " Updated Successfully..."), 200);
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    //Delete MDU Customer
    public function DeleteMDUCustomer($Rowid)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $findRow = ['id' => $Rowid];
            $FindCustomer = $this->customerRepo->FindFirstByArgument($findRow, $isfound);
            if (!$FindCustomer || !$isfound) {
                throw new Exception("MDUCustomer not found with ID: " . $Rowid);
            }
            $findby = [
                'Login_Id' => $FindCustomer['Customer_No'],
                'Role_Id' => 8 //For MDUCustomer
            ];
            $user = $this->userRepo->FindFirstByArgument($findby, $isfound);
            // Delete the customer
            $deleteCustomer = $this->customerRepo->DeleteCustomer($FindCustomer['id'], $isfound, $removecount = 0);
            if (!$deleteCustomer) {
                DB::rollback();
                return response($this->GenerateResponse(442, [], 'Customer delete operation failed. Please try again.'), 442);
            }
            // Delete all attendants for the customer if user exists
            if ($deleteCustomer == true) {
                $deleteAllCustid = $this->userRepo->DeleteUserByCustid($user['Custid']);
            }
            //add in audit trails table
            $auditarray = [
                'Module' =>  'MDUCustomer Delete',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('webapi')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'CustomerNo_' . $FindCustomer['Customer_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response($this->GenerateResponse(200, [], 'MDUCustomer deleted successfully.'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    // Active and Inactive MDUCustomer
    public function MDUCustomerenabledisable(Request $request)
    {
        $isreturn = true;
        $issaved = true;
        try {
            $params = $request->except('_method', '_token');
            $primarykey = (int)$params['id'];
            $Status['Status'] = $params['status'];
            $updatecustomer = $this->customerRepo->Update($primarykey, $Status, $issaved, $isreturn);
            $message =   $params['status'] == "InActive" ?   'User Inactive successfully' : 'User Active successfully';
            if ($updatecustomer) {
                $auditarray = [
                    'Module' => "MDUCustomer",
                    'Operation' => $params['status'] == "Active" ?   "User Active" : "User Inactive",
                    'Old_Value' => 'Custid_' . $params['id'],
                    'New_Value' => $params['status'],
                    'Created_By' =>  Auth::guard('webapi')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s')
                ];
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], $message), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
