<?php

namespace App\Http\Controllers\API\MDU_Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Exception;

class MDUCustVehicleController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $customerRepo;
    private $auditTrailsRepo;
    private $vehicleDetailsRepo;


    public function __construct(
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface,
        VehicleDetailsInterface $vehicleDetailsInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->vehicleDetailsRepo = $vehicleDetailsInterface;
    }

    //Get All MDU Customer Vehicle list for index page
    public function MDUCustomerVehicleIndex()
    {
        try {
            $isfound = true;
            $VehicleList = [];
            $VehicleList = $this->vehicleDetailsRepo->FindMDUCustomerVehicleIndex($isfound);
            return response()->json($this->GenerateResponse(200, ['MDUCustVehicleList' => $VehicleList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // find MDU Customer List for Create/update vehicle
    public function FindMDUCustomer()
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

    //Create MDU Customer Vehicle
    public function CreateMDUCustVehicle(Request $request)
    {
        try {
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $user = Auth::guard('webapi')->user();
            $username = $user->Login_Id;
            $current_date = date('Y-m-d H:i:s');
            $data = [];
            if (count($params) > 0) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
                $data['Driver_Name'] = $params['Driver_Name'];
                $data['Custid'] = $params['Customer_No'];

                //check for already exist vehicle 
                $prevrecord = $this->vehicleDetailsRepo->FindByArgument($data, $isfound);
                if (count($prevrecord) > 0) {
                    return response()->json($this->GenerateResponse(442, [], "Vehicle No " . $params['Vehicle_No'] . " is Already Exist....."), 442);
                }

                $data['Custid'] = $params['Customer_No'];
                $data['Vehicle_No'] = $params['Vehicle_No'];
                $data['Driver_Name'] = $params['Driver_Name'];
                $data['Driver_No'] = $params['Mobile_No'];
                $data['Capacity'] = $params['Capacity'];
                $data['Asset_latitude'] = $params['Asset_latitude'];
                $data['Asset_longitude'] = $params['Asset_longitude'];
                $data['Create_By'] = $username;
                $data['Create_Date'] = $current_date;

                $save = $this->vehicleDetailsRepo->Save($data, $isreturn, $issaved);
                if (!$save) {
                    return response($this->GenerateResponse(442, [], 'Error While Vehicle Save'), 442);
                }
                $auditarray = [
                    'Module' =>  'MDU CustVehicle',
                    'Operation' => 'Save',
                    'Created_By' => $username,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'CustId ' . $data['Custid'],
                    'New_Value' => 'VehicleNo ' . $data['Vehicle_No']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], "Vehicle " . $params['Vehicle_No'] . " Saved SuccessFully..."), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch row for update
    public function FetchMDUCustomerVehicleById($Rowid)
    {
        $isfound = true;
        try {
            $data = [];
            $finddata = ['id' => $Rowid];
            //get data for Search            
            $data = $this->vehicleDetailsRepo->FindFirstByArgument($finddata, $isfound);
            return response()->json($this->GenerateResponse(200, ['VehicleRow' => $data], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Delete MDU Customer Vehicle
    public function DeleteMDUCustVehicle($Rowid)
    {
        try {
            $user = Auth::guard('webapi')->user();
            $delete = $this->vehicleDetailsRepo->DeleteVehicle($Rowid);
            if ($delete == true) {
                $auditarray = [
                    'Module' =>  'MDU CustVehicle',
                    'Operation' => 'Delete',
                    'Created_By' => $user->Login_Id,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'id_ ' . $Rowid,
                ];
                $isreturn = true;
                $issaved = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], 'Vehicle Deleted SuccessFully.'), 200);
            } else {
                return response($this->GenerateResponse(442, [], 'Unable To Delete Vehicle !'), 442);
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }


    //Update MDU Customer Vehicle
    public function UpdateMDUCustVehicle(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $user = Auth::guard('webapi')->user();
            $params = $request->except('_method', '_token');
            $updatedata = [
                'Vehicle_No' => $params['Vehicle_No'],
                'Driver_Name' => $params['Driver_Name'],
                'Driver_No' => $params['Mobile_No'],
                'Capacity' => $params['Capacity'],
                'Asset_latitude' => $params['Asset_latitude'],
                'Asset_longitude' => $params['Asset_longitude'],
            ];
            $update = $this->vehicleDetailsRepo->Update($params['id'], $updatedata, $issaved, $isreturn);
            if (!$issaved) {
                DB::rollBack();
                throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
            }
            $auditarray = [
                'Module' =>  'MDU CustVehicle',
                'Operation' => 'Update',
                'Created_By' => $user->Login_Id,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'id_' . $params['id'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], 'MDU Customer Vehicle Updated SuccessFully'), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
