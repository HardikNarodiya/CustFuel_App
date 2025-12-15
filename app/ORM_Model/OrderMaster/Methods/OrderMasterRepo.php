<?php

namespace App\ORM_Model\OrderMaster\Methods;

use App\Helper\DateTimeHelper;
use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\OrderMaster\Order_Master;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderMasterRepo extends BaseRepository implements OrderMasterInterface
{
    public function __construct(Order_Master $OrderMaster)
    {
        parent::__construct($OrderMaster);
        $this->table = $OrderMaster;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Cust_Id', $params)) {
                $data['Custid'] = $params['Cust_Id'];
            }
            if (array_key_exists('Order_No', $params)) {
                $data['Order_No'] = $params['Order_No'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['User_Id'] = $params['User_Id'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Product', $params)) {
                $data['Product_Name'] = $params['Product'];
            }
            if (array_key_exists('Qty', $params)) {
                $data['Volume'] = $params['Qty'];
            }
            // if (array_key_exists('Driver_Details', $params)) {
            //     $data['Driver_Details'] = $params['Driver_Details'];
            // }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Driver_Name', $params)) {
                $data['Driver_Name'] = $params['Driver_Name'];
            }
            if (array_key_exists('Driver_No', $params)) {
                $data['Driver_No'] = $params['Driver_No'];
            }
            if (array_key_exists('Reference_No', $params)) {
                $data['Reference_No'] = $params['Reference_No'];
            }
            if (array_key_exists('Flag', $params)) { //ord_flag = 0 pending ,1 completed, 3 cancel
                $data['Flag'] = $params['Flag'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Order_Json', $params)) {
                $data['Order_Json'] = $params['Order_Json'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Modified_By', $params)) {
                $data['Modified_By'] = $params['Modified_By'];
            }
            if (array_key_exists('Modified_Date', $params)) {
                $data['Modified_Date'] = $params['Modified_Date'];
            }
            if (array_key_exists('Data1', $params)) {
                $data['Data1'] = $params['Data1'];
            }
            if (array_key_exists('Data2', $params)) {
                $data['Data2'] = $params['Data2'];
            }
            if (array_key_exists('Data3', $params)) {
                $data['Data3'] = $params['Data3'];
            }
            if (array_key_exists('Amount', $params)) {
                $data['Amount'] = $params['Amount'];
            }
            if (array_key_exists('FuelAmount', $params)) {
                $data['FuelAmount'] = $params['FuelAmount'];
            }
            if (array_key_exists('OTP', $params)) {
                $data['OTP'] = $params['OTP'];
            }
            if (array_key_exists('Cust_Price', $params)) {
                $data['Cust_Price'] = $params['Cust_Price'];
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
        } catch (OrderMasterExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            // $data['Sid'] = $params['Sid'];
            if (array_key_exists('Sid', $params)) {
                $data['Sid'] = $params['Sid'];
            }
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Cust_Id', $params)) {
                $data['Custid'] = $params['Cust_Id'];
            }
            if (array_key_exists('Order_No', $params)) {
                $data['Order_No'] = $params['Order_No'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['User_Id'] = $params['User_Id'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Product', $params)) {
                $data['Product_Name'] = $params['Product'];
            }
            if (array_key_exists('Qty', $params)) {
                $data['Volume'] = $params['Qty'];
            }
            // if (array_key_exists('Driver_Details', $params)) {
            //     $data['Driver_Details'] = $params['Driver_Details'];
            // }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Driver_Name', $params)) {
                $data['Driver_Name'] = $params['Driver_Name'];
            }
            if (array_key_exists('Driver_No', $params)) {
                $data['Driver_No'] = $params['Driver_No'];
            }
            if (array_key_exists('Reference_No', $params)) {
                $data['Reference_No'] = $params['Reference_No'];
            }
            if (array_key_exists('Flag', $params)) { //ord_flag = 0 pending ,1 completed, 3 cancel
                $data['Flag'] = $params['Flag'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Order_Json', $params)) {
                $data['Order_Json'] = $params['Order_Json'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Modified_By', $params)) {
                $data['Modified_By'] = $params['Modified_By'];
            }
            if (array_key_exists('Modified_Date', $params)) {
                $data['Modified_Date'] = $params['Modified_Date'];
            }
            if (array_key_exists('Data1', $params)) {
                $data['Data1'] = $params['Data1'];
            }
            if (array_key_exists('Data2', $params)) {
                $data['Data2'] = $params['Data2'];
            }
            if (array_key_exists('Data3', $params)) {
                $data['Data3'] = $params['Data3'];
            }
            if (array_key_exists('custamt', $params)) {
                $data['Amount'] = $params['custamt'];
            }
            if (array_key_exists('FuelAmount', $params)) {
                $data['FuelAmount'] = $params['FuelAmount'];
            }
            if (array_key_exists('OTP', $params)) {
                $data['OTP'] = $params['OTP'];
            }
            if (array_key_exists('Cust_Price', $params)) {
                $data['Cust_Price'] = $params['Cust_Price'];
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
        } catch (OrderMasterExceptions $ex) {
            $issaved = false;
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

    //order list for admin
    public function GetOrdlistForAdmin(bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->where("Order_Master.Flag", 0)->orderby("id", "DESC"); //ord_flag = 0 pending ,1 completed, 3 cancel

            if ($user->Role_Id == 5) {
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            }

            $records = $query->get([
                'Order_Master.id',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date'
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

    //get last order number
    public function SelectLastorderByCustomer($custid, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where("Custid", $custid)
                ->orderBy('Order_No', 'desc')
                ->first(['Order_No']);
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

    //get last order number For API
    public function SelectLastorderByCustomerAPI($custid, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->lockForUpdate()
                ->where("Custid", $custid)
                ->orderBy('Order_No', 'desc')
                ->first(['Order_No']);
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

    //search order for cancel 
    public function Search($id, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where("id", $id)->get();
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

    //canceled orderlist 
    public function CanceledorderedList($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->where("Order_Master.Flag", 3)->orderby("id", "DESC")->limit(10);  //ord_flag = 0 pending ,1 completed, 3 cancel

            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }

            $records = $query->paginate(15, [
                'Order_Master.id',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'Order_Master.Amount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date'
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


    //completed orderlist
    public function CompletedorderList($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->leftjoin("Transactions", "Order_Master.Order_No", "=", "Transactions.Depo_No")
                //this condition is apply for the avoid duplicate order_no(because old orders from other server we don't need that soo we try to skip it)(Gaurav(20092025))
                ->where("Transactions.Transaction_Date", '>', '2025-01-01 00:00:01')
                ->where("Order_Master.Flag", 1)->orderby("id", "DESC")->limit(10);
            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }
            $records = $query->paginate(15, [
                'Order_Master.id',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'Order_Master.Amount',
                'Order_Master.FuelAmount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date',
                'Order_Master.Cust_Price',
                'Order_Master.Data1 as FuelQty', // Store Actual Fueled Qty (By Fuelling Over API Or Manual Trx)
                'Order_Master.Modified_Date as CompletedDate',
                'Transactions.Route_Id2 as DSM_Name'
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


    //processing orderlist
    public function ProcessingorderList($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->where("Order_Master.Flag", 0)->orderby("id", "DESC");

            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }

            $records = $query->paginate(15, [
                'Order_Master.id',
                'Order_Master.Custid',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'OTP',
                'Order_Master.Cust_Price',
                'Order_Master.Amount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date'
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

    // get pending amount by cus
    public function GetPendingAmtByCus($custoid, bool &$isfound = true): array
    {
        try {
            $records = $this->table->selectRaw('SUM("Amount")')->where('Flag', 0) //ord_flag = 0 pending ,1 completed, 3 cancel
                ->where('Custid', $custoid)->get();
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

    //get pending Order For API by(Rocode and OrderNo)
    public function GetPendingOrderByRocode(array $params, bool &$isfound = true): array
    {
        try {
            $rocode = $params['rocode'];
            $orderno = $params['orderno'];
            $records = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->where('Order_Master.Flag', 0) //ord_flag = 0 pending ,1 completed, 3 cancel
                ->where('Order_Master.Site_Id', $rocode)
                ->where('Order_Master.Order_No', $orderno)
                ->get([
                    //Make array same as (Karan_Live) Order API Have
                    'Order_Master.Order_No as order_no',
                    'Customer_Details.Customer_No as customer_no',
                    'Order_Master.Site_Id as plant_code',
                    'Order_Master.Vehicle_No as vehicle_no',
                    'Customer_Details.Customer_Name as customer_name',
                    'Order_Master.Product_Name as product',
                    'Order_Master.Volume as qty',
                    'Order_Master.Cust_Price as unit_price',
                    'Order_Master.Amount as net_amt',
                    'Order_Master.OTP as otp',
                    'Order_Master.Create_Date as order_date',
                    'Order_Master.Driver_Name as driver_name',
                    // 'Order_Master.Flag',  //ord_flag = 0 pending ,1 completed, 3 cancel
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

    //Get Order Count For Dashboard (All_Order,Pending,complete)
    //03-03-2025 $customerId is taken id from then user table 
    public function GetCustomerOrderCount($customerId, $Role_Id, bool &$issuccess = true): array
    {
        try {
            $query = $this->table;
            $User = Auth::guard('admin')->user();

            if ($Role_Id == 7) {
                $query = $query->where('User_Id', $User->id);
            } else {
                $query = $query->where('Custid', $customerId);
            }

            $count = $query->select(
                DB::raw('COUNT("Custid") AS total_order'),
                // DB::raw('COALESCE(SUM(CASE WHEN "Flag" = 1 THEN 1 ELSE 0 END), 0) AS complete_order'),
                // DB::raw('COALESCE(SUM(CASE WHEN "Flag" = 0 THEN 1 ELSE 0 END), 0) AS pending_order'),
                DB::raw('COALESCE(SUM(CASE WHEN "Flag" = 1 THEN CAST("FuelAmount" AS NUMERIC) ELSE 0 END), 0) AS complete_amount'),
                DB::raw('COALESCE(SUM(CASE WHEN "Flag" = 0 THEN CAST("Amount" AS NUMERIC) ELSE 0 END), 0) AS pending_amount')
            )->first();
            $data = [
                'Total_Order' => $count->total_order,
                // 'Complete_Order' => $count->complete_order,
                // 'Pending_Order' => $count->pending_order,
                'Complete_Amount' => $count->complete_amount,
                'Pending_Amount' => $count->pending_amount
            ];
            if ($data == null) {
                return [];
            } else {
                return $data;
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Get order For API
    public function GetOrderbyOrderId($orderno, bool &$isfound = true)
    {
        try {
            //    Order_Flag = 0-pending, 1-completed, 3-cancel
            $records = $this->table->where('Order_No', $orderno)
                ->first();
            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    //get order data for edit
    public function GetOrderUpdateData($orderid, bool &$isfound = true): array
    {
        try {
            // $records = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")

            $records = $this->table::join("Vehicle_Details", "Order_Master.Custid", "=", "Vehicle_Details.Custid")
                ->where('Order_Master.id', $orderid)->get([
                    'Vehicle_Details.id as vehicleid',
                    'Order_Master.Order_No',
                    'Order_Master.Custid',
                    'Order_Master.Cust_Price',
                    'Order_Master.Vehicle_No',
                    'Site_Id',
                    'Product_No',
                    'Product_Name',
                    'Volume',
                    'Order_Master.Driver_Name',
                    'Order_Master.Driver_No',
                    'Reference_No'
                    // 'Order_Master.Flag',  //ord_flag = 0 pending ,1 completed, 3 cancel
                ]);

            if ($records === null) {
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


    //verify in manual sale when mop =  credit
    public function GetOrderByOTPOrderNo($params, $isfound): array
    {
        try {
            // $records = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
            //     ->where('Order_No', $params['Order_No'])
            //     ->where('Order_Master.Site_Id', $params['Site_Id'])
            //     ->where('Order_Master.Flag', 0)
            //     ->where('OTP', (int)$params['OTP'])
            //     ->get([
            //         'Order_Master.id',
            //         'Order_Master.Sid',
            //         'Order_Master.Site_Id',
            //         'Custid',
            //         'Order_No',
            //         'Product_No',
            //         'Product_Name as product',
            //         'Volume as qty',
            //         'Vehicle_No as vehicle_no',
            //         'Driver_Name as driver_name',
            //         'Driver_No as driver_no',
            //         'Cust_Price as unit_price',
            //         'Customer_No as customer_no',
            //         'Customer_Name as customer_name',
            //         'User_Id as isauthorizeid',
            //         'OTP as otp',
            //         'Order_Master.Create_By'
            //     ]);

            $records = DB::table('Order_Master as om')
                ->join('Customer_Details as cd', 'om.Custid', '=', 'cd.id')
                ->where('om.Order_No', $params['Order_No'])
                ->where('om.Site_Id',  $params['Site_Id'])
                ->where('om.Flag', 0)
                ->where('om.OTP', (int)$params['OTP'])
                ->select([
                    'om.id',
                    'om.Sid',
                    'om.Site_Id',
                    'om.Custid',
                    'om.Order_No',
                    'om.Product_No',
                    DB::raw('"om"."Product_Name"  as product'),
                    DB::raw('"om"."Volume"       as qty'),
                    DB::raw('"om"."Vehicle_No"   as vehicle_no'),
                    DB::raw('"om"."Driver_Name"  as driver_name'),
                    DB::raw('"om"."Driver_No"    as driver_no'),
                    DB::raw('"om"."Cust_Price"   as unit_price'),
                    DB::raw('"cd"."Customer_No"  as customer_no'),
                    DB::raw('"cd"."Customer_Name" as customer_name'),
                    DB::raw('"om"."User_Id"      as isauthorizeid'),
                    DB::raw('"om"."OTP"          as otp'),
                    DB::raw('"om"."Create_By"'),

                    // ✅ Extract Discount from JSONB column Discount_Jsonb
                    DB::raw('(
                            SELECT elem->>\'Discount\'
                            FROM jsonb_array_elements("cd"."Discount_Jsonb") AS elem
                            WHERE elem->>\'Site_Id\' = "om"."Site_Id"
                            AND elem->>\'Product\' = "om"."Product_Name"
                            LIMIT 1
                        ) as customer_discount')
                ])
                ->get();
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

    //GK Order Notifications For Dashboard 27/11/2024
    public function getdata($sitelist): array
    {
        try {
            $User = Auth::guard('admin')->user();
            $startOfDay = date('Y-m-d 00:00:01');
            $endOfDay = date('Y-m-d 23:59:59');
            $data = $this->table
                ->selectRaw('
                "Flag",
                CASE 
                    WHEN "Flag" = 0 THEN \'Processing\'
                    WHEN "Flag" = 1 THEN \'Completed\'
                    WHEN "Flag" = 3 THEN \'Cancelled\'
                    ELSE \'Unknown\'
                END AS "Status",
                CONCAT(\'Order No. \', "Order_No", \' has been \', 
                    CASE 
                        WHEN "Flag" = 0 THEN \'Processing\'
                        WHEN "Flag" = 1 THEN \'Completed\'
                        WHEN "Flag" = 3 THEN \'Cancelled\'
                        ELSE \'Unknown\'
                    END, 
                    \' by \', "Create_By") AS "Message"
            ')
                ->whereBetween('Create_Date', [$startOfDay, $endOfDay]);  // Filter records within the day
            if (is_array($sitelist)) {
                $data = $data->whereIn('Sid', $sitelist);
            }
            $data = $data->orderBy('Order_No', 'DESC');  // Order by Order No. descending
            if ($User["Role_Id"] == 5) {
                $data->where('Custid', $User['Custid']);
            } elseif ($User['Role_Id'] == 7) {
                // Apply authorised user condition only for Role_Id = 7
                $data->where('User_Id', $User['id']);
            }

            $data = $data->get();

            if ($data == null) {
                return [];
            } else {
                return $data->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //GK Order Total Order Count For Dashboard 27/11/2024
    public function getordercount($sitelist): array
    {
        try {
            $User = Auth::guard('admin')->user();
            $query = $this->table->selectRaw('
                COUNT(CASE WHEN "Flag" = 0 THEN 1 END) AS "Processing",
                COUNT(CASE WHEN "Flag" = 1 THEN 1 END) AS "Complete",
                COUNT(CASE WHEN "Flag" = 3 THEN 1 END) AS "Cancelled"
            ');
            // Apply customer condition only for Role_Id = 5
            if ($User['Role_Id'] == 5) {
                $query->where('Custid', $User['Custid']);
            } elseif ($User['Role_Id'] == 7) {
                // Apply authorised user condition only for Role_Id = 7
                $query->where('User_Id', $User['id']);
            }
            if (is_array($sitelist)) {
                $query = $query->whereIn('Sid', $sitelist);
            }
            $data = $query->get();
            if ($data == null) {
                return [];
            } else {
                return $data->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //GK Vehicle By Order For Customer Dashboard 30/11/2024
    public function getvehiclebyorder(): array
    {
        try {
            $User = Auth::guard('admin')->user();
            $query = $this->table
                ->selectRaw('"Product_Name", "Vehicle_No", SUM("Volume") as "TotalVolume", SUM("Amount") as "TotalAmount"')
                ->where('Flag', 0);
            // Apply customer condition only for Role_Id = 5
            if ($User['Role_Id'] == 5) {
                $query->where('Custid', $User['Custid']);
            } elseif ($User['Role_Id'] == 7) {
                // Apply authorised user condition only for Role_Id = 7
                $query->where('User_Id', $User['id']);
            }
            $data = $query->groupBy('Vehicle_No', 'Product_Name')
                ->get();

            if ($data == null) {
                return [];
            } else {
                return $data->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
    //GK Month By Order For Customer Dashboard 30/11/2024
    public function getmonthbyorder(): array
    {
        try {
            $User = Auth::guard('admin')->user();
            $query = $this->table
                ->selectRaw('
                TO_CHAR("Create_Date", \'YYYY-MM\') AS "MonthYear",
                "Product_Name",
                SUM("Volume") AS "TotalVolume",
                SUM("Amount") AS "TotalAmount"
            ')
                ->where('Flag', 0);
            // Apply customer condition only for Role_Id = 5
            if ($User['Role_Id'] == 5) {
                $query->where('Custid', $User['Custid']);
            } elseif ($User['Role_Id'] == 7) {
                // Apply authorised user condition only for Role_Id = 7
                $query->where('User_Id', $User['id']);
            }
            $query = $query
                ->groupByRaw('
                "Product_Name", 
                TO_CHAR("Create_Date", \'YYYY-MM\')
            ')
                ->orderBy('MonthYear', 'DESC')
                ->get();

            if ($query == null) {
                return [];
            } else {
                return $query->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //GK lastweek By Order For Customer Dashboard 04/04/2025
    public function Getlastweekorder(): array
    {
        try {
            $User = Auth::guard('admin')->user();

            $start_date = date('Y-m-d 00:00:01', strtotime('-7 days'));
            $end_date = date('Y-m-d H:i:s');

            $query = $this->table
                ->selectRaw('
                TO_CHAR("Create_Date", \'YYYY-MM-DD\') AS date,
                "Product_Name",
                SUM("Volume") AS "TotalVolume",
                SUM("Amount") AS "TotalAmount"
            ')
                ->where('Flag', 1)
                ->where('Custid', $User['Custid'])
                ->whereBetween('Create_Date', [$start_date, $end_date])
                ->groupByRaw('TO_CHAR("Create_Date", \'YYYY-MM-DD\'), "Product_Name"')
                ->orderBy('date', 'DESC')
                ->get();

            if ($query == null) {
                return [];
            } else {
                return $query->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }


    //cancel order older than 12 days by cronjob(27/02/2025)
    public function CancelOlderOrdersBycron(bool &$issaved = true)
    {
        try {
            $current_date = DateTimeHelper::ZambiaDateTime();
            $five_days_ago = date('Y-m-d H:i:s', strtotime($current_date . ' -12 days'));

            $updateoldorder = $this->table
                ->where('Create_Date', '<', $five_days_ago)
                ->where('Flag', '=', 0)
                ->update([
                    'Flag' => 3,
                    'Data2' => 'Canceled Old Orders By Cron',
                    'Modified_By' => 'cron',
                    'Modified_Date' => $current_date
                ]);
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    // Cancel order when price changes — all pending orders for that site will be updated
    public function GetUpdate($getsiteorder, $updatesiteorder, $issaved)
    {
        try {
            $affectedRows = $this->table
                ->where('Sid', $getsiteorder['Sid'])
                ->where('Flag', $getsiteorder['Flag']) // Pending orders have Flag = 0
                ->update($updatesiteorder);

            if ($affectedRows > 0) {
                $issaved = true;
                return $affectedRows; // Return number of rows updated
            } else {
                $issaved = false;
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    //search order -processing,completed,canceled - for customer login
    public function SearchOrderByorderno($params, bool &$isfound = true): array
    {
        try {

            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                // ->orwhere("Order_Master.Order_No", $params['orderno'])
                // ->orwhere("Order_Master.Site_Id", $params['orderno'])
                // // ->orwhere("Order_Master.Volume", $params['orderno'])
                ->where(function ($q) use ($params) {
                    $q->orWhere("Order_Master.Order_No", $params['orderno'])
                        ->orWhere("Order_Master.Site_Id", $params['orderno'])
                        ->orWhere("Order_Master.Vehicle_No", $params['orderno'])
                        ->orWhere("Order_Master.Volume", (float)$params['orderno']);  // casting to float
                })

                ->orderby("id", "DESC")->limit(10);  //ord_flag = 0 pending ,1 completed, 3 cancel
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($params['orderlisttype'] == 'processing') {  //processing order list
                $query = $query->where("Order_Master.Flag", 0);
                $records = $query->paginate(15, [
                    'Order_Master.id',
                    'Order_Master.Custid',
                    'Order_Master.Site_Id',
                    'Site_List.Site_Name',
                    'Customer_Details.Customer_Name',
                    'Order_Master.Order_No',
                    'OTP',
                    'Order_Master.Cust_Price',
                    'Order_Master.Amount',
                    'Order_Master.Product_Name',
                    'Order_Master.Volume',
                    'Order_Master.Vehicle_No',
                    'Driver_No',
                    'Driver_Name',
                    'Order_Master.Create_Date'
                ]);
            } else if ($params['orderlisttype'] == 'completed') {  //completed orderlist
                $query = $query->where("Order_Master.Flag", 1);
                $records = $query->paginate(15, [
                    'Order_Master.id',
                    'Order_Master.Site_Id',
                    'Site_List.Site_Name',
                    'Customer_Details.Customer_Name',
                    'Order_Master.Order_No',
                    'Order_Master.Amount',
                    'Order_Master.FuelAmount',
                    'Order_Master.Product_Name',
                    'Order_Master.Volume',
                    'Order_Master.Vehicle_No',
                    'Driver_No',
                    'Driver_Name',
                    'Order_Master.Create_Date',
                    'Order_Master.Cust_Price',
                    'Order_Master.Data1 as FuelQty', // Store Actual Fueled Qty (By Fuelling Over API Or Manual Trx)
                ]);
            } else if ($params['orderlisttype'] == 'canceled') { // canceled orderlist
                $query = $query->where("Order_Master.Flag", 3);

                $records = $query->paginate(15, [
                    'Order_Master.id',
                    'Order_Master.Site_Id',
                    'Site_List.Site_Name',
                    'Customer_Details.Customer_Name',
                    'Order_Master.Order_No',
                    'Order_Master.Amount',
                    'Order_Master.Product_Name',
                    'Order_Master.Volume',
                    'Order_Master.Vehicle_No',
                    'Driver_No',
                    'Driver_Name',
                    'Order_Master.Create_Date'
                ]);
            }


            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //get Order details for API order status For (Karan Special)
    public function GetOrderStatusForAPI($params, bool &$isfound = true): array
    {
        try {
            $records = $this->table::leftjoin("Transactions", "Order_Master.Order_No", "=", "Transactions.Depo_No")
                ->where('Order_Master.Order_No', $params['Order_No'])
                ->First([
                    'Order_Master.Order_No',
                    'Order_Master.Volume',
                    'Order_Master.FuelAmount',
                    'Order_Master.Cust_Price as Price',
                    'Order_Master.OTP',
                    'Order_Master.Vehicle_No',
                    'Order_Master.Flag',
                    'Order_Master.Modified_Date',
                    'Order_Master.Data1',
                    'Order_Master.Data3',
                    'Transactions.Previous_Odometer as Odometer' //Odometer value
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



    //processing orderlist for excel
    public function ProcessingorderListForExcel($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->where("Order_Master.Flag", 0)->orderby("id", "DESC");

            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }

            $records = $query->get([
                'Order_Master.id',
                'Order_Master.Custid',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'OTP',
                'Order_Master.Cust_Price',
                'Order_Master.Amount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date'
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


    //completed  orderlist for excel
    public function CompletedorderListForExcel($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->leftjoin("Transactions", "Order_Master.Order_No", "=", "Transactions.Depo_No")
                ->where("Order_Master.Flag", 1)->orderby("id", "DESC");
            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }
            $records = $query->get([
                'Order_Master.id',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'Order_Master.Amount',
                'Order_Master.FuelAmount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date',
                'Order_Master.Cust_Price',
                'Order_Master.Data1 as FuelQty', // Store Actual Fueled Qty (By Fuelling Over API Or Manual Trx)
                'Order_Master.Modified_Date as CompletedDate',
                'Transactions.Route_Id2 as DSM_Name'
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

    //canceled  orderlist for excel
    public function CanceledorderListForExcel($sitelist, $custoid, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $loginid = $user->Login_Id;
            $authorisedid = $user->id;

            $query = $this->table::join("Customer_Details", "Order_Master.Custid", "=", "Customer_Details.id")
                ->join("Site_List", "Order_Master.Sid", "=", "Site_List.id")
                ->where("Order_Master.Flag", 3)->orderby("id", "DESC");  //ord_flag = 0 pending ,1 completed, 3 cancel

            if (is_array($sitelist)) {
                $query = $query->whereIn('Order_Master.Sid', $sitelist);
            }
            if ($user->Role_Id == 5) { //Customer User
                $query = $query->where("Customer_Details.Customer_No", $loginid);
            } elseif ($user->Role_Id == 7) {  //Authorized User
                $query = $query->where("Order_Master.User_Id", $authorisedid);
            }

            if ($custoid != "null" && $custoid != null) {
                $query = $query->where("Order_Master.Custid", $custoid);
            }

            $records = $query->get([
                'Order_Master.id',
                'Order_Master.Site_Id',
                'Site_List.Site_Name',
                'Customer_Details.Customer_Name',
                'Order_Master.Order_No',
                'Order_Master.Amount',
                'Order_Master.Product_Name',
                'Order_Master.Volume',
                'Order_Master.Vehicle_No',
                'Driver_No',
                'Driver_Name',
                'Order_Master.Create_Date'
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

    //Find Order with Customer Disount vlaue
    public function FindOrderWithCustDiscount($params, bool &$isfound = true): array
    {
        try {
            $records = DB::table('Order_Master as om')
                ->join('Customer_Details as cd', 'om.Custid', '=', 'cd.id')
                ->where('om.Order_No', $params['Order_No'])
                ->where('om.Site_Id',  $params['Site_Id'])
                ->select([
                    'om.id',
                    'om.Sid',
                    'om.Site_Id',
                    'om.Custid',
                    'om.Order_No',
                    DB::raw('"om"."Product_Name"  as product'),
                    DB::raw('"om"."Volume"       as qty'),
                    DB::raw('"om"."Vehicle_No"   as vehicle_no'),
                    DB::raw('"om"."Cust_Price"   as unit_price'),
                    DB::raw('"cd"."Customer_No"  as customer_no'),
                    DB::raw('"cd"."Customer_Name" as customer_name'),
                    // ✅ Extract Discount from JSONB column Discount_Jsonb
                    DB::raw('(
                            SELECT elem->>\'Discount\'
                            FROM jsonb_array_elements("cd"."Discount_Jsonb") AS elem
                            WHERE elem->>\'Site_Id\' = "om"."Site_Id"
                            AND elem->>\'Product\' = "om"."Product_Name"
                            LIMIT 1
                        ) as customer_discount')
                ])
                ->get();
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
