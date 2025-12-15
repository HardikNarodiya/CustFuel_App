<?php

namespace App\ORM_Model\MDUOrderMaster\Methods;

use App\ORM_Model\MDUOrderMaster\Mdu_Ordermaster;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MduOrdermasterRepo extends BaseRepository implements MduOrdermasterInterface
{
    public function __construct(Mdu_Ordermaster $mdu_ordermaster)
    {
        parent::__construct($mdu_ordermaster);
        $this->table = $mdu_ordermaster;
    }

    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if ($isreturn) {
                $records = $this->CreateRecord($params, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($params);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }


    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if ($isreturn) {
                $records = $this->UpdateTapRecord($params, $primarykey, $issaved);
                if (!$issaved && $records === null) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Tap Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->UpdateRecord($params, $primarykey);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    public final function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool
    {
        try {
            $isdelete = $this->Delete($primarykey, $isfound, $removecount);
            if (!$isdelete && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model Remove (Delete) failed");
            } else {
                if ($removecount === 0) {
                    return false;
                } else {
                    if ($isdelete && $removecount > 0) {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false;
        }
    }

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

    public final function SearchOrFail($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->FindOrFail($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model for Search Or Fail (Find or Fail) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    public final function SelectAll(bool &$isfound = true): ?array
    {
        try {
            $records = $this->Get($isfound);
            if ($records === null) {
                return null;
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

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

    //Fetch Pending Orders For Index Page
    public function FetchPendingOrders(bool &$isfound = true): array
    {
        try {
            $records = $this->table::join("Customer_Details", "Mdu_Ordermaster.Custid", "=", "Customer_Details.id")
                ->where("Mdu_Ordermaster.Flag", 0)->orderby("Mdu_Ordermaster.id", "DESC") //ord_flag = 0 pending ,1 completed, 3 cancel            
                ->Get([
                    'Mdu_Ordermaster.id',
                    'Mdu_Ordermaster.Mduid',
                    'Mdu_Ordermaster.Mdu_No',
                    'Mdu_Ordermaster.Custid',
                    'Customer_Details.Customer_No',
                    'Mdu_Ordermaster.Order_No',
                    'Mdu_Ordermaster.Product_No',
                    'Mdu_Ordermaster.Product_Name',
                    'Mdu_Ordermaster.Volume',
                    'Mdu_Ordermaster.Amount',
                    'Mdu_Ordermaster.Cust_Price',
                    'Mdu_Ordermaster.OTP',
                    'Mdu_Ordermaster.Vehicle_No',
                    'Mdu_Ordermaster.Driver_Name',
                    'Mdu_Ordermaster.Driver_No',
                    'Mdu_Ordermaster.Reference_No',
                    'Mdu_Ordermaster.OrderDate',
                    'Mdu_Ordermaster.Flag',
                    'Mdu_Ordermaster.Status',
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

    //Fetch pending order by custid limit 1
    public function GetPendingOrderByCustid($custid, bool &$isfound = true): array
    {
        try {
            $records = $this->table::join("Customer_Details", "Mdu_Ordermaster.Custid", "=", "Customer_Details.id")
                ->leftjoin("Mdu_Master", "Mdu_Ordermaster.Mduid", "=", "Mdu_Master.id")
                ->where('Custid', $custid)
                ->where("Mdu_Ordermaster.Flag", 0)->orderby("Mdu_Ordermaster.id", "DESC") //ord_flag = 0 pending ,1 completed, 3 cancel            
                ->First([
                    'Mdu_Ordermaster.id',
                    'Mdu_Ordermaster.Custid as custid',
                    'Mdu_Ordermaster.Mduid as mduid',
                    'Mdu_Ordermaster.Mdu_No as mduno',
                    'Customer_Details.Customer_No as customerno',
                    'Mdu_Ordermaster.Order_No as orderno',
                    'Mdu_Ordermaster.Product_No as productno',
                    'Mdu_Ordermaster.Product_Name as productname',
                    'Mdu_Ordermaster.Volume as volume',
                    'Mdu_Ordermaster.Amount as amount',
                    'Mdu_Ordermaster.Cust_Price as custprice',
                    'Mdu_Ordermaster.OTP as otp',
                    'Mdu_Ordermaster.Vehicle_No as vehicleno',
                    'Mdu_Ordermaster.Driver_Name as drivername',
                    'Mdu_Ordermaster.Driver_No as driverno',
                    'Mdu_Ordermaster.Reference_No as referenceno',
                    'Mdu_Ordermaster.OrderDate as orderdate',
                    'Mdu_Ordermaster.Flag as flag',
                    'Mdu_Ordermaster.Status as mdustatus',
                    'Mdu_Master.Latitude as mdulatitude',
                    'Mdu_Master.Longitude as mdulongitude',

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
    //Find All Orders of Customer  for app
    public function GetAllOrdersByCustid($custid, bool &$isfound = true): array
    {
        try {
            $records = $this->table::join("Customer_Details", "Mdu_Ordermaster.Custid", "=", "Customer_Details.id")
                ->leftjoin("Mdu_Master", "Mdu_Ordermaster.Mduid", "=", "Mdu_Master.id")
                ->where('Custid', $custid)
                ->where('Ismobileorder', 1) // 0 = weborder , 1 = mobileorder
                ->orderby("Mdu_Ordermaster.id", "DESC") //ord_flag = 0 pending ,1 completed, 3 cancel            
                ->get([
                    'Mdu_Ordermaster.id',
                    'Mdu_Ordermaster.Custid as custid',
                    'Mdu_Ordermaster.Mduid as mduid',
                    'Mdu_Ordermaster.Mdu_No as mduno',
                    'Customer_Details.Customer_No as customerno',
                    'Mdu_Ordermaster.Order_No as orderno',
                    'Mdu_Ordermaster.Product_No as productno',
                    'Mdu_Ordermaster.Product_Name as productname',
                    'Mdu_Ordermaster.Volume as volume',
                    'Mdu_Ordermaster.Amount as amount',
                    'Mdu_Ordermaster.Cust_Price as custprice',
                    'Mdu_Ordermaster.OTP as otp',
                    'Mdu_Ordermaster.Vehicle_No as vehicleno',
                    'Mdu_Ordermaster.Driver_Name as drivername',
                    'Mdu_Ordermaster.Driver_No as driverno',
                    'Mdu_Ordermaster.Reference_No as referenceno',
                    'Mdu_Ordermaster.OrderDate as orderdate',
                    'Mdu_Ordermaster.Flag as flag',
                    'Mdu_Ordermaster.Status as mdustatus',
                    'Mdu_Master.Latitude as mdulatitude',
                    'Mdu_Master.Longitude as mdulongitude',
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

    //For Driver App Api find pending order
    public function FindPendingOrdersForDriver($params, bool &$isfound = true): array
    {
        try {
            $records = $this->table::join("Customer_Details", "Mdu_Ordermaster.Custid", "=", "Customer_Details.id")
                ->leftjoin("Mdu_Master", "Mdu_Ordermaster.Mduid", "=", "Mdu_Master.id")
                ->where('Mdu_Master.id', $params['id'])
                ->where('Ismobileorder', 1) // 0 = weborder , 1 = mobileorder
                ->where('Mdu_Master.DEmail', $params['DEmail']) // DEmail where store Driver Assign
                ->where('Mdu_Ordermaster.Flag', 0)
                ->orderby("Mdu_Ordermaster.id", "DESC") //ord_flag = 0 pending ,1 completed, 3 cancel            
                ->get([
                    'Mdu_Ordermaster.id',
                    'Mdu_Ordermaster.Custid as custid',
                    'Mdu_Ordermaster.Mduid as mduid',
                    'Mdu_Ordermaster.Mdu_No as mduno',
                    'Customer_Details.Customer_No as customerno',
                    'Customer_Details.Mobile_No as customermobile',
                    'Mdu_Ordermaster.Order_No as orderno',
                    'Mdu_Ordermaster.Product_No as productno',
                    'Mdu_Ordermaster.Product_Name as productname',
                    'Mdu_Ordermaster.Volume as volume',
                    'Mdu_Ordermaster.Amount as amount',
                    'Mdu_Ordermaster.Cust_Price as custprice',
                    'Mdu_Ordermaster.OTP as otp',
                    'Mdu_Ordermaster.Vehicle_No as vehicleno',
                    'Mdu_Ordermaster.Driver_Name as drivername',
                    'Mdu_Ordermaster.Driver_No as driverno',
                    'Mdu_Ordermaster.Reference_No as referenceno',
                    'Mdu_Ordermaster.OrderDate as orderdate',
                    'Mdu_Ordermaster.Flag as flag',
                    'Mdu_Ordermaster.Status as mdustatus',
                    // 'Mdu_Master.Latitude as mdulatitude',
                    // 'Mdu_Master.Longitude as mdulongitude',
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
}
