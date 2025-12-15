<?php

namespace App\ORM_Model\Deliverydata_Manual\Methods;

use App\ORM_Model\Deliverydata_Manual\Deliverydata_Manual;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DeliveryDataManualRepo extends BaseRepository implements DeliveryDataManualInterface
{
    public function __construct(Deliverydata_Manual $deliverydata_Manual)
    {
        parent::__construct($deliverydata_Manual);
        $this->table = $deliverydata_Manual;
    }
    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            //$params['ReceivedDate'] = date('Y-m-d H:i:s');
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
            $list = $this->table->whereBetween('Sys_Gen_Time', [$params['Start_Date'], $params['End_Date']]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->orderBy('Sys_Gen_Time', 'Desc')
                ->get();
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
                    $join->on('Tank_List.Sid', '=', 'Deliverydata_Manual.Sid')
                        ->on('Tank_List.Tank_No', '=', 'Deliverydata_Manual.Tank_No');
                })
                ->leftJoin('Product_List', function ($join) {
                    $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                        ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                })
                ->whereBetween('Deliverydata_Manual.Sys_Gen_Time', [$fromdate, $todate]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Deliverydata_Manual.Sid', $params['Sid']);
            }
            $list = $list->select([
                'Deliverydata_Manual.Invoice_Date',
                'Deliverydata_Manual.Start_Time',
                'Deliverydata_Manual.Tank_No',
                'Deliverydata_Manual.Net_Volume',
                'Product_List.Product_No',
                'Product_List.Product_Name',
                'Deliverydata_Manual.Sys_Gen_Time',
                'Deliverydata_Manual.Invoice_Qty'
            ])
                ->orderBy('Invoice_Date', 'Asc')
                ->get();
            return $list->toArray();
        } catch (Exception $ex) {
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
    public function FindlastByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where($data)->orderBy('id', 'desc')->first();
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
    public function lastRecordByProduct($data, bool &$isfound = true): array
    {
        try {
            // $latestDeliveries = DB::table('Deliverydata_Manual as d1')
            //     ->select('d1.id as RowId',
            //     //  'd1.*', 'Product_List.Product_Name',
            //     'd1.Sid','d1.id','d1.Site_Id','d1.Start_Time','d1.End_Time','d1.Start_Volume','d1.End_Volume',
            //     'd1.Product_No', "Product_List.Product_Name",'d1.Net_Volume','d1.Start_Height',
            //     'd1.End_Height','d1.Go_Status','d1.Status'
            //     )
            //     ->leftJoin('Product_List', function ($join) {
            //         $join->on('Product_List.Sid', '=', 'd1.Sid')
            //             ->on('Product_List.Product_No', '=', 'd1.Product_No');
            //     })
            //     ->whereIn('d1.id', function ($query) use ($data) {
            //         $query->select(DB::raw('MAX(id)'))
            //             ->from('Deliverydata_Manual')
            //             ->where('Site_Id', $data['Site_Id'])
            //             ->groupBy('Product_No');
            //     })
            //     ->distinct() // Ensures distinct results
            //     ->get();
            $latestDeliveries = DB::table('Deliverydata_Manual as d1')
                ->select(
                    'd1.id as RowId',
                    'd1.Sid',
                    'd1.id',
                    'd1.Tank_No',
                    'd1.Site_Id',
                    'd1.Start_Time',
                    'd1.End_Time',
                    'd1.Sys_Gen_Time',
                    'd1.Start_Volume',
                    'd1.End_Volume',
                    'd1.Product_No',
                    "Product_List.Product_Name",
                    'd1.Net_Volume',
                    'd1.Start_Height',
                    'd1.End_Height',
                    'd1.Go_Status',
                    'd1.Status',
                    'd1.Invoice_Qty',
                    'Product_List.Product_Name',
                    'd1.Invoice_No'
                )
                ->leftJoin('Product_List', function ($join) {
                    $join->on('Product_List.Sid', '=', 'd1.Sid')
                        ->on('Product_List.Product_No', '=', 'd1.Product_No');
                })
                ->where('d1.Site_Id', $data['Site_Id'])
                ->orderBy('d1.id', 'desc') // Order by id in descending order
                ->limit(20) // Limit to the last 5 records
                ->distinct()
                ->get();
            if ($latestDeliveries == null) {
                return [];
            } else {
                return $latestDeliveries->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public function DeleteRecord($primarykey, bool &$isfound = true): bool
    {
        try {

            // $records = $this->OnlyDeleted($primarykey, $isfound);
            $records =  $this->table->find($primarykey)->delete();
            if ($records == null) {
                return false;
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return false;
        }
    }

    //for offloading(Decandation) report
    public function GetOffloadingReportData($params, bool &$isfound = true): array
    {
        try {
            $fromdate = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $todate = date('Y-m-d 23:59:59', strtotime($params['End_Date']));
            // $list = $this->table->whereBetween('Sys_Gen_Time', [$fromdate, $todate]);
            // $list = $list->select([
            //     'Site_Id',
            //     'Delivery_Id',
            //     'Product_No',
            //     'Net_Volume',
            //     'Invoice_No',
            //     'Invoice_Qty',
            //     'Status',
            //     'Transaporter_Name',
            //     'Truck_No',
            //     'Driver_Name',
            //     'Meter_Offloaded_Qty',
            //     'image',
            // ])
            //     ->where('Site_Id', $params['Site_Id'])
            //     ->orderBy('id', 'Desc')
            //     ->get();


            //new query (22022025) // changes done for all option (11082025 - drashti)
            // $params['Site_Id'] == -1 it means ALL Site
            if ($params['Site_Id'] != -1) {
                $list = DB::table('Deliverydata_Manual as d1')
                    ->select(
                        'd1.Site_Id',
                        'd1.Delivery_Id',
                        'sem.Shift_No',
                        'sem.Shift_Id',
                        'd1.Tank_No',
                        'd1.Product_No',
                        'pl.Product_Name',
                        'd1.Net_Volume as received_qty',
                        'd1.Invoice_No',
                        'd1.Invoice_Qty as offloading_qty',
                        'd1.Status',
                        'i.Supply_Point as loaded_from',
                        'd1.Transaporter_Name',
                        'd1.Truck_No',
                        'd1.Driver_Name',
                        'd1.Meter_Offloaded_Qty',
                        'd1.image',
                        'd1.Sys_Gen_Time',
                        'd1.Meter_No',
                        'd1.Start_Volume',
                        'd1.End_Volume',
                        'd1.Start_Height',
                        'd1.End_Height',
                        'd1.Para2 as Supervisor_Name',
                    )
                    ->leftJoin('Product_List as pl', function ($join) {
                        $join->on('pl.Sid', '=', 'd1.Sid')
                            ->on('pl.Product_No', '=', 'd1.Product_No');
                    })
                    ->leftJoin('ShiftEnd_Manual as sem', function ($join) {
                        $join->on('d1.Sid', '=', 'sem.Sid')
                            ->whereBetween('d1.Sys_Gen_Time', [DB::raw('sem."Open_Time"'), DB::raw('sem."Close_Time"')]);
                    })
                    ->leftJoin('Invoice_Data as i', function ($join) {
                        $join->on('d1.Sid', '=', 'i.Sid')
                            ->on('d1.Invoice_No', '=', 'i.Invoice_No');
                    })
                    ->whereBetween('d1.Sys_Gen_Time', [$fromdate, $todate])
                    ->where('d1.Site_Id', $params['Site_Id'])
                    ->orderByDesc('d1.id')
                    ->get();
            } else { //for all site

                $site_access = Session::get('site_access');
                $sitelist = $site_access;
                if ($site_access == "All") {
                } else {
                    $sitelist = explode(',', $site_access);
                }

                $list = DB::table('Deliverydata_Manual as d1')
                    ->select(
                        'd1.Site_Id',
                        'd1.Delivery_Id',
                        'sem.Shift_No',
                        'sem.Shift_Id',
                        'd1.Tank_No',
                        'd1.Product_No',
                        'pl.Product_Name',
                        'd1.Net_Volume as received_qty',
                        'd1.Invoice_No',
                        'd1.Invoice_Qty as offloading_qty',
                        'd1.Status',
                        'i.Supply_Point as loaded_from',
                        'd1.Transaporter_Name',
                        'd1.Truck_No',
                        'd1.Driver_Name',
                        'd1.Meter_Offloaded_Qty',
                        'd1.image',
                        'd1.Sys_Gen_Time',
                        'd1.Meter_No',
                        'd1.Start_Volume',
                        'd1.End_Volume',
                        'd1.Start_Height',
                        'd1.End_Height',
                        'd1.Para2 as Supervisor_Name',
                    )
                    ->leftJoin('Product_List as pl', function ($join) {
                        $join->on('pl.Sid', '=', 'd1.Sid')
                            ->on('pl.Product_No', '=', 'd1.Product_No');
                    })
                    ->leftJoin('ShiftEnd_Manual as sem', function ($join) {
                        $join->on('d1.Sid', '=', 'sem.Sid')
                            ->whereBetween('d1.Sys_Gen_Time', [DB::raw('sem."Open_Time"'), DB::raw('sem."Close_Time"')]);
                    })
                    ->leftJoin('Invoice_Data as i', function ($join) {
                        $join->on('d1.Sid', '=', 'i.Sid')
                            ->on('d1.Invoice_No', '=', 'i.Invoice_No');
                    })
                    ->whereBetween('d1.Sys_Gen_Time', [$fromdate, $todate]);
                if (is_array($sitelist)) {
                    $list = $list
                        ->whereIn('d1.Site_Id', $sitelist)
                        ->orderByDesc('d1.id');
                }
                $list =  $list->get();
            }
            return $list->toArray();
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    //Daily shift Data Report ->Stock Summary(Other Data take from deliveryDataManual table)
    public function getstocksummarydata($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table->whereBetween('Sys_Gen_Time', [$params['Shift_Id']['Open_Time'], $params['Shift_Id']['Close_Time']]);
            $list = $list->select([
                'Sid',
                'Site_Id',
                'Product_No',
                'Net_Volume',
                'Start_Height',
                'Truck_No',
                'Invoice_No',
                'Driver_Name',
                'Transaporter_Name',
                'End_Volume',
                'Invoice_Qty',
                'Tank_No'
            ])
                ->where('Site_Id', $params['Site_Id'])
                ->orderBy('id', 'Desc')
                ->get();
            return $list->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    //manual decantation data display
    public function GetManualDecantationBySid($sid, bool &$isfound = true): array
    {
        try {
            // $records = $this->table::join("Product_List", "Deliverydata_Manual.Product_No", "=", "Product_List.Product_No")
            //     ->select([
            //         'Deliverydata_Manual.id',
            //         'Tank_No',
            //         'Product_Name',
            //         'Start_Volume',
            //         'End_Volume',
            //         'Net_Volume'
            //     ])
            //     ->where('Deliverydata_Manual.Sid', $sid)
            //     ->orderBy('id', 'Desc')
            //     ->get();

            $records = $this->table::join("Product_List", function ($join) {
                $join->on("Deliverydata_Manual.Product_No", "=", "Product_List.Product_No")
                    ->on("Deliverydata_Manual.Sid", "=", "Product_List.Sid");
            })
                ->select([
                    'Deliverydata_Manual.id',
                    'Deliverydata_Manual.Sid',
                    'Tank_No',
                    'Product_Name',
                    'Start_Volume as Open_Stock',
                    'Start_Height as Open_Dip',
                    'End_Volume as Close_Stock',
                    'End_Height as Close_Dip',
                    'Net_Volume as Received_Qty',
                    'Invoice_No as Dnote_No',
                    'Invoice_Qty as Offloading_Qty',
                    'Sys_Gen_Time',
                    'Truck_No',
                    'Driver_Name',
                    'Go_Status',
                    'Status'
                ])
                ->where('Deliverydata_Manual.Sid', $sid)
                ->orderBy('Deliverydata_Manual.id', 'Desc')
                ->limit(10)
                ->get();

            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //add invoice , find sum of invoice qty by invoice no
    public function SelectSumInvoiceQtyByNo($invoice_data, bool &$isfound = true): array
    {
        try {
            $list = $this->table;
            $list = $list->selectRaw('SUM("Invoice_Qty")')
                ->where('Invoice_No', $invoice_data['Invoice_No'])
                ->where('Sid', $invoice_data['Sid'])
                // ->orderBy('id', 'Desc')
                ->get();
            return $list->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }


    //Offloading Approve Data Fetch
    public function GetPendingOffloadingByDate($sitelist, $params, bool &$isfound = true): array
    {
        try {
            $list = DB::table("Deliverydata_Manual as ddm")
                ->join("Site_List", "ddm.Sid", "=", "Site_List.id")
                ->leftjoin('Invoice_Data', function ($join) {
                    $join->on('ddm.Sid', '=', 'Invoice_Data.Sid')
                        ->on('ddm.Invoice_No', '=', 'Invoice_Data.Invoice_No');
                });
            if (is_array($sitelist)) {
                $list = $list->whereIn('ddm.Sid', $sitelist);
            }
            $list = $list->whereBetween(DB::raw('DATE(ddm."Sys_Gen_Time")'), [$params['Start_Date'], $params['End_Date']])
                ->where('Status', 2) // for pending offloading status = 2
                ->orderBy('ddm.Sys_Gen_Time')
                ->select([
                    'ddm.id',
                    'Site_List.Site_Name',
                    'ddm.Site_Id',
                    'ddm.Tank_No',
                    'Invoice_Data.Para1 as Product_Name',
                    'ddm.Invoice_No',
                    'ddm.Invoice_Qty',
                    'ddm.Location_Name',
                    'Invoice_Data.Para2 as Product_Qty',
                    'ddm.Driver_Name',
                    'ddm.Truck_No',
                    'ddm.Transaporter_Name as Transporter',
                    'ddm.Start_Height as Open_Dip',
                    'ddm.End_Height as Close_Dip',
                    'ddm.Start_Volume as Open_Stock',
                    'ddm.End_Volume as Close_Stock',
                    'ddm.Net_Volume as Received_Qty',
                    'ddm.Sys_Gen_Time'
                ])
                ->get();

            return $list->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Find Approved status offloading for validate shiftend finalcheckpoint
    public function GetApprovedOffloadingBy($params, bool &$isfound): array
    {
        try {
            $startDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Open_Time'] : '';
            $endDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Close_Time'] : '';
            $siteId = $params['Site_Id'];

            $results = $this->table
                ->whereBetween('Sys_Gen_Time', [$startDate, $endDate])
                ->where('Status', 2) //Get Approve pending(replace 4 to 2) (27082025)(Gaurav)
                ->where('Site_Id', $siteId)
                ->select('Status')
                ->First();
            if ($results == null) {
                return [];
            } else {
                return $results->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }


    //find delivery for perticular shift product wise for shiftend finalcheckpoint
    public function FindDeliveryofShiftForVerify($params, bool &$isfound): array
    {
        try {
            $startDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Open_Time'] : '';
            $endDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Close_Time'] : '';
            $siteId = $params['Site_Id'];

            $results = $this->table
                ->whereBetween('Sys_Gen_Time', [$startDate, $endDate])
                ->where('Site_Id', $siteId)
                ->select('Site_Id', 'Product_No')
                ->selectRaw('SUM("Invoice_Qty") as total_invoice_qty, COUNT("Invoice_Qty") as invoice_count')
                ->groupBy('Product_No', 'Site_Id')
                ->get();
            return $results->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //fetch offloading data for modification
    public function GetOffloadingForModification($params, bool &$isfound = true): array
    {
        try {

            $records = DB::table('Deliverydata_Manual as dm')
                ->join('Product_List as pl', function ($join) {
                    $join->on('dm.Product_No', '=', 'pl.Product_No')
                        ->on('dm.Sid', '=', 'pl.Sid');
                })
                ->leftJoin('Invoice_Data as i', function ($join) {
                    $join->on('dm.Sid', '=', 'i.Sid')
                        ->on('dm.Invoice_No', '=', 'i.Invoice_No');
                })
                ->select([
                    'dm.id',
                    'dm.Sid',
                    'dm.Site_Id',
                    'Tank_No',
                    'dm.Product_No',
                    'Product_Name',
                    'Start_Volume as Open_Stock',
                    'Start_Height as Open_Dip',
                    'End_Volume as Close_Stock',
                    'End_Height as Close_Dip',
                    'Net_Volume as Received_Qty',
                    'dm.Invoice_No as Dnote_No',
                    'i.Para2 as Dnote_Qty',
                    'i.id as invoice_id',
                    'Invoice_Qty as Offloading_Qty',
                    'Sys_Gen_Time',
                    'Truck_No',
                    'Driver_Name',
                    'Go_Status',
                    'Status'
                ])
                ->where('dm.Sid', $params['Sid'])
                ->whereBetween(DB::raw('DATE(dm."Sys_Gen_Time")'), [$params['Start_Date_offloading'], $params['End_Date']])
                ->orderByDesc('dm.id')
                ->get();


            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
