<?php

namespace App\ORM_Model\VehicleDetails\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\VehicleDetails\Vehicle_Details;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;


class VehicleDetailsRepo extends BaseRepository implements VehicleDetailsInterface
{
    public function __construct(Vehicle_Details $Vehicle_Details)
    {
        parent::__construct($Vehicle_Details);
        $this->table = $Vehicle_Details;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if (array_key_exists('Custid', $params)) {
                $data['Custid'] = $params['Custid'];
            }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Driver_Name', $params)) {
                $data['Driver_Name'] = $params['Driver_Name'];
            }
            if (array_key_exists('Driver_No', $params)) {
                $data['Driver_No'] = $params['Driver_No'];
            }
            if (array_key_exists('Vehicle_JSon', $params)) {
                $data['Vehicle_JSon'] = $params['Vehicle_JSon'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Capacity', $params)) {
                $data['Capacity'] = $params['Capacity'];
            }
            if (array_key_exists('Asset_latitude', $params)) {
                $data['Asset_latitude'] = $params['Asset_latitude'];
            }
            if (array_key_exists('Asset_longitude', $params)) {
                $data['Asset_longitude'] = $params['Asset_longitude'];
            }

            if ($isreturn) {
                $records = $this->CreateRecord($data, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($data);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                }
                return null;
            }
        } catch (VehicleDetailsExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {

            if (array_key_exists('Custid', $params)) {
                $data['Custid'] = $params['Custid'];
            }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Driver_Name', $params)) {
                $data['Driver_Name'] = $params['Driver_Name'];
            }
            if (array_key_exists('Driver_No', $params)) {
                $data['Driver_No'] = $params['Driver_No'];
            }
            if (array_key_exists('Vehicle_JSon', $params)) {
                $data['Vehicle_JSon'] = $params['Vehicle_JSon'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Capacity', $params)) {
                $data['Capacity'] = $params['Capacity'];
            }
            if (array_key_exists('Asset_latitude', $params)) {
                $data['Asset_latitude'] = $params['Asset_latitude'];
            }
            if (array_key_exists('Asset_longitude', $params)) {
                $data['Asset_longitude'] = $params['Asset_longitude'];
            }
            if ($isreturn) {
                $records = $this->UpdateTapRecord($data, $primarykey, $issaved);
                if (!$issaved && $records === null) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Tap Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->UpdateRecord($data, $primarykey);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Record) failed");
                }
                return null;
            }
        } catch (VehicleDetailsExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Search Record with primary key but no model not found exception
     * @return null|array
     */
    public final function Search($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->Find($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new Exception("Exception thrown : " . static::class . " Model Search (Find) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Search First record with any arguments
     * @return null|array
     */
    public function FindFirstByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindFirst($data);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    /**
     * Search record with any arguments
     * @return null|array
     */
    public function FindByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindBy($data);
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Get  vehicle list 
    public function GetVehicleList($divisionlist, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $role = $user->Role_Id;
            $loginid = $user->Login_Id;
            // $records = $this->table::join("Customer_Details", "Vehicle_Details.Custid", "=", "Customer_Details.id")
            //     ->where("Customer_No", $user)
            //     ->Get([
            //         'Vehicle_Details.id',
            //         'Custid',
            //         'Customer_Details.Customer_Name as customer_name',
            //         'Vehicle_No',
            //         'Driver_Name',
            //         'Driver_No',
            //         'Vehicle_Details.Create_By',
            //         'Vehicle_Details.Create_Date'
            //     ]);

            $query = $this->table
                ::join("Customer_Details", "Vehicle_Details.Custid", "=", "Customer_Details.id");

            if ($role == 5) {
                $query->where("Customer_No", $loginid);
            }
            if (is_array($divisionlist)) {
                $query = $query->whereIn('Customer_Details.Country', $divisionlist);
            }

            $records = $query->orderBy('Customer_Details.Customer_No')
                ->paginate(100, [
                    'Vehicle_Details.id',
                    'Custid',
                    'Customer_Details.Customer_No as customer_no',
                    'Customer_Details.Customer_Name as customer_name',
                    'Vehicle_No',
                    'Driver_Name',
                    'Driver_No',
                    'Vehicle_Details.Create_By',
                    'Vehicle_Details.Create_Date'
                ]);

            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //get vehicle list by cust 
    public function getVehicleByCustId($custid, bool &$isfound = true): array
    {
        try {
            // $user = Auth::guard('admin')->user();
            // $role = $user->Role_Id;
            $records = $this->table->where("Custid", $custid)
                ->whereNotNull("Vehicle_No")
                ->get([
                    'Vehicle_Details.id',
                    'Vehicle_No'
                ]);

            // if ($role == 5) {
            // $query->where("Custid", $custid);
            // }

            // $records = $query->get([
            //     'Vehicle_Details.id',
            //     'Vehicle_No'
            // ]);

            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //get driver info by vehicle
    public function getDriverByVehicleId($vehicleid, bool &$isfound = true): array
    {
        try {

            $records = $this->table->where("id", $vehicleid)->get([
                'Driver_Name',
                'Driver_No'
            ]);

            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //get data for Search GetSearchVehicleData
    public function GetSearchVehicleData($divisionlist, $list, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $role = $user->Role_Id;
            $loginid = $user->Login_Id;
            $result = $this->table::join("Customer_Details", "Vehicle_Details.Custid", "=", "Customer_Details.id");
            if ($role == 5) {
                $result = $result->where("Customer_No", $loginid);
            }
            if (is_array($divisionlist)) {
                $result = $result->whereIn('Customer_Details.Country', $divisionlist);
            }
            $result = $result->where(function ($query) use ($list) {
                $query->where('Customer_Details.Customer_No', 'Ilike', '%' . $list . '%')
                    ->orWhere('Customer_Details.Customer_Name', 'Ilike', '%' . $list . '%')
                    ->orWhere('Vehicle_Details.Vehicle_No', 'Ilike', '%' . $list . '%');
            })
                ->orderBy('Customer_Details.Customer_No')
                ->get(
                    [
                        'Vehicle_Details.id',
                        'Custid',
                        'Customer_Details.Customer_No as customer_no',
                        'Customer_Details.Customer_Name as customer_name',
                        'Vehicle_No',
                        'Driver_Name',
                        'Driver_No',
                        'Vehicle_Details.Create_By',
                        'Vehicle_Details.Create_Date'
                    ]
                );
            if ($result) {
                return $result->toArray();
            }
            return [];
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    //For Order Fetch all driver details for certain customer
    public function getDriverByCustId($params, bool &$isfound = true): array
    {
        try {
            $custid = $params['Cust_Id'];
            $records = $this->table->distinct('Driver_Name')
                ->where("Custid", $custid)
                ->whereNotNull("Driver_Name")
                ->whereNotNull("Driver_No")
                ->get([
                    'Driver_Name',
                    'Driver_No'
                ]);

            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }


    //Delete Vehicle
    public function DeleteVehicle($vehiclerowid): bool
    {
        try {
            $delete = $this->table->where('id', $vehiclerowid)->delete();
            if ($delete == 1) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false;
        }
    }

    //MDU Customer Vehicle list
    public function FindMDUCustomerVehicleIndex(bool &$isfound = true): array
    {
        try {
            $records = $this->table::join('Customer_Details', 'Vehicle_Details.Custid', '=', 'Customer_Details.id')
                ->whereIn('Customer_Details.Ismducustomer', [1]) //1 => mdu customer
                ->paginate(100, [
                    'Vehicle_Details.id',
                    'Custid',
                    'Customer_Details.Customer_No as customer_no',
                    'Customer_Details.Customer_Name as customer_name',
                    'Vehicle_No',
                    'Driver_Name',
                    'Driver_No',
                    'Vehicle_Details.Create_By',
                    'Vehicle_Details.Create_Date'
                ]);
            if ($records == []) {
                return [];
            } else {
                return $records->toarray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
}
