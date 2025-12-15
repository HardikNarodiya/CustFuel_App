<?php

namespace App\ORM_Model\Customer_Ledger\Methods;

use App\ORM_Model\Customer_Ledger\Customer_Ledger;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class CustomerLedgerRepo extends BaseRepository implements CustomerLedgerInterface

{
    public function __construct(Customer_Ledger $Customer_Ledger)
    {
        parent::__construct($Customer_Ledger);
        $this->table = $Customer_Ledger;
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

    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            //(EntryType) Debit  0 and Credit 1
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

    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = false): ?array
    {
        try {
            //(EntryType) Debit  0 and Credit 1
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

    //For customer ledger report
    public function GetDataCustomerLedger($params, bool &$isfound)
    {
        try {
            $startDate = $params['Start_Date'];
            $endDate = $params['End_Date'];
            $custid = $params['Cust_Id'];
            $records = DB::table('Customer_Ledger as cl')
                ->join('Customer_Details as cd', 'cl.Custid', '=', 'cd.id')
                ->leftJoin('Order_Master as om', function ($join) {
                    $join->on('cl.Custid', '=', 'om.Custid')
                        ->on('cl.Ref_No', '=', 'om.Order_No');
                })
                ->leftjoin('Site_List as sl', 'om.Sid', '=', 'sl.id')
                ->where('cl.Custid', $custid)
                ->whereBetween('cl.DateTime', [$startDate, $endDate])
                ->orderBy('cl.DateTime', 'ASC')
                ->get([
                    'om.Site_Id',
                    'sl.Site_Name',
                    'cd.Customer_Name',
                    'cl.EntryType',
                    'cl.DateTime',
                    'cl.Ref_No',
                    'cl.Opening_bal',
                    'cl.Closing_bal',
                    // DB::raw('CASE WHEN cl."EntryType" = \'Credit\' THEN om."FuelAmount" ELSE cl."Amount" END AS "Amount"'),
                    'cl.Vehicle_No',
                    'om.Order_No',
                    DB::raw('CASE WHEN cl."EntryType" = \'Credit\' THEN cl."Amount" ELSE om."FuelAmount" END AS "FuelAmount"'),
                    // 'om.Volume',
                    'om.Data1 as Volume', // Store Actual Fueled Qty (By Fuelling Over API Or Manual Trx)
                    'om.Product_Name',
                    'om.Cust_Price as unit_price',
                    DB::raw('CASE WHEN cl."EntryType" = \'Credit\' THEN cl."Ref_No" ELSE om."Reference_No" END AS "OrderRefNo"'), // OrderMaster RefNo
                    DB::raw('ABS(cl."Extra1") AS Cumulative'), // Ensure Cumulative is always positive
                ]);

            if ($records == null) {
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
}
