<?php

namespace App\ORM_Model\CustomerDetails\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\CustomerDetails\Customer_Details;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class CustomerDetailsRepo extends BaseRepository implements CustomerDetailsInterface
{
    public function __construct(Customer_Details $Customer_Details)
    {
        parent::__construct($Customer_Details);
        $this->table = $Customer_Details;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            //Here Now swap values in data base in columns(22032025)
            //multiply Opening Balance with (-1) and store it into Customer_Amount column 
            //store credit limit into Opening_Balance
            $data = [];
            if (array_key_exists('AllSid', $params)) {
                if (is_array($params['AllSid'])) {
                    $data['Sid'] = implode(',', $params['AllSid']);
                } else {
                    $data['Sid'] = $params['AllSid'];
                }
            } elseif (array_key_exists('Sid', $params)) {
                if (is_array($params['Sid']) && isset($params['Sid'][0]['Sid'])) {
                    $data['Sid'] = implode(',', array_column($params['Sid'], 'Sid'));
                } else {
                    $data['Sid'] = $params['Sid'];
                }
            }
            if (array_key_exists('Customer_No', $params)) {
                $data['Customer_No'] = $params['Customer_No'];
            }
            if (array_key_exists('Customer_Name', $params)) {
                $data['Customer_Name'] = $params['Customer_Name'];
            }
            if (array_key_exists('Mobile_No', $params)) {
                $data['Mobile_No'] = $params['Mobile_No'];
            }
            if (array_key_exists('Email', $params)) {
                // $data['Email'] = $params['Email'];
                $data['Email'] = $params['Email'] ?? null;
            }
            if (array_key_exists('Field_Name', $params)) {
                $data['Field_Name'] = $params['Field_Name'];
            }
            if (array_key_exists('Discount_Jsonb_All', $params)) {
                if (is_array($params['Discount_Jsonb_All'])) {
                    $data['Discount_Jsonb'] = json_encode($params['Discount_Jsonb_All']);
                } elseif (is_string($params['Discount_Jsonb_All'])) {
                    $data['Discount_Jsonb_All'] = $params['Discount_Jsonb_All'];
                }
            }
            if (array_key_exists('Opening_Balance', $params)) {
                $data['Opening_Balance'] = $params['Opening_Balance'];
            }
            if (array_key_exists('Customer_Type', $params)) {
                $data['Customer_Type'] = $params['Customer_Type'];
            }
            if (array_key_exists('Country', $params)) {
                $data['Country'] = $params['Country'];
            }
            if (array_key_exists('Address', $params)) {
                $data['Address'] = $params['Address'];
            }
            if (array_key_exists('Company_Register_No', $params)) {
                $data['Company_Register_No'] = $params['Company_Register_No'];
            }
            if (array_key_exists('Customer_Amount', $params)) {
                $data['Customer_Amount'] = $params['Customer_Amount'];
            }
            if (array_key_exists('Payment_Currency', $params)) {
                $data['Payment_Currency'] = $params['Payment_Currency'];
            }
            if (array_key_exists('Status', $params)) { // Fix InActive and Active 
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Flag', $params)) {
                $data['Flag'] = $params['Flag'];
            }
            if (array_key_exists('filepath', $params)) {
                $data['Customer_Jsonb'] = $params['filepath'];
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
            if (array_key_exists('Ismducustomer', $params)) {
                $data['Ismducustomer'] = $params['Ismducustomer'];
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
        } catch (CustomerDetailsExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data = [];
            if (array_key_exists('AllSid', $params)) {
                if (is_array($params['AllSid'])) {
                    $data['Sid'] = implode(',', $params['AllSid']);
                } else {
                    $data['Sid'] = $params['AllSid'];
                }
            } elseif (array_key_exists('Sid', $params)) {
                if (is_array($params['Sid']) && isset($params['Sid'][0]['Sid'])) {
                    $data['Sid'] = implode(',', array_column($params['Sid'], 'Sid'));
                } else {
                    $data['Sid'] = $params['Sid'];
                }
            }
            if (array_key_exists('Customer_No', $params)) {
                $data['Customer_No'] = $params['Customer_No'];
            }
            if (array_key_exists('Customer_Name', $params)) {
                $data['Customer_Name'] = $params['Customer_Name'];
            }
            if (array_key_exists('Mobile_No', $params)) {
                $data['Mobile_No'] = $params['Mobile_No'];
            }
            if (array_key_exists('Email', $params)) {
                $data['Email'] = $params['Email'];
            }
            if (array_key_exists('Field_Name', $params)) {
                $data['Field_Name'] = $params['Field_Name'];
            }
            if (array_key_exists('Discount_Jsonb_All', $params)) {
                if (is_array($params['Discount_Jsonb_All'])) {
                    $data['Discount_Jsonb'] = json_encode($params['Discount_Jsonb_All']);
                } elseif (is_string($params['Discount_Jsonb_All'])) {
                    $data['Discount_Jsonb'] = $params['Discount_Jsonb_All'];
                }
            }
            if (array_key_exists('Opening_Balance', $params)) {
                $data['Opening_Balance'] = $params['Opening_Balance'];
            }
            if (array_key_exists('Customer_Type', $params)) {
                $data['Customer_Type'] = $params['Customer_Type'];
            }
            if (array_key_exists('Country', $params)) {
                $data['Country'] = $params['Country'];
            }
            if (array_key_exists('Address', $params)) {
                $data['Address'] = $params['Address'];
            }
            if (array_key_exists('Company_Register_No', $params)) {
                $data['Company_Register_No'] = $params['Company_Register_No'];
            }
            if (array_key_exists('Customer_Amount', $params)) {
                $data['Customer_Amount'] = $params['Customer_Amount'];
            }
            if (array_key_exists('Payment_Currency', $params)) {
                $data['Payment_Currency'] = $params['Payment_Currency'];
            }
            if (array_key_exists('Status', $params)) { // Fix InActive and Active 
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Flag', $params)) {
                $data['Flag'] = $params['Flag'];
            }
            if (array_key_exists('Customer_Jsonb', $params)) {
                $data['Customer_Jsonb'] = $params['Customer_Jsonb'];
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
        } catch (CustomerDetailsExceptions $ex) {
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

    //Get  customer list for Index page
    public function GetCustomerList($divisionlist, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $records = $this->table::join('Division_List', 'Division_List.id', '=', 'Customer_Details.Country'); // as country use
            if ($user->Role_Id == 5) {
                $records = $records->where("Customer_No", $user->Login_Id);
            }
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Country', $divisionlist);
            }
            $records = $records->OrderBy('Status')->OrderBy('Customer_No')
                ->Get([
                    'Customer_Details.id',
                    'Sid',
                    'Customer_No',
                    'Customer_Name',
                    'Mobile_No',
                    'Email',
                    'Field_Name',
                    'Discount_Jsonb',
                    'Opening_Balance',
                    'Customer_Amount',
                    'Customer_Type',
                    'Country',
                    'Division_List.Division_Name as Country_name', //use as country name
                    'Payment_Currency',
                    'Status', // Fix InActive and Active 
                    'Flag',
                    'Customer_Jsonb'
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

    //Get  customer list for Index page(Only for Customer Index)
    public function GetCustomerListIndex($divisionIds, bool &$isfound = true)
    {
        try {
            $user = Auth::guard('admin')->user();
            // $records = $this->table::join('Division_List', 'Division_List.id', '=', 'Customer_Details.Country'); // as country use
            // if ($user->Role_Id == 5) {
            //     $records = $records->where("Customer_No", $user->Login_Id);
            // }
            // if (is_array($divisionIds)) {
            //     $records = $records->whereIn('Country', $divisionIds);
            // }
            // $records = $records
            //     ->OrderBy('Status')
            //     ->OrderBy('Customer_Details.Create_Date', 'DESC')
            //     ->OrderBy('Customer_Details.Customer_No')
            //     ->paginate(100, [
            //         'Customer_Details.id',
            //         'Sid',
            //         'Customer_No',
            //         'Customer_Name',
            //         'Mobile_No',
            //         'Email',
            //         'Field_Name',
            //         'Discount_Jsonb',
            //         'Opening_Balance',
            //         'Customer_Amount',
            //         'Customer_Type',
            //         'Country',
            //         'Division_List.Division_Name as Country_name', //use as country name
            //         'Payment_Currency',
            //         'Status', // Fix InActive and Active 
            //         'Flag',
            //         'Customer_Jsonb'
            //     ]);
            $query = DB::table('Customer_Details as cd')
                ->join('Division_List as dl', 'dl.id', '=', 'cd.Country')
                ->leftJoin(
                    DB::raw('(
                    SELECT "Custid", SUM("Amount") AS "PAmount"
                    FROM "Order_Master"
                    WHERE "Flag" = \'0\'
                    GROUP BY "Custid"
                ) as om'),
                    'om.Custid',
                    '=',
                    'cd.id'
                );

            if ($user->Role_Id == 5) {
                $query->where('cd.Customer_No', $user->Login_Id);
            }
            if (is_array($divisionIds)) {
                $query = $query->whereIn('cd.Country', $divisionIds);
            }

            $records = $query
                ->orderBy('cd.Status')
                ->orderByDesc('cd.Create_Date')
                ->orderBy('cd.Customer_No')
                ->paginate(100, [
                    'cd.id',
                    'cd.Sid',
                    'cd.Customer_No',
                    'cd.Customer_Name',
                    'cd.Mobile_No',
                    'cd.Email',
                    'cd.Field_Name',
                    'cd.Discount_Jsonb',
                    'cd.Opening_Balance',
                    'cd.Customer_Amount',
                    'cd.Customer_Type',
                    'cd.Country',
                    'dl.Division_Name as Country_name',
                    'cd.Payment_Currency',
                    'cd.Status',
                    'cd.Flag',
                    'cd.Customer_Jsonb',

                    // Show signed amount if Credit
                    DB::raw('CASE 
                            WHEN cd."Customer_Type" = \'Credit\' 
                            THEN cd."Customer_Amount" * -1 
                            ELSE cd."Customer_Amount" 
                         END AS "real"'),

                    // Available = Opening Balance + Customer Amount
                    DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) AS "available"'),

                    // Final Available = Available - PAmount
                    DB::raw('
                    (COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00)) 
                    - COALESCE(om."PAmount", 0.00) AS "Final_Available"
                '),
                    // Pending Amount
                    DB::raw('COALESCE(om."PAmount", 0.00) AS "PAmount"'),
                ]);

            if ($records === null) {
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

    //Customer Delete Function
    public function DeleteCustomer($RowId, bool &$isfound = true, $removecount): bool
    {
        try {
            $isdelete = $this->Delete($RowId, $isfound, $removecount);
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

    // For Get customer name and id only (For Order Generate)
    public function GetCustomer($divisionlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where('Status', 'Active');
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Country', $divisionlist);
            }
            $records = $records->orderby('Customer_No')
                ->Get(['id as Cust_Id', 'Customer_Name', 'Customer_No', 'Payment_Currency']);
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

    //ddl cust in operation vehicle
    public function GetCustlistForVehicle($divisionlist, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $records = [];
            if ($user->Role_Id == 5) {
                $records = $this->table->where("Customer_No", $user->Login_Id)->orderby('Customer_No')->where("Status", 'Active');
                if (is_array($divisionlist)) {
                    $records = $records->whereIn('Country', $divisionlist);
                }
                $records = $records->Get(['id as Cust_Id', 'Customer_No', 'Customer_Name']);
            } else if ($user->Role_Id == 1 || $user->Role_Id == 2) {
                $records = $this->table->where("Status", 'Active')->orderby('Customer_No');
                if (is_array($divisionlist)) {
                    $records = $records->whereIn('Country', $divisionlist);
                }
                $records = $records->Get(['id as Cust_Id', 'Customer_No', 'Customer_Name']);
            } else if ($user->Role_Id == 7) {
                $records = $this->table->where("Status", 'Active')->where('id', $user->Custid)->orderby('Customer_No');
                if (is_array($divisionlist)) {
                    $records = $records->whereIn('Country', $divisionlist);
                }
                $records = $records->get(['id as Cust_Id', 'Customer_No', 'Customer_Name']);
            }
            if ($records == []) {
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

    //get Customer_No from Customer_Details Table
    public function GetCustomerno(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->select(['id as Cust_Id', 'Customer_No'])
                ->orderBy('Customer_No', 'DESC')
                ->limit(1)
                ->get();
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


    //get opening balance,customer_amount
    public function GetOrderLimitByCusid($cusid, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->select(['Opening_Balance', 'Customer_Amount'])
                ->where('id', $cusid)
                ->get();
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

    //get cust price 
    public function GetCustPrice($data, bool &$isfound = true): array
    {
        try {
            $records = DB::table(DB::raw('"Customer_Details", jsonb_array_elements("Discount_Jsonb") as element'))
                ->selectRaw("element->>'Cust_Price' AS cust_price, element->>'Discount' AS discount")
                ->where('id', $data['Cust_Id'])
                // ->whereRaw("element->>'Product' = ?", $data['Product'])
                ->whereRaw("LOWER(element->>'Product') = LOWER(?)", [$data['Product']]) // make comparison case insensitive
                ->whereRaw("element->>'Site_Id' = ?", $data['Site_Id'])
                ->get();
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

    //For Dashboard get Count of available balance
    public function GetAvalBalOfCustomer($customerId, bool &$issuccess = true): float
    {
        try {
            // $siteCount = $this->table->count('id');
            // $totalBalance = $this->table
            //     ->where('id', $customerId)
            //     ->select(DB::raw('SUM("Opening_Balance" + CAST("Customer_Amount" AS NUMERIC)) AS total_balance'))
            //     ->first();

            $totalBalance = $this->table
                ->where('id', $customerId)
                ->select(DB::raw('SUM("Opening_Balance" + COALESCE(CAST("Customer_Amount" AS NUMERIC), 0)) AS total_balance'))
                ->first();
            return $totalBalance->total_balance;
        } catch (Exception $ex) {
            $issuccess = false;
            $this->WriteModelException($ex);
            return 0;
        }
    }

    //get cust price for discount sale
    public function GetCustPriceForDiscountSale($data, bool &$isfound = true): array
    {
        try {
            $records = DB::table(DB::raw('"Customer_Details", jsonb_array_elements("Discount_Jsonb") as element'))
                ->selectRaw("element->>'Cust_Price' AS cust_price, element->>'Product' AS product, element->>'Site_Id' AS site_id")
                ->where('id', $data['Cust_Id'])
                ->whereRaw("element->>'Site_Id' = ?", $data['Site_Id'])
                ->get();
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

    //Price Approve get selected site all customer
    public function FindAllSite($data, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where(function ($query) use ($data) {
                    $query->where('Sid', 'LIKE', "%,$data,%")
                        ->orWhere('Sid', 'LIKE', "$data,%")
                        ->orWhere('Sid', 'LIKE', "%,$data")
                        ->orWhere('Sid', '=', $data);
                })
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


    public function customerdetails($data, bool &$isfound = true): array
    {
        try {

            $records = $this->table
                ->where('Customer_No', $data)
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

    //get data for Search GetSearchCustomerData
    public function GetSearchCustomerData($divisionlist, $list, bool &$isfound = true)
    {
        try {
            $records = DB::table('Customer_Details as cd')
                ->join('Division_List as dl', 'dl.id', '=', 'cd.Country')
                ->leftJoin(
                    DB::raw('(
                    SELECT "Custid", SUM("Amount") AS "PAmount"
                    FROM "Order_Master"
                    WHERE "Flag" = \'0\'
                    GROUP BY "Custid"
                ) as om'),
                    'om.Custid',
                    '=',
                    'cd.id'
                );
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Country', $divisionlist);
            }
            $records = $records->where(function ($query) use ($list) {
                $query->where('cd.Customer_No', 'ilike', '%' . $list . '%')
                    ->orWhere('cd.Customer_Name', 'ilike', '%' . $list . '%')
                    ->orWhere('cd.Mobile_No', 'ilike', '%' . $list . '%')
                    ->orWhere('cd.Customer_Type', 'ilike', '%' . $list . '%')
                    ->orWhere('cd.Email', 'ilike', '%' . $list . '%')
                    ->orWhere('dl.Division_Name', 'ilike', '%' . $list . '%');
            })
                ->orderBy('cd.Customer_No')
                ->orderBy('cd.Status')
                ->paginate(100, [
                    'cd.id',
                    'cd.Sid',
                    'cd.Customer_No',
                    'cd.Customer_Name',
                    'cd.Mobile_No',
                    'cd.Email',
                    'cd.Field_Name',
                    'cd.Discount_Jsonb',
                    'cd.Customer_Amount',
                    'cd.Opening_Balance',
                    'cd.Customer_Type',
                    'cd.Country',
                    'dl.Division_Name as Country_name',
                    'cd.Payment_Currency',
                    'cd.Status',
                    'cd.Flag',
                    'cd.Customer_Jsonb',

                    // Real (signed balance based on type)
                    DB::raw('CASE 
                            WHEN cd."Customer_Type" = \'Credit\' 
                            THEN cd."Customer_Amount" * -1 
                            ELSE cd."Customer_Amount" 
                         END AS "real"'),

                    // Available = OB + CA (direct sum)
                    DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) AS "available"'),

                    // Final Available = Available - PAmount
                    DB::raw('(COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00)) - COALESCE(om."PAmount", 0.00) AS "Final_Available"'),

                    // PAmount
                    DB::raw('COALESCE(om."PAmount", 0.00) AS "PAmount"'),
                ]);
            if ($records === null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //For customer balance report
    public function GetDataCustomerBalance($divisionlist, $params, bool &$isfound): array
    {
        try {
            $records = DB::table('Customer_Details')->leftJoin('Order_Master', 'Customer_Details.id', '=', 'Order_Master.Custid');

            if (is_array($divisionlist)) {
                $records = $records->whereIn('Customer_Details.Country', $divisionlist);
            }
            $records = $records
                ->select(
                    DB::raw('"Customer_Details"."Customer_Name" AS customer_name'),
                    DB::raw('"Customer_Details"."Customer_No" AS customer_no'),
                    DB::raw('"Customer_Details"."Customer_Type" AS customer_type'),
                    DB::raw('"Customer_Details"."Payment_Currency" AS payment_currency'),
                    DB::raw('("Customer_Details"."Opening_Balance" + "Customer_Details"."Customer_Amount") AS credit_left'),
                    DB::raw('COALESCE(SUM(CASE WHEN "Order_Master"."Flag" = 0 THEN "Order_Master"."Amount" ELSE 0 END), 0) AS pending_amt'),
                    DB::raw('("Customer_Details"."Opening_Balance" + "Customer_Details"."Customer_Amount") - 
                         COALESCE(SUM(CASE WHEN "Order_Master"."Flag" = 0 THEN "Order_Master"."Amount" ELSE 0 END), 0) AS credit_notused')
                )
                ->groupBy(
                    DB::raw('"Customer_Details"."Customer_No"'),
                    DB::raw('"Customer_Details"."Customer_Name"'),
                    DB::raw('"Customer_Details"."Customer_Type"'),
                    DB::raw('"Customer_Details"."Payment_Currency"'),
                    DB::raw('"Customer_Details"."Opening_Balance"'),
                    DB::raw('"Customer_Details"."Customer_Amount"')
                );

            // ✅ Filter condition (ensure consistency)
            if ($params['Cust_Id'] != -1) {
                $records = $records->where(DB::raw('"Customer_Details"."id"'), $params['Cust_Id']);
            }

            $records = $records->get();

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

    // public function ExportAllCustomer($divisionlist): array
    // {
    //     try {
    //         $records = DB::table('Customer_Details as cd')
    //             ->join('Division_List as dl', 'dl.id', '=', 'cd.Country');
    //         if (is_array($divisionlist)) {
    //             $records = $records->whereIn('cd.Country', $divisionlist);
    //         }
    //         $records = $records->leftJoin(
    //             DB::raw('(
    //                     SELECT "Custid", SUM("Amount") AS "PAmount" 
    //                     FROM "Order_Master" 
    //                     WHERE "Flag" = \'0\' 
    //                     GROUP BY "Custid"
    //                 ) as om'),
    //             'om.Custid',
    //             '=',
    //             'cd.id'
    //         )->orderBy('cd.Status')
    //             ->orderByDesc('cd.Create_Date')
    //             ->orderBy('cd.Customer_No')
    //             ->get([
    //                 'cd.Customer_No as Customer No',
    //                 'cd.Customer_Name as Customer Name',
    //                 'cd.Mobile_No as Mobile No',
    //                 'cd.Email as Email',
    //                 'cd.Status as Status',
    //                 'cd.Customer_Type as Customer Type',
    //                 'dl.Division_Name as Country Name',
    //                 'cd.Opening_Balance as Credit Limit',

    //                 // Conditional "real" value
    //                 DB::raw('CASE 
    //                             WHEN cd."Customer_Type" = \'Credit\' 
    //                             THEN cd."Customer_Amount" * -1 
    //                             ELSE cd."Customer_Amount" 
    //                          END AS "Opening Balance"'),

    //                 // Available = Opening_Balance + Customer_Amount
    //                 DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) AS "Available"'),

    //                 // Pending from subquery
    //                 DB::raw('COALESCE(om."PAmount", 0.00) AS "Pending Order"'),

    //                 // Final available = Available - Pending_Order
    //                 DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) - COALESCE(om."PAmount", 0.00) AS "Available Balance"')
    //             ]);

    //         if ($records === null) {
    //             return [];
    //         } else {
    //             return $records->toArray();
    //         }
    //     } catch (Exception $ex) {
    //         $isfound = false;
    //         $this->WriteModelException($ex);
    //         return [];
    //     }
    // }

    public function ExportAllCustomer($divisionlist): array
    {
        try {
            // Prepare division filter if any
            $divisionFilter = '';
            if (is_array($divisionlist) && count($divisionlist) > 0) {
                // Create a safe SQL IN clause
                $divisionFilter = 'WHERE cd."Country" IN (' . implode(',', array_map('intval', $divisionlist)) . ')';
            }

            $sql = <<<SQL
                WITH exploded AS (
                    SELECT
                        "Customer_No",
                        "Customer_Name",
                        elem AS discount_item,
                        elem->>'Product' AS product,
                        elem->>'Discount' AS discount,
                        elem->>'Cust_Price' AS cust_price
                    FROM
                        "Customer_Details",
                        jsonb_array_elements("Discount_Jsonb") AS elem
                ),
                first_items AS (
                    SELECT DISTINCT ON ("Customer_No", product)
                        "Customer_No",
                        "Customer_Name",
                        product,
                        discount,
                        cust_price
                    FROM
                        exploded
                    ORDER BY
                        "Customer_No", product
                ),
                product_discounts AS (
                    SELECT
                        "Customer_No",
                        "Customer_Name",
                        MAX(CASE WHEN product = 'Diesel' THEN discount END) AS diesel_discount,
                        MAX(CASE WHEN product = 'Diesel' THEN cust_price END) AS diesel_custprice,
                        MAX(CASE WHEN product = 'Petrol' THEN discount END) AS petrol_discount,
                        MAX(CASE WHEN product = 'Petrol' THEN cust_price END) AS petrol_custprice,
                        MAX(CASE WHEN product = 'Kerosene' THEN discount END) AS kerosene_discount,
                        MAX(CASE WHEN product = 'Kerosene' THEN cust_price END) AS kerosene_custprice,
                        MAX(CASE WHEN product = 'Blend' THEN discount END) AS blend_discount,
                        MAX(CASE WHEN product = 'Blend' THEN cust_price END) AS blend_custprice
                    FROM
                        first_items
                    GROUP BY
                        "Customer_No", "Customer_Name"
                ),
                pending_orders AS (
                    SELECT 
                        "Custid", 
                        SUM("Amount") AS "PAmount"
                    FROM 
                        "Order_Master"
                    WHERE 
                        "Flag" = '0'
                    GROUP BY 
                        "Custid"
                )

                SELECT 
                    cd."Customer_No" AS "Customer No",
                    cd."Customer_Name" AS "Customer Name",
                    cd."Mobile_No" AS "Mobile No",
                    cd."Email" AS "Email",
                    cd."Status" AS "Status",
                    cd."Customer_Type" AS "Customer Type",
                    dl."Division_Name" AS "Country Name",
                    cd."Opening_Balance" AS "Credit Limit",

                    CASE 
                        WHEN cd."Customer_Type" = 'Credit' 
                        THEN cd."Customer_Amount" * -1 
                        ELSE cd."Customer_Amount" 
                    END AS "Opening Balance",

                    COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) AS "Available",

                    COALESCE(om."PAmount", 0.00) AS "Pending Order",

                    COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) - COALESCE(om."PAmount", 0.00) AS "Available Balance",

                    pd.diesel_discount AS "Diesel Discount",
                    pd.diesel_custprice AS "Diesel Cust Price",
                    pd.petrol_discount AS "Petrol Discount",
                    pd.petrol_custprice AS "Petrol Cust Price",
                    pd.kerosene_discount AS "Kerosene Discount",
                    pd.kerosene_custprice AS "Kerosene Cust Price",
                    pd.blend_discount AS "Blend Discount",
                    pd.blend_custprice AS "Blend Cust Price"

                FROM 
                    "Customer_Details" cd
                JOIN "Division_List" dl ON dl."id" = cd."Country"
                LEFT JOIN pending_orders om ON om."Custid" = cd."id"
                LEFT JOIN product_discounts pd ON pd."Customer_No" = cd."Customer_No"
                {$divisionFilter}
                ORDER BY 
                    cd."Status",
                    cd."Create_Date" DESC,
                    cd."Customer_No";
                SQL;

            $records = DB::select($sql);
            return $records ?: [];
        } catch (\Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //get customer balance data for creditlimit api(25042025)
    public function GetCustomerBalanceDataForAPI($customerno, bool &$isfound = true): array
    {

        try {
            $records = DB::table('Customer_Details as cd')
                ->join('Division_List as dl', 'dl.id', '=', 'cd.Country');
            // if (is_array($divisionlist)) {
            //     $records = $records->whereIn('cd.Country', $divisionlist);
            // }
            $records = $records->leftJoin(
                DB::raw('(
                        SELECT "Custid", SUM("Amount") AS "PAmount" 
                        FROM "Order_Master" 
                        WHERE "Flag" = \'0\' 
                        GROUP BY "Custid"
                    ) as om'),
                'om.Custid',
                '=',
                'cd.id'
            )->orderBy('cd.Status')
                ->orderByDesc('cd.Create_Date')
                ->orderBy('cd.Customer_No')
                ->where('cd.Customer_No', $customerno)
                ->get([
                    'cd.Customer_No as Customer No',
                    'cd.Customer_Name as Customer Name',
                    'cd.Mobile_No as Mobile No',
                    'cd.Email as Email',
                    'cd.Status as Status',
                    'cd.Customer_Type as Customer Type',
                    'dl.Division_Name as Country Name',
                    'cd.Opening_Balance as Credit Limit',

                    // Conditional "real" value
                    DB::raw('CASE 
                                WHEN cd."Customer_Type" = \'Credit\' 
                                THEN cd."Customer_Amount" * -1 
                                ELSE cd."Customer_Amount" 
                             END AS "Opening Balance"'),

                    // Available = Opening_Balance + Customer_Amount
                    DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) AS "Available"'),

                    // Pending from subquery
                    DB::raw('COALESCE(om."PAmount", 0.00) AS "Pending Order"'),

                    // Final available = Available - Pending_Order
                    DB::raw('COALESCE(cd."Opening_Balance", 0.00) + COALESCE(cd."Customer_Amount", 0.00) - COALESCE(om."PAmount", 0.00) AS "Available Balance"')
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

    // MDU Customer
    // ****************************************************************************************************
    // Find MDU Customer For Index Page
    public function FindMDUCustomerIndex(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->whereIn('Ismducustomer', [1]) //1 => mdu customer
                ->paginate(100, [
                    'id',
                    'Customer_No',
                    'Customer_Name',
                    'Mobile_No',
                    'Email',
                    'Opening_Balance', //credit limit  (use value upto)(we have decided on 11122024)
                    'Customer_Type',
                    'Country',
                    'Address',
                    'Company_Register_No',
                    'Customer_Amount', // it means customer's current balance (we have decided on 11122024)
                    'Payment_Currency', // 1-> ZMW, 2 -> USD, 3 -> RWF , Printing RS in Customer Balance Report when Not Available for any customer
                    'Status', // Fix InActive and Active 
                    'Flag',
                    'Ismducustomer' //default 0 =>Karan_customer, 1 =>Mdu_Customer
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
    // Find Customer List For MDU Customer vehicle Create/Update
    public function FindMDUCustomerList(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->whereIn('Ismducustomer', [1]) //1 => mdu customer
                ->get([
                    'id',
                    'Customer_No',
                    'Customer_Name',
                    'Ismducustomer' //default 0 =>Karan_customer, 1 =>Mdu_Customer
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
    // ****************************************************************************************************

    //Find Customer Profile for Customer App
    public function FetchCustomerDetailsforApp($customerId, bool &$isfound = true)
    {

        try {
            $records = $this->table::join('Division_List', 'Division_List.id', '=', 'Customer_Details.Country') // as country use
                ->whereIn('Ismducustomer', [1]) //1 => mdu customer
                ->where('Customer_Details.id', $customerId) //1 => mdu customer
                ->first([
                    'Customer_Details.id',
                    'Customer_No as customer_no',
                    'Customer_Name as customer_name',
                    'Mobile_No as mobile_no',
                    'Email as email',
                    'Customer_Type as customer_type',
                    'Division_List.Division_Name as country_name',
                    'Address as address',
                    'Customer_Amount as current_balance', // it means customer's current balance (we have decided on 11122024)
                    'Payment_Currency as payment_currency', // 1-> ZMW, 2 -> USD, 3 -> RWF , Printing RS in Customer Balance Report when Not Available for any customer
                    'Status as status', // Fix InActive and Active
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

    //Find Customer Wallet for Customer App
    public function FetchCustomerWalletforApp($customerId, bool &$isfound = true)
    {
        try {
            $records = $this->table
                ->whereIn('Ismducustomer', [1]) //1 => mdu customer
                ->where('id', $customerId)
                ->first([
                    'id',
                    'Customer_No as customer_no',
                    'Customer_Type as customer_type',
                    'Customer_Amount as current_balance', // it means customer's current balance (we have decided on 11122024)
                    'Payment_Currency as payment_currency', // 1-> ZMW, 2 -> USD, 3 -> RWF , Printing RS in Customer Balance Report when Not Available for any customer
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

    //find all customers for Common mail
    public function FindAllCustomersForMail(bool &$isfound = true): array
    {

        try {
            $records = $this->table->where('Country', 5) //send mail only for zambia country 
                ->get([
                    'id',
                    'Customer_No',
                    'Email',
                    'Customer_Name'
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

    //This function is only use for DiscountPrice checkJob(27082025)
    public function VerifyCustDiscountPrice($params, bool &$isfound = true): array
    {
        try {
            $siteid = $params['Site_Id'];
            $records = DB::table('Customer_Details as cd')
                ->join(DB::raw('LATERAL jsonb_array_elements(cd."Discount_Jsonb") as elem'), DB::raw('true'), DB::raw('true'))
                ->join('Site_List as sl', 'sl.Site_Id', '=', DB::raw("elem ->> 'Site_Id'"))
                ->join('Product_List as pl', function ($join) {
                    $join->on('pl.Site_Id', '=', 'sl.Site_Id')
                        ->on('pl.Product_Name', '=', DB::raw("elem ->> 'Product'"));
                })
                ->where(DB::raw("elem ->> 'Site_Id'"), $siteid)
                ->whereRaw('(pl."Price" - ((elem ->> \'Cust_Price\')::numeric + (elem ->> \'Discount\')::numeric)) != 0')
                ->select(
                    'cd.id',
                    'sl.Site_Id',
                    'sl.Site_Name',
                    'cd.Customer_No',
                    'cd.Customer_Name',
                    'pl.Product_Name',
                    DB::raw('pl."Price" AS actual_price'),
                    DB::raw('(pl."Price" - ((elem ->> \'Cust_Price\')::numeric + (elem ->> \'Discount\')::numeric)) AS calculated_discount'),
                    DB::raw('elem AS discount_entry')
                )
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
