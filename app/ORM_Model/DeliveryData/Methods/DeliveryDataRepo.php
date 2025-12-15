<?php

namespace App\ORM_Model\DeliveryData\Methods;

use App\ORM_Model\DeliveryData\Delivery_Data;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\DB;


class DeliveryDataRepo extends BaseRepository implements DeliveryDataInterface
{
    public function __construct(Delivery_Data $delivery)
    {
        parent::__construct($delivery);
        $this->table = $delivery;
    }
    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $params['ReceivedDate'] = date('Y-m-d H:i:s');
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

    /**
     * Update and return if isreturn=true else only save
     * @return null|array
     */
    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $params['ReceivedDate'] = date('Y-m-d H:i:s');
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

    public function FindByDate($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table
                ->leftJoin('Tank_List', function ($join) {
                    $join->on('Tank_List.Sid', '=', 'Delivery_Data.Sid')
                        ->on('Tank_List.Tank_No', '=', 'Delivery_Data.Tank_No');
                })
                ->leftJoin('Product_List', function ($join) {
                    $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                        ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                })
                ->whereBetween('Delivery_Data.Sys_Gen_Time', [$params['Start_Date'], $params['End_Date']]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Delivery_Data.Sid', $params['Sid']);
            }
            $list = $list->orderBy('Delivery_Data.Sys_Gen_Time', 'Desc')
                ->get([
                    'Delivery_Data.id',
                    'Delivery_Data.Sid',
                    'Delivery_Data.Site_Id',
                    'Delivery_Data.Delivery_Id',
                    'Delivery_Data.Tank_No',
                    'Delivery_Data.Product_No',
                    'Product_List.Product_Name',
                    'Delivery_Data.Start_Time',
                    'Delivery_Data.End_Time',
                    'Delivery_Data.Sys_Gen_Time',
                    'Delivery_Data.Start_Volume',
                    'Delivery_Data.Start_Temp',
                    'Delivery_Data.End_Volume',
                    'Delivery_Data.End_Temp',
                    'Delivery_Data.Net_Volume',
                    'Delivery_Data.Invoice_No',
                    'Delivery_Data.Invoice_Date',
                    'Delivery_Data.Invoice_Qty',
                    'Delivery_Data.ReceivedDate',
                ]);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    public function GetReconcilationDelivery(array $params = []): array
    {
        try {
            $fromdate = date('Y-m-d H:i:s', strtotime($params['Start_Shift']));
            $todate = date('Y-m-d H:i:s', strtotime($params['End_Shift']));
            $list = $this->table
                ->leftJoin('Tank_List', function ($join) {
                    $join->on('Tank_List.Sid', '=', 'Delivery_Data.Sid')
                        ->on('Tank_List.Tank_No', '=', 'Delivery_Data.Tank_No');
                })
                ->leftJoin('Product_List', function ($join) {
                    $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                        ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                })
                ->whereBetween('Delivery_Data.Sys_Gen_Time', [$fromdate, $todate]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Delivery_Data.Sid', $params['Sid']);
            }
            $list = $list->select([
                'Delivery_Data.Invoice_Date',
                'Delivery_Data.Start_Time',
                'Delivery_Data.Tank_No',
                'Delivery_Data.Net_Volume',
                'Product_List.Product_No',
                'Product_List.Product_Name',
                'Delivery_Data.Sys_Gen_Time'
            ])
                ->orderBy('Invoice_Date', 'Asc')
                ->get();
            return $list->toArray();
        } catch (DeliveryDataExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetDivisionwiseReceipt(array $params, $sitelist, bool &$isfound = true): array
    {
        try {
            $result = $this->table::join("Site_List", "Delivery_Data.Sid", "=", "Site_List.id")
                ->whereBetween('Start_Time', [$params['Start_Date'], $params['End_Date']])
                ->where("Site_List.District_Id", $params['District_Id']);
            if (is_array($sitelist)) {
                $result = $result->whereIn('Sid', $sitelist);
            }
            $result = $result->groupBy([
                'Delivery_Data.Site_Id',
                'Site_List.Site_Name'
            ]);
            if ($params['Report_Type'] == 1) {  // Day wise (1)
                $result = $result->groupByRaw('delivery_date')->orderBy('delivery_date')
                    ->selectRaw('"Delivery_Data"."Site_Id", "Site_List"."Site_Name", SUM("Net_Volume") as actual_qty, SUM("Invoice_Qty") as invoice_qty, 
                         TO_CHAR(date_trunc(' . "'day'" . ', "Delivery_Data"."Start_Time"),' . "'YYYY-mm-dd'" . ') as delivery_date')
                    ->get();
            } else {                            // Month wise (2)
                $result = $result->groupByRaw('delivery_month')->orderBy('delivery_month')
                    ->selectRaw('"Delivery_Data"."Site_Id", "Site_List"."Site_Name", SUM("Net_Volume") as actual_qty, SUM("Invoice_Qty") as invoice_qty,
                         TO_CHAR(DATE_TRUNC(' . "'month'" . ', "Delivery_Data"."Start_Time"), ' . "'Month - YYYY'" . ')  AS  delivery_month')
                    ->get();
            }
            if ($result == null) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }


    //for reconcilation report
    public function GetReconcilationDeliveryVol(array $params, bool &$isfound = true): array
    {
        try {

            if ($params['ReportType'] == null) {

                $result = DB::table('Delivery_Data')
                    ->select(DB::raw('SUM("Net_Volume") as Total_Volume, "Sid", DATE("Sys_Gen_Time") as Gen_Date'))
                    ->where('Sid', $params['Sid'])
                    ->whereRaw('DATE("Sys_Gen_Time") = DATE(?)', [$params['Opening_Date']])
                    ->groupBy('Sid', DB::raw('DATE("Sys_Gen_Time")'))
                    ->get();


                if ($result == null) {
                    return [];
                } else {
                    return $result->toArray();
                }
            } else if ($params['ReportType'] == 1) {    // product wise report
                // product wise
                $result = DB::table('Delivery_Data as d')
                    ->join('Product_List as p', function ($join) {
                        $join->on('d.Product_No', '=', 'p.Product_No')
                            ->on('p.Sid', '=', 'd.Sid');
                    })
                    ->select('p.Product_Name', DB::raw('SUM(d."Net_Volume") as total_volume'))
                    ->where('d.Sid', '=',  $params['Sid'])
                    ->whereRaw('DATE(d."Sys_Gen_Time") = ?', [$params['Opening_Date']])
                    ->groupBy('p.Product_Name')
                    ->get();

                if ($result == null) {
                    return [];
                } else {
                    return $result->toArray();
                }
            } else {
                // if ($result == null) {
                //     return [];
                // } else {
                //     return $result->toArray();
                // }

                return [];
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
}
