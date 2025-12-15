<?php

namespace App\Http\Controllers\API\MDU_App;

use App\Helper\DateTimeHelper;
use App\Helper\OrderNumberHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\MDU_APP\CreateOrderRequest;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\MDUOrderMaster\Methods\MduOrdermasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderMasterAPPController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $customerRepo;
    private $auditTrailsRepo;
    private $vehicleDetailsRepo;
    private $mduordermasterRepo;

    private $userRepo;
    public function __construct(
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UsersInterface $usersInterface,
        VehicleDetailsInterface $vehicleDetailsInterface,
        MduOrdermasterInterface $mduOrdermasterInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->userRepo = $usersInterface;
        $this->vehicleDetailsRepo = $vehicleDetailsInterface;
        $this->mduordermasterRepo = $mduOrdermasterInterface;
    }

    //Create MDU(Bowser) Order from Customer APP
    public function CreateCustomerOrder(CreateOrderRequest $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $issuccess = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $current_date = DateTimeHelper::ZambiaDateTime();
            $saveorderdata = [
                'Mduid' => null,
                'Mdu_No' => null,
                'Custid' => $params['custid'],
                'Product_No' => 1, //temp default set
                'Product_Name' => 'Diesel', //temp default set
                'Volume' => $params['volume'],
                'Amount' => '25.25' * $params['volume'],
                'Cust_Price' => 25.25, //temp default set
                'Vehicle_No' => $params['asset'],
                // 'Driver_Name' => $params['Driver_Name'],
                // 'Driver_No' => $params['Driver_No'],
                'Order_No' =>  OrderNumberHelper::GenerateMDUOrderNumber(),
                'OTP' => rand(100000, 999999),
                // 'Reference_No' => $params['Reference_No'],
                'OrderDate' => $params['date'],
                'Order_Json' => json_encode($params),
                'Asset_latitude' => $params['lat'],
                'Asset_longitude' => $params['long'],
                'Ismobileorder' => 1, // 0 = weborder , 1 = mobileorder
                'Status' => 0, // 0 = pending to map
                'Create_By' => 'MobileApp',
                'Create_Date' => date("Y-m-d H:i:s")
            ];
            $save = $this->mduordermasterRepo->Save($saveorderdata, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(442, [], 'Error While Order Save (CustomerId) :' . $params['custid']), 442);
            }
            //Audit Trails save
            $auditarray = [
                'Module' =>  'New MDUOrder',
                'Operation' => 'Save',
                'Created_By' => 'MobileApp',
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Orderno_' . $saveorderdata['Order_No'],
                'New_Value' =>  'Vol_' . $saveorderdata['Volume'] . '_Amt_' . $saveorderdata['Amount'] . '_Price_' . $saveorderdata['Cust_Price']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, ['status' => 200, 'orderdetails' => $saveorderdata], '', true), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch last Pending Order
    public function FetchLastPendingOrder(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            if (!isset($params['custid'])) {
                return response($this->GenerateResponse(442, [], 'Custid is required'), 442);
            }
            $isfound = true;
            $message = '';
            //ord_flag = 0 pending ,1 completed, 2 cancel
            $pendingord = [];
            $pendingord = $this->mduordermasterRepo->GetPendingOrderByCustid($params['custid'], $isfound);
            if ($pendingord == null) {
                return response($this->GenerateResponse(200, [], "No Order Found"), 200);
            }
            return response()->json($this->GenerateResponse(200, ['status' => 200, 'pendingorders' => $pendingord], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // 

    //Fetch last Pending Order
    public function FetchCustomerAllOrders(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            if (!isset($params['custid'])) {
                return response($this->GenerateResponse(442, [], 'Custid is required'), 442);
            }
            $isfound = true;
            $message = '';
            //ord_flag = 0 pending ,1 completed, 2 cancel
            $Orders = [];
            $Orders = $this->mduordermasterRepo->GetAllOrdersByCustid($params['custid'], $isfound);
            if ($Orders == null) {
                return response($this->GenerateResponse(200, [], "No Order Found"), 200);
            }
            return response()->json($this->GenerateResponse(200, ['status' => 200, 'orders' => $Orders], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
