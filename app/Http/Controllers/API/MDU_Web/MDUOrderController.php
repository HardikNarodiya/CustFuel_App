<?php

namespace App\Http\Controllers\API\MDU_Web;

use App\Helper\DateTimeHelper;
use App\Helper\OrderNumberHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\MDUMaster\Methods\MduMasterInterface;
use App\ORM_Model\MDUOrderMaster\Methods\MduOrdermasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\Tools\OtherTrait;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MDUOrderController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $customerRepo;
    private $auditTrailsRepo;
    private $vehicleDetailsRepo;
    private $mduordermasterRepo;
    private $mduMasterRepo;

    private $userRepo;
    public function __construct(
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UsersInterface $usersInterface,
        VehicleDetailsInterface $vehicleDetailsInterface,
        MduOrdermasterInterface $mduOrdermasterInterface,
        MduMasterInterface $mduMasterInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->userRepo = $usersInterface;
        $this->vehicleDetailsRepo = $vehicleDetailsInterface;
        $this->mduordermasterRepo = $mduOrdermasterInterface;
        $this->mduMasterRepo = $mduMasterInterface;
    }

    //MDU list (MDU Order)
    public function FetchMDUList()
    {
        try {
            $isfound = true;
            $MduList = [];
            $MduList = $this->mduMasterRepo->FetchMDUList($isfound);
            return response()->json($this->GenerateResponse(200, ['MDUList' => $MduList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // find MDU Customer List for Create Order
    public function FetchMDUCustomerlist()
    {
        try {
            $isfound = true;
            $CustomerList = [];
            $CustomerList = $this->customerRepo->FindMDUCustomerList($isfound);
            return response()->json($this->GenerateResponse(200, ['MDUCustomerList' => $CustomerList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch vehicle list by customer
    public function FetchMDUCustVehiclelist($custid)
    {
        try {
            $isfound = true;
            $vehicles = [];
            $vehicles  = $this->vehicleDetailsRepo->getVehicleByCustId($custid, $isfound);

            return response()->json($this->GenerateResponse(200, ['VehicleList' => $vehicles], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //For use in Create MDU Order
    public function FetchMDUCustDriverlist($custid)
    {
        try {
            $isfound = true;
            $params = ['Cust_Id' => $custid];
            $driver = [];
            $driver  = $this->vehicleDetailsRepo->getDriverByCustId($params, $isfound);

            return response()->json($this->GenerateResponse(200, ['DriverInfo' => $driver], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create MDU Order    
    public function CreateMDUOrder(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $issuccess = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('webapi')->user();
            $saveorderdata = [
                'Custid' => $params['Custid'],
                'Product_No' => $params['Product_No'],
                'Product_Name' => $params['Product_Name'],
                'Volume' => $params['Volume'],
                'Amount' => $params['Amount'],
                'Cust_Price' => $params['Cust_Price'],
                'Vehicle_No' => $params['Vehicle_No'],
                'Driver_Name' => $params['Driver_Name'],
                'Driver_No' => $params['Driver_No'],
                'Order_No' =>  OrderNumberHelper::GenerateMDUOrderNumber(),
                'OTP' => rand(100000, 999999),
                'Reference_No' => $params['Reference_No'],
                'OrderDate' => $params['OrderDate'],
                'Create_By' => $user->Login_Id,
                'Create_Date' => date("Y-m-d H:i:s")
            ];
            $save = $this->mduordermasterRepo->Save($saveorderdata, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(442, [], 'Error While Order Save'), 442);
            }

            //Audit Trails save
            $auditarray = [
                'Module' =>  'New MDUOrder',
                'Operation' => 'Save',
                'Created_By' => $user->Login_Id,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Orderno_' . $saveorderdata['Order_No'],
                'New_Value' =>  'Vol_' . $saveorderdata['Volume'] . '_Amt_' . $saveorderdata['Amount'] . '_Price_' . $saveorderdata['Cust_Price']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $saveorderdata['Order_No'] . "<br><strong> OTP </strong>: " . $saveorderdata['OTP'] . "<br> Created Successfully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Index Table Data (MDU Order)
    public function FetchMDUOrderData()
    {
        try {
            $isfound = true;
            $orderList = [];
            $orderList = $this->mduordermasterRepo->FetchPendingOrders($isfound);
            return response()->json($this->GenerateResponse(200, ['MDUOrderList' => $orderList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Update MDU Data
    public function UpdateMDUOrder(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $user = Auth::guard('webapi')->user();
            $params = $request->except('_method', '_token');
            $primarykey = $params['id'];
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('webapi')->user();
            $updateorder = [
                "Custid" => $params['Custid'],
                "Product_No" => $params['Product_No'],
                "Product_Name" => $params['Product_Name'],
                "Volume" => $params['Volume'],
                "Amount" => $params['Amount'],
                "Reference_No" => $params['Reference_No'],
                "Cust_Price" => $params['Cust_Price'],
                "Vehicle_No" => $params['Vehicle_No'],
                "Driver_Name" => $params['Driver_Name'],
                "Driver_No" => $params['Driver_No'],
                "Modified_By" => $user->Login_Id,
                "Modified_Date" => $current_date,
            ];

            $updateOrd = $this->mduordermasterRepo->Update($primarykey, $updateorder, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(442, [], 'Error While Order Save'), 442);
            }
            $auditarray = [
                'Module' =>  'Processing MDUOrder',
                'Operation' => 'Update',
                'Created_By' => $user->Name,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Orderno_' . $params['Order_No'],
                'New_Value' => 'Vol_' . $params['Volume'] . '_Amt_' . $params['Amount'] . '_Price_' . $params['Cust_Price']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $params['Order_No'] . "<br><strong> OTP </strong>: " . $params['OTP'] . "<br> Updated Successfully..."), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Delete MDU Order
    public function DeleteMDUOrder($rowId)
    {
        try {
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('webapi')->user();
            $getorder = $this->mduordermasterRepo->Search($rowId, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(442, [], 'No Order found by id'), 442);
            }
            $updateOrd = [
                'Flag' => 3, //Order cancel
                'Modified_By' => $user->Login_Id,
                'Modified_Date' => $current_date
            ];
            $updateOrd = $this->mduordermasterRepo->Update($rowId, $updateOrd, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(442, [], 'Error While Order Cancel'), 442);
            }
            //Audit trails
            $auditarray = [
                'Module' =>  'Canceled MDUOrder',
                'Operation' => 'Cancel',
                'Created_By' => $user->Login_Id,
                'Created_Date' => $current_date,
                'Old_Value' => 'Orderno_' . $getorder['Order_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            return response()->json($this->GenerateResponse(200, [], 'Order Cancel Successfully..'), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Update MDU Data
    public function UpdateMapMDUToOrder(Request $request)
    {
        try {

            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $primarykey = $params['RowId'];
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('webapi')->user();
            $updateorder = [
                'Mduid' =>   $params['Mdu_id'],
                'Mdu_No' =>   $params['Mdu_No'],
                'Status' => 1, //Maped_Mdu
                "Modified_By" => $user->Login_Id,
                "Modified_Date" => $current_date,
            ];
            $updateOrd = $this->mduordermasterRepo->Update($primarykey, $updateorder, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(442, [], 'Error While Order Save'), 442);
            }
            $auditarray = [
                'Module' =>  'Map MDUOrder',
                'Operation' => 'Update',
                'Created_By' => $user->Name,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'OrderRowId_' . $params['RowId'],
                'New_Value' => 'MAP_Mdu ' . $params['Mdu_No']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $updateOrd['Order_No'] . "<br><strong> Bowser</strong>: " . $params['Mdu_No'] . "<br> Map Successfully..."), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
