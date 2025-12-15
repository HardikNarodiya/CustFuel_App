<?php

namespace App\ORM_Model\CustomerPayment\Methods;

use App\Helper\SessionHelper;
use App\ORM_Model\CustomerPayment\Customer_Payment;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerPaymentRepo extends BaseRepository implements CustomerPaymentInterface

{
    public function __construct(Customer_Payment $customerPayment)
    {
        parent::__construct($customerPayment);
        $this->table = $customerPayment;
    }
    /**
     * Getting all records
     * @return null|array
     */
    public final function Select(bool &$isfound = true): ?array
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

    // For Use of Create Payment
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

    // For Use of Update Paymnet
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

    //Get customer Paymet list which is pendig approve by admin
    public function GetCustomerPaymentList($divisionlist, bool &$isfound = true)
    {
        try {
            $records = $this->table::join("Customer_Details", "Customer_Payment.Custid", "=", "Customer_Details.id")
                ->where('Customer_Payment.Flag', 0);
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Customer_Details.Country', $divisionlist);
            }
            $records = $records->orderby('Create_Date', 'DESC')
                ->get([
                    'Customer_Details.Customer_No',
                    'Customer_Details.Customer_Name',
                    'Customer_Details.Mobile_No',
                    'Customer_Payment.*'
                ]);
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

    //Get customer Paymet list which is seen at payment page
    public function GetPaymentList($divisionlist, bool &$isfound = true)
    {
        try {
            $records = $this->table::join("Customer_Details", "Customer_Payment.Custid", "=", "Customer_Details.id")
                ->orderBy('Customer_Payment.Create_Date', 'Desc')->limit(200);
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Customer_Details.Country', $divisionlist);
            }
            $records = $records->get([
                'Customer_Details.Customer_No',
                'Customer_Details.Customer_Name',
                'Customer_Details.Mobile_No',
                'Customer_Payment.*'
            ]);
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
    //Get customer Paymet list which is seen at payment page
    public function GetPaymentListbyCustId($cusid, bool &$isfound = true)
    {
        try {
            $records = $this->table::join("Customer_Details", "Customer_Payment.Custid", "=", "Customer_Details.id")
                ->where('Customer_Payment.Custid', $cusid)
                ->orderBy('Customer_Payment.Create_Date', 'Desc')
                ->get([
                    'Customer_Details.Customer_No',
                    'Customer_Details.Customer_Name',
                    'Customer_Details.Mobile_No',
                    'Customer_Payment.*'
                ]);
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

    //GK 27/11/2024
    public function getPaymentAprrove($divisionlist): array
    {
        try {
            $User = Auth::guard('admin')->user();
            $startOfDay = date('Y-m-d 00:00:01');
            $endOfDay = date('Y-m-d 23:59:59');

            $query = $this->table::join("Customer_Details", "Customer_Payment.Custid", "=", "Customer_Details.id")
                ->selectRaw('
                "Customer_Payment"."Flag" AS "Flag",
                CASE 
                    WHEN "Customer_Payment"."Flag" = 0 THEN \'Pending\'
                    ELSE \'\'
                END AS "Flag_Status"
            ')
                ->whereBetween('Customer_Payment.Create_Date', [$startOfDay, $endOfDay]);

            if ($User["Role_Id"] == 5) {
                $query->where('Customer_Payment.Custid', $User['Custid'])
                    ->addSelect(
                        DB::raw('
                        CONCAT("Customer_Payment"."Amount", \' has been for Payment Approve \', 
                        CASE 
                            WHEN "Customer_Payment"."Flag" = 0 THEN \'Pending\'
                            ELSE \'\'
                        END) AS "Message"
                    ')
                    );
            } else {
                if (is_array($divisionlist)) {
                    $query = $query->whereIn('Customer_Details.Country', $divisionlist);
                }
                $query->addSelect(
                    DB::raw('
                    CONCAT(\'Customer \', "Customer_Details"."Customer_No", \' \', 
                    "Customer_Payment"."Amount", \' has been for Payment Approve \', 
                    CASE 
                        WHEN "Customer_Payment"."Flag" = 0 THEN \'Pending\'
                        ELSE \'\'
                    END) AS "Message"
                ')
                );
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

    public function DeletePayment($id)
    {
        try {
            $record = $this->table->find($id);

            if ($record) {
                $deleted = $record->delete();
                if ($deleted) {
                    return true;
                } else {
                    return false;
                }
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false; // or throw the exception based on your design
        }
    }


    //Report - Payment Status Report
    public function GetPayStatusReportByCustId($params, bool &$isfound = true)
    {
        try {
            $records = $this->table::join("Customer_Details", "Customer_Payment.Custid", "=", "Customer_Details.id");
            if ($params['Cust_Id'] != -1) {
                $records = $records->where('Customer_Payment.Custid', $params['Cust_Id']);
            }
            $records = $records->whereBetween('Customer_Payment.Pay_Date', [$params['Start_Date'], $params['End_Date']])
                ->orderBy('Customer_Payment.Create_Date', 'Desc')
                ->get([
                    'Customer_Details.Customer_No',
                    'Customer_Details.Customer_Name',
                    'Customer_Details.Mobile_No',
                    'Customer_Payment.*'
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
}
