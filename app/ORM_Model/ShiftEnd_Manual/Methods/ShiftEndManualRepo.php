<?php

namespace App\ORM_Model\ShiftEnd_Manual\Methods;

use App\Helper\CommonHelper;
use App\Helper\DateTimeHelper;
use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ShiftEnd_Manual\ShiftEnd_Manual;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShiftEndManualRepo extends BaseRepository implements ShiftEndManualInterface
{
    public function __construct(ShiftEnd_Manual $ShiftEndManual)
    {
        parent::__construct($ShiftEndManual);
        $this->table = $ShiftEndManual;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('Shift_No', $params)) {
                $data['Shift_No'] = $params['Shift_No'];
            }
            if (array_key_exists('Open_Time', $params)) {
                $data['Open_Time'] = $params['Open_Time'];
            }
            if (array_key_exists('Close_Time', $params)) {
                $data['Close_Time'] = $params['Close_Time'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Pump_Json', $params)) {
                $data['Pump_Json'] = $params['Pump_Json'];
            }
            if (array_key_exists('Tank_Json', $params)) {
                $data['Tank_Json'] = $params['Tank_Json'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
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
            if (array_key_exists('ShiftStatus', $params)) {
                $data['ShiftStatus'] = $params['ShiftStatus'];
            }
            if (array_key_exists('Shift_Json', $params)) {
                $data['Shift_Json'] = $params['Shift_Json'];
            }
            if (array_key_exists('ExtraJson', $params)) {
                $data['ExtraJson'] = $params['ExtraJson'];
            }
            if (array_key_exists('isShiftVerified', $params)) {
                $data['isShiftVerified'] = $params['isShiftVerified'];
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
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('Shift_No', $params)) {
                $data['Shift_No'] = $params['Shift_No'];
            }
            if (array_key_exists('Open_Time', $params)) {
                $data['Open_Time'] = $params['Open_Time'];
            }
            if (array_key_exists('Close_Time', $params)) {
                $data['Close_Time'] = $params['Close_Time'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Pump_Json', $params)) {
                $data['Pump_Json'] = $params['Pump_Json'];
            }
            if (array_key_exists('Tank_Json', $params)) {
                $data['Tank_Json'] = $params['Tank_Json'];
            }
            if (array_key_exists('DSM_Deposit_Json', $params)) {
                $data['DSM_Deposit_Json'] = $params['DSM_Deposit_Json'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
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
            if (array_key_exists('ShiftStatus', $params)) {
                $data['ShiftStatus'] = $params['ShiftStatus'];
            }
            if (array_key_exists('Shift_Json', $params)) {
                $data['Shift_Json'] = $params['Shift_Json'];
            }
            if (array_key_exists('ExtraJson', $params)) {
                $data['ExtraJson'] = $params['ExtraJson'];
            }
            if (array_key_exists('isShiftVerified', $params)) {
                $data['isShiftVerified'] = $params['isShiftVerified'];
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
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    //Update ShiftJson(10022025)(Gaurav)
    public function UpdateShiftJson($primarykey, array $params, bool &$issaved = true): ?bool
    {
        //it will be use when user enter pumpreading,tankreading,sale(Card,Credit),balancing and many more events
        try {
            // Build dynamic JSON payload
            $jsonData = json_encode($params);

            $udpate =  DB::table('ShiftEnd_Manual')
                ->where('id', $primarykey)
                ->update([
                    'Shift_Json' => DB::raw("
                                    jsonb_set(
                                        \"Shift_Json\", 
                                        '{0}', 
                                        \"Shift_Json\"->0 || '{$jsonData}'::jsonb
                                    )
                                ")
                ]);
            if ($udpate == 0) {
                return false;
            } else {
                return true;
            }
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return false;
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

    public function GetShiftList(array $params): array
    {
        try {
            $start_date = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $end_date = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $shift = $this->table->where('Sid', $params['Sid'])->where('Open_Time', '>=', $start_date)
                ->where('Close_Time', '<=', $end_date)
                ->where('Status', 1)
                ->orderBy('Shift_Id', 'Desc')
                ->get(['*']);
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
    //Get latest shift for shift end
    public function GetShiftBySite($siteid, bool &$isfound = true): array
    {
        try {
            $shift = $this->table
                ->select([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    DB::raw('CHR(64 + "Shift_No"::int) AS "Shift_No_Letter"'),
                    'Open_Time',
                    'Close_Time',
                    'Status'
                ])
                ->where('Site_Id', $siteid)
                ->where('Status', 0)
                ->orderBy('Shift_Id', 'Desc')
                ->limit(1)
                ->get();
            if ($shift == null) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Get closed shift for shift change vue table
    public function GetClosedShiftBySite($siteid, bool &$isfound = true): array
    {
        try {
            $shift = $this->table
                ->select([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    DB::raw('CHR(64 + "Shift_No"::int) AS "Shift_No_Letter"'),
                    'Open_Time',
                    'Close_Time',
                    'Status',
                    'isShiftVerified',
                ])
                ->where('Site_Id', $siteid)
                ->where('Status', 1)
                ->orderBy('Shift_Id', 'Desc')
                ->limit(25)
                ->get();
            if ($shift == null) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Find Last shift data for update end tot..
    public function FindLastShiftData($params, bool &$isfound = true): array
    {
        try {
            $shift = $this->table
                ->where('Sid', $params['Sid'])
                ->where('Status', 0)
                ->orderBy('Shift_Id', 'Desc')
                ->First([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    'Open_Time',
                    'Close_Time',
                    'Status',
                ]);
            if ($shift == null) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    //For Attendent Bal. Find Shift Id List By Date
    public function GetShiftByOpenTime($params, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    'Status',
                    'isShiftVerified',
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_No", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->where('Status', 1)
                ->where('ShiftStatus', 0) // this is for fetch only which shift (ShiftStatus = 0),so user can not add any trx in end shift (12052025)
                ->whereDate('Open_Time', $start_date)
                ->orderBy('Shift_Id', 'ASC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //shift data report
    public function GetShiftAttendentData($params, bool &$isfound = true): array
    {
        try {

            // $shift_id = $params['Shift_Id'];
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];
            // $startDate = $params['Start_Date'];

            //test this
            $list  = $this->table
                // ->selectRaw("jsonb_array_elements(\"DSM_Deposit_Json\"->'shiftdata_dsm') AS user_info, \"DSM_Deposit_Json\"->'image' AS image")
                ->selectRaw("jsonb_array_elements(\"DSM_Deposit_Json\"->'Card'->'shiftdata_dsm') AS user_info, \"DSM_Deposit_Json\"->'Card'->'image'->'card' AS image,\"DSM_Deposit_Json\"->'Deposit'->'Deposit_Slip'->'Deposit' AS deposit_img")
                // ->where('Shift_Date', $startDate)
                ->where('Site_Id', $siteId)
                ->where('Shift_Id', $Shift_Id)
                ->where('Shift_No', $Shift_No)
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

    //Daily shift data report ->Pump_Json,Tank_Json,DSM_Deposit_Json
    public function GetDailyShiftData($params, bool &$isfound = true): array
    {
        try {
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];

            // $list  = $this->table
            //     ->selectRaw("jsonb_array_elements(\"Pump_Json\") AS pump_info")
            //     // ->selectRaw("jsonb_array_elements(\"Tank_Json\") AS tank_info")
            //     ->selectRaw("jsonb_array_elements(\"DSM_Deposit_Json\"->'shiftdata_dsm') AS user_info")
            //     ->where('Site_Id', $siteId)
            //     ->where('Shift_Id', $Shift_Id)
            //     ->where('Shift_No', $Shift_No)
            //     ->get();
            $list = DB::table('ShiftEnd_Manual as sem')
                ->select(
                    'sem.Site_Id',
                    'sem.Shift_Id',
                    'sem.Shift_No',
                    'nozzle.Pump_No',
                    'nozzle.Nozzle_No',
                    'prod.Product_Name',
                    'sem.Open_Time',
                    'sem.Close_Time',
                    DB::raw("pump_info->>'Start_Totalizer' AS Start_Totalizer"),
                    DB::raw("pump_info->>'End_Totalizer' AS End_Totalizer"),
                    'pump_info as pump_info_json'
                )
                ->leftJoin(DB::raw('LATERAL jsonb_array_elements(sem."Pump_Json") AS pump_info'), function ($join) {
                    $join->on(DB::raw('TRUE'), '=', DB::raw('TRUE'));
                })
                ->leftJoin('Nozzle_List as nozzle', function ($join) {
                    $join->on(DB::raw('(pump_info->>\'Nozzle_No\')::INTEGER'), '=', 'nozzle.Nozzle_No')
                        ->on(DB::raw('(pump_info->>\'Pump_No\')::INTEGER'), '=', 'nozzle.Pump_No')
                        ->on('sem.Site_Id', '=', 'nozzle.Site_Id');
                })
                ->leftJoin('Product_List as prod', function ($join) {
                    $join->on('nozzle.Product_No', '=', 'prod.Product_No')
                        ->on('nozzle.Site_Id', '=', 'prod.Site_Id');
                })
                ->where('sem.Site_Id', $siteId)
                ->where('sem.Shift_Id', $Shift_Id)
                ->where('sem.Shift_No', $Shift_No)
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

    //DSM_Deposit_Json shift data Attendant Balancing Data
    public function GetDSMDepositData($params, bool &$isfound = true): array
    {
        try {
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];

            // $list  = $this->table
            //     ->selectRaw("jsonb_array_elements(\"Pump_Json\") AS pump_info")
            //     // ->selectRaw("jsonb_array_elements(\"Tank_Json\") AS tank_info")
            //     ->selectRaw("jsonb_array_elements(\"DSM_Deposit_Json\"->'shiftdata_dsm') AS user_info")
            //     ->where('Site_Id', $siteId)
            //     ->where('Shift_Id', $Shift_Id)
            //     ->where('Shift_No', $Shift_No)
            //     ->get();


            $list = DB::table('ShiftEnd_Manual')
                ->selectRaw('key, value')
                ->crossJoin(DB::raw('jsonb_each_text("DSM_Deposit_Json")'))
                ->where('Site_Id', $siteId)
                ->where('Shift_Id', $Shift_Id)
                ->where('Shift_No', $Shift_No)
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

    // Daily shift data report -> Stock Summary
    public function GetdailystocksummaryReport($params, bool &$isfound = true): array
    {
        try {
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];

            $list = DB::table('ShiftEnd_Manual')
                ->select('tank_info', 'Product_List.Product_Name', 'Product_List.Product_No')
                ->join(DB::raw('LATERAL jsonb_array_elements("ShiftEnd_Manual"."Tank_Json") AS tank_info'), DB::raw('TRUE'), DB::raw('TRUE'))
                ->join('Tank_List', function ($join) {
                    $join->on('Tank_List.Tank_No', '=', DB::raw("(tank_info->>'Tank_No')::smallint"))
                        ->on('Tank_List.Site_Id', '=', 'ShiftEnd_Manual.Site_Id');
                })
                ->join('Product_List', function ($join) {
                    $join->on('Product_List.Site_Id', '=', 'Tank_List.Site_Id')
                        ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                })
                ->where('ShiftEnd_Manual.Site_Id', $siteId)
                ->where('ShiftEnd_Manual.Shift_Id', $Shift_Id)
                ->where('ShiftEnd_Manual.Shift_No', $Shift_No)
                ->orderBy('Tank_List.Tank_No')
                ->get();

            if ($list->isEmpty()) {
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

    //Daily shift data report ->DSM_Deposit_Json
    public function GetDailyShiftDSMData($params, bool &$isfound = true): array
    {
        try {
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];

            $list  = $this->table
                ->selectRaw("jsonb_array_elements(\"DSM_Deposit_Json\"->'Card'->'shiftdata_dsm') AS user_info")
                ->where('Site_Id', $siteId)
                ->where('Shift_Id', $Shift_Id)
                ->where('Shift_No', $Shift_No)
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

    //get all shift(ope/close) for manual sale entry
    public function GetShiftListForManualSite($params, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();

            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    'Status',
                    "ShiftStatus",
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_No", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->where('ShiftStatus', 0) // this is for fetch only which shift (ShiftStatus = 0),so user can not add any trx in end shift (12052025)
                ->whereDate('Open_Time', $start_date)
                ->orderBy('Shift_No', 'ASC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //shift data for manual sale
    public function GetManualSiteShiftDifference($params, bool &$isfound = true): array
    {
        try {

            // $shift_id = $params['Shift_Id'];
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $siteId = $params['Site_Id'];
            // $startDate = $params['Start_Date'];

            $query = "
                SELECT 
                    \"ShiftEnd_Manual\".\"Site_Id\",
                    \"Shift_Id\",
                    \"Shift_No\",
                    \"Status\",
                    pump ->> 'Product_No' AS Product_No,
                    UPPER(SUBSTRING(\"Product_List\".\"Product_Name\", 1, 1)) || LOWER(SUBSTRING(\"Product_List\".\"Product_Name\", 2)) AS Product_Name,
                    SUM((pump ->> 'Difference_Tot')::int) AS Total_Difference
                FROM 
                    \"ShiftEnd_Manual\"
                    CROSS JOIN LATERAL jsonb_array_elements(\"Pump_Json\") AS pump
                    INNER JOIN \"Product_List\" 
                        ON \"Product_List\".\"Site_Id\" = \"ShiftEnd_Manual\".\"Site_Id\" 
                        AND \"Product_List\".\"Product_No\" = (pump ->> 'Product_No')::int
                WHERE 
                    \"ShiftEnd_Manual\".\"Site_Id\" = '$siteId'
                    AND \"Shift_Id\" = $Shift_Id
                    AND \"Shift_No\" = $Shift_No
                GROUP BY 
                    \"ShiftEnd_Manual\".\"Site_Id\",
                    \"Shift_Id\",
                    \"Shift_No\",
                    \"Status\",
                    Product_No,
                    \"Product_List\".\"Product_Name\"
                ORDER BY 
                    Product_No;
            ";
            $list = DB::select($query);
            if ($list == null) {
                return [];
            } else {
                return $list;
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Get Shift for Tally report
    public function GetShiftForTally($params, bool &$isfound = true): array
    {
        try {
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table::join("Site_List", "ShiftEnd_Manual.Sid", "=", "Site_List.id")
                ->select([
                    'ShiftEnd_Manual.Site_Id',
                    'ShiftEnd_Manual.Open_Time',
                    'ShiftEnd_Manual.Close_Time',
                    'ShiftEnd_Manual.Shift_Id',
                    'ShiftEnd_Manual.Shift_No',
                ]);
            // ->where('Site_List.isManual', 0); //Get only connected sites  //disable when you have run cron for all sites
            if (is_array($params['Site_Id'])) {
                $shift = $shift->whereIn('ShiftEnd_Manual.Site_Id', $siteid);
            }
            // ->where('Status', 1)
            $shift = $shift->whereDate('Open_Time', $start_date)
                // ->where('isShiftVerified', 1) //Fetch shift which is verified only from (Gaurav(06052025))
                ->whereRaw('"Close_Time" - "Open_Time" > INTERVAL \'1 hour\'')
                ->orderBy('Shift_No')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                // return $shift->toArray();
                // Convert the result to an array and group by Site_Id
                return $shift->groupBy('Site_Id')->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    public function ShiftCountBySid($params, bool &$isfound = true): array
    {
        try {
            $findCound = $this->table
                ->where('Sid', $params['Sid'])
                ->whereDate('Open_Time', $params['Open_Time'])
                ->count();
            $data = [
                'count' => $findCound
            ];
            return $data;
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetShiftIdByTrxDate($params, bool &$isfound = true): array
    {
        try {
            $findData = $this->table
                ->where('Sid', $params['Sid'])
                ->where('Open_Time', '<=', $params['Transaction_Date'])
                ->where('Close_Time', '>=', $params['Transaction_Date'])
                ->first(['Sid', 'Site_Id', 'Shift_Id']);

            if ($findData == null) { // it means trx is from current shift that's why we retriving last shiftid and increment it by 1
                $findData = $this->table
                    ->where('Sid', $params['Sid'])
                    ->orderBy('id', 'desc')
                    ->first(['Sid', 'Site_Id', 'Shift_Id']);

                if ($findData) {
                    $findData->Shift_Id = $findData->Shift_Id + 1;
                    // If $findData is an array, use:
                    // $findData['Shift_Id'] = $findData['Shift_Id'] + 1;
                }
            }

            if ($findData != null) {
                return $findData->toArray();
            } else {
                return [];
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //For manual site tally data fetch last close data
    public function LastCloseShiftIdBySid($params, bool &$isfound = true): array
    {
        try {
            $findData = $this->table
                ->whereIn('Site_Id', [$params['Site_Id']])
                ->where('Shift_Id', $params['Shift_Id'])
                ->where('Status', 1) //only Close shift fetch
                ->orderBy('id', 'desc')
                ->get([
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    'Open_Time',
                    'Close_Time',
                ]);
            if ($findData != null) {

                return $findData->groupBy('Site_Id')->toArray();
            } else {
                return [];
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Get shift list for Report(trx)
    public function GetShiftForReport(array $params, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_Id", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->whereDate('Open_Time', $start_date)
                ->orderBy('Shift_Id', 'ASC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Fetch Site Shifts OpenDates
    public function GetSiteShiftOpenDates($rocode, bool &$isfound = true): array
    {
        try {
            $sitecountry = CommonHelper::FetchPlantCountry($rocode);
            $Date = date("Y-m-d", strtotime("-5 days"));
            if ($sitecountry === 7) {
                //Open 10 or 11 days for Site user to enter Records Only For Rawanda Country
                $Date = date("Y-m-d", strtotime("-30 days"));
            }
            $User = Auth::guard('admin')->user();
            $shift = $this->table
                ->selectRaw('DISTINCT(DATE("Open_Time")) as open_date')
                ->where('ShiftStatus', 0) // this is for fetch only which shift (ShiftStatus = 0),so user can not add any trx in end shift (12052025)
                ->where('Site_Id', $rocode);
            if ($User->Role_Id === 4) {
                $shift = $shift->whereRaw('DATE("Open_Time") > ?', [$Date]);
            }
            $shift = $shift->orderByRaw('DATE("Open_Time")')
                ->pluck('open_date');
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //fetch site ids for todays open shift
    public function GetAllLastOpenShifts($ismrng, bool &$isfound = true): array
    {
        try {
            $datetime = DateTimeHelper::ZambiaDateTime();
            $araytime = explode(" ", $datetime);
            $date = $araytime[0];
            if ($ismrng == true) {
                $site = $this->table->select('Site_Id', 'Shift_Id', 'Open_Time')
                    ->where('Status', '0')
                    ->whereRaw('DATE("Open_Time") != ?', [$date])->distinct()->get();
            } else {
                $site = $this->table->select('Site_Id', 'Shift_Id', 'Open_Time')
                    ->where('Status', '0')
                    ->whereRaw('DATE("Close_Time") != ?', [$date])->distinct()->get();
            }
            if (count($site) == 0) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //this is for Recon. report (month,)
    public function GetShiftendManualList(array $params): array
    {
        try {
            $start_date = date('Y-m', strtotime($params['Start_Date']));
            // $start_date = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $end_date = date('Y-m-d 23:59:59', strtotime($params['End_Date']));

            $reportSDate = date('Y-m-01 00:00:00', strtotime($params['Start_Date']));
            //this date is for when they want  data in selected month only means (01 to 30) no require next month short shift 
            $reportEDate = date('Y-m-d 23:59:59', strtotime($params['End_Date']));

            //temp stop (but it is working, if they want month first short shift require in last month soo we need to open this)
            // $reportEDate = date('Y-m-01 07:00:00', strtotime("+1 month", strtotime($params['Start_Date'])));

            if ($params['Sid'] === 45) {
                //This is only For KP19  Site Because this is DepoSite sooo(Gaurav(02052025))           
                $reportSDate = date('Y-m-01 00:00:00', strtotime($params['Start_Date']));
                $reportEDate = date('Y-m-d 23:59:59', strtotime($params['End_Date']));
            }
            //it is not response actual so wee need to modify
            // if ($params['IsRoManual'] == 0) {
            //     //this is only for connected sites
            //     $reportSDate = date('Y-m-01 07:30:00', strtotime($params['Start_Date']));
            //     $reportEDate = date('Y-m-d 07:25:00', strtotime("+1 month", strtotime($params['Start_Date'])));
            // }

            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                $shift = $this->table
                    ->select(
                        'ShiftEnd_Manual.Sid',
                        'ShiftEnd_Manual.Site_Id',
                        'ShiftEnd_Manual.Shift_Id',
                        'ShiftEnd_Manual.Open_Time',
                        'ShiftEnd_Manual.Close_Time',
                        'ShiftEnd_Manual.Status',
                        'Product_List.Product_No',
                        'Product_List.Product_Name'
                    )
                    ->leftJoin('Tank_List', 'Tank_List.Sid', '=', 'ShiftEnd_Manual.Sid')
                    ->leftJoin('Product_List', function ($join) {
                        $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                            ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                    })
                    ->where('ShiftEnd_Manual.Sid', '=', $params['Sid']) // Replace with dynamic Sid value if needed
                    // ->whereRaw('TO_CHAR("ShiftEnd_Manual"."Open_Time", \'YYYY-MM\') = ?', [$start_date])
                    ->whereBetween('ShiftEnd_Manual.Open_Time', [$reportSDate, $reportEDate])
                    // ->where('ShiftEnd_Manual.Open_Time', '>=', $start_date)
                    // ->where('ShiftEnd_Manual.Close_Time', '<=', $end_date)
                    ->where('ShiftEnd_Manual.Status', '=', 1)
                    // ->where('Product_List.Product_No','=', $params['Product_No'])
                    ->groupby(
                        'Product_List.Product_No',
                        'Product_List.Product_Name',
                        'ShiftEnd_Manual.Sid',
                        'ShiftEnd_Manual.Site_Id',
                        'ShiftEnd_Manual.Shift_Id',
                        'ShiftEnd_Manual.Open_Time',
                        'ShiftEnd_Manual.Close_Time',
                        'ShiftEnd_Manual.Status',
                    )
                    ->orderBy('ShiftEnd_Manual.Shift_Id', 'ASC');
                if (isset($params['Product_No']) && $params['Product_No'] != null) {
                    $shift = $shift->where('Product_List.Product_No', '=', $params['Product_No']);
                }
                $shift = $shift->get();
            } else {
                $shift = $this->table->where('Sid', $params['Sid'])->where('Open_Time', '>=', $start_date)
                    ->where('Close_Time', '<=', $end_date)
                    ->where('Status', 1)
                    ->orderBy('Open_Time')
                    // ->orderBy('Shift_Id', 'Desc')
                    ->get(['*']);
            }
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }


    //shiftlist ddl by site id in transaction modification
    public function FetchShiftListBySid(array $data, $isfound): array
    {
        try {

            $opentime_currshift = $this->table->select('Open_Time')
                ->where('Shift_Id', $data['Shift_Id'])
                ->where('Site_Id', $data['Site_Id'])
                ->get();
            $array_opentime = $opentime_currshift->toArray();

            //added this to filter shift ids in dropdowm(not to show all shift ids)
            $datebeforeshift =  date('Y-m-d H:i:s', strtotime($array_opentime[0]['Open_Time'] . ' -15 days'));
            $dateaftershift =  date('Y-m-d H:i:s', strtotime($array_opentime[0]['Open_Time'] . ' +2 days'));


            $list = $this->table
                ->selectRaw('DISTINCT ON ("Shift_Id") "Shift_Id", "Open_Time", CONCAT(\'Shift \', "Shift_Id", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS "Mod_Shift_Id"')
                ->where('Site_Id', '=', $data['Site_Id'])
                ->whereBetween('Open_Time', [$datebeforeshift, $dateaftershift])
                ->orderBy('Shift_Id')
                ->get();
            if (count($list) == 0) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }


    //Shift End Report
    public function GetShiftEndReport($sitelist, array $data, bool &$isfound = true): array
    {
        try {
            $start_date = $data['Start_Date'];
            $end_date = $data['End_Date'];
            $sid = $data['Sid'];

            $result = DB::table('ShiftEnd_Manual as se')
                ->leftJoin('Transactions as t', function ($join) {
                    $join->on('se.Sid', '=', 't.Sid')
                        ->whereRaw('t."Transaction_Date" BETWEEN se."Open_Time" AND se."Close_Time"');
                })
                ->leftJoin('Deliverydata_Manual as dd', function ($join) {
                    $join->on('se.Sid', '=', 'dd.Sid')
                        ->whereRaw('dd."Sys_Gen_Time"::TIMESTAMP BETWEEN se."Open_Time" AND se."Close_Time"');
                })
                ->selectRaw('
                se."Sid",
                se."Site_Id",
                se."Shift_Id",
                se."Shift_No",
                se."Open_Time",
                se."Close_Time",
                se."ShiftStatus",
                jsonb_array_length(se."Pump_Json"::jsonb) AS pump_cnt,
                jsonb_array_length(se."Tank_Json"::jsonb) AS tank_cnt,
                COALESCE(SUM(t."Amount"), 0) AS total_sale,
                COALESCE(COUNT(t."MOP") FILTER (WHERE t."MOP" = \'CREDIT\'), 0) AS credit_sale,
                COALESCE(COUNT(t."MOP") FILTER (WHERE t."MOP" = \'CARD\'), 0) AS card_sale,
                COALESCE(SUM(t."Amount") FILTER (WHERE t."MOP" = \'CASH\'), 0) AS cash_sale,
                se."DSM_Deposit_Json"->\'Deposit\' ->\'Deposit_Slip\' ->>\'Deposit_Slip_Amount\' AS deposit_slip_amount,
                COUNT(DISTINCT dd."Sys_Gen_Time") AS delivery_count
            ')
                ->where('se.Status', '1')
                ->whereBetween('se.Open_Time', [$start_date, $end_date])
                ->groupBy('se.Sid', 'se.Site_Id', 'se.Shift_Id', 'se.Shift_No', 'se.Open_Time', 'se.Close_Time', 'se.Pump_Json', 'se.Tank_Json', 'se.DSM_Deposit_Json', 'se.ShiftStatus')
                // ->orderBy('se.Open_Time')
                ->orderBy('se.Shift_Id', 'DESC');
            if ($sid != -1) { // for particular site 
                $result = $result->where('se.Sid', $sid);
            } else {
                if (is_array($sitelist)) {
                    $result = $result->whereIn('se.Sid', $sitelist);
                }
            }
            $result = $result->get();

            if (count($result) == 0) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Fetch Shift Json by site and shift
    public function GetShiftJsonByShift($params, bool &$isfound = true): array
    {
        try {
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : '';
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : '';
            $list = $this->table->where('Site_Id', $params['Site_Id'])
                ->where('Shift_No', $Shift_No)
                ->where('Shift_Id', $Shift_Id)
                ->select(
                    'id',
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    'Status',
                    'ShiftStatus',
                    'Shift_Json',
                    DB::raw("COALESCE((\"Shift_Json\"->0->>'Collected_Amount')::numeric, 0) AS Collected_Amount"),
                    DB::raw("COALESCE((\"Shift_Json\"->0->>'CASHSale_Amount')::numeric, 0) AS CashSale_Amount"),
                    DB::raw("COALESCE((\"Shift_Json\"->0->>'DepositSale_Amount')::numeric, 0) AS DepositSale_Amount"),
                    DB::raw("COALESCE((\"Shift_Json\"->0->>'PettyCashAmount')::numeric, 0) AS PettyCash_Amount"),
                )
                ->get();
            if (count($list) == 0) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Fetch Shift List For ShiftEnd Final Check Point(12022025)
    public function FetchShiftListForFinalCheck($params, bool &$isfound = true): array
    {
        try {
            //This function is for only use in ShiftEnd Final CheckPoint
            $user = Auth::guard('admin')->user();
            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    'Status',
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_No", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->where('Status', 1)
                ->whereDate('Open_Time', $start_date)
                ->orderBy('Shift_No', 'ASC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //get shift row for manual sale to filter attendant (20022025)
    public function FetchShiftByShiftId($params, bool &$isfound = true): array
    {
        try {
            //this function is use for filter attendant for manual sale
            $ShiftId = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : 0;
            $shift = $this->table
                ->where('Site_Id', $params['Site_Id'])
                ->where('Shift_Id', $ShiftId)
                ->where('Status', 1) //which is closed(because when shift is closed then we could filter selected attendant)
                ->orderBy('Shift_Id', 'Desc')
                ->First([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Shift_Id',
                    'Shift_No',
                    'Open_Time',
                    'Close_Time',
                    'Pump_Json',
                    'Status',
                ]);
            if ($shift == null) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    //update endtot -  pump modification
    public function UpdatePumpJsonForModifyEndTot($data, bool &$issaved = true)
    {
        try {

            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            // $attendant = $data['Attendant'];
            $productName = $data['Product_Name'];
            $isELCSelected = $data['isELCSelected'];
            $mode = $data['Mode'];
            $duno = $data['DU_No'];
            $pumpNo = $data['Pump_No'];
            $nozzleNo = $data['Nozzle_No'];

            $IsEndUpdate = $data['IsEndUpdate'];
            if ($IsEndUpdate == true) {     //Update currrent shift's end tot and difference_tot
                $endTotalizer = $data['End_Tot'];
                $differenceTot = $data['Diff'];
                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Pump_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'Product_Name' = ? 
                    AND indx_json->'isELCSelected' = ?::jsonb 
                    AND indx_json->>'Mode' = ? 
                    AND indx_json->>'DU_No' = ?
                    AND indx_json->>'Pump_No' = ? 
                    AND indx_json->>'Nozzle_No' = ?
                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Pump_Json\" = jsonb_set(
                    jsonb_set(
                        \"Pump_Json\",
                        ARRAY[(subquery.indx - 1)::text, 'End_Totalizer'],
                        ?::jsonb
                    ),
                    ARRAY[(subquery.indx - 1)::text, 'Difference_Tot'],
                    ?::jsonb
                )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $productName,
                    json_encode($isELCSelected),
                    $mode,
                    $duno,
                    $pumpNo,
                    $nozzleNo,
                    json_encode($endTotalizer),
                    json_encode($differenceTot)
                ]);
            } else {   //Update next shift's start tot and difference_tot

                $starttot =  $data['Start_Tot'];
                $nextdiff = $data['Next_Diff'];

                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Pump_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'Product_Name' = ? 
                    AND indx_json->'isELCSelected' = ?::jsonb
                    AND indx_json->>'Mode' = ? 
                    AND indx_json->>'Pump_No' = ? 
                    AND indx_json->>'Nozzle_No' = ?
                    AND indx_json->>'DU_No' = ?

                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Pump_Json\" = jsonb_set(
                    jsonb_set(
                        \"Pump_Json\",
                        ARRAY[(subquery.indx - 1)::text, 'Start_Totalizer'],
                        ?::jsonb
                    ),
                    ARRAY[(subquery.indx - 1)::text, 'Difference_Tot'],
                    ?::jsonb
                )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $productName,
                    json_encode($isELCSelected),
                    $mode,
                    $pumpNo,
                    $nozzleNo,
                    $duno,
                    json_encode($starttot),
                    json_encode($nextdiff)
                ]);
            }
            if ($update == true) {
                return true;
            } else {
                return false;
            }
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }


    //fetch next shift's end tot (pump)
    public function FetchNextShiftEndTot($data, bool &$isfound = true): array
    {
        try {
            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            $productName = $data['Product_Name'];
            $isELCSelected = $data['isELCSelected'];
            $mode = $data['Mode'];
            $pumpNo = $data['Pump_No'];
            $nozzleNo = $data['Nozzle_No'];
            $du_no =  $data['DU_No'];

            $record = DB::select("
            SELECT indx_json->>'End_Totalizer' AS End_Totalizer
            FROM (
                SELECT jsonb_array_elements(\"ShiftEnd_Manual\".\"Pump_Json\") AS indx_json
                FROM \"ShiftEnd_Manual\"
                WHERE \"Site_Id\" = ? AND \"Shift_Id\" = ?
            ) subquery
            WHERE indx_json->>'Product_Name' = ?
            AND indx_json->'isELCSelected' = ?::jsonb
            AND indx_json->>'Mode' = ? 
            AND indx_json->>'Pump_No' = ?
            AND indx_json->>'Nozzle_No' = ?
            AND indx_json->>'DU_No' = ?
            
        ", [$siteId, $shiftId, $productName,  json_encode($isELCSelected), $mode, $pumpNo, $nozzleNo, $du_no]);

            if (count($record) > 0) {
                $array_record = json_decode(json_encode($record[0]), true);
                return $array_record;
            } else {
                return [];
            }
            return $record;
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    //update end vol - tank modification
    public function UpdateTankJsonForModifyEndVol($data, bool &$issaved = true)
    {
        try {

            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            $tank_no = $data['Tank_No'];
            $IsEndUpdate = $data['IsEndUpdate'];
            if ($IsEndUpdate == true) {     //Update currrent shift's end tot and difference_tot
                $endvol = $data['End_Vol'];
                $closedip = $data['Close_Dip'];
                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Tank_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'Tank_No' = ? 
                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Tank_Json\" = jsonb_set(
                    jsonb_set(
                        jsonb_set(
                            \"Tank_Json\",
                            ARRAY[(subquery.indx - 1)::text, 'End_Volume'],
                            ?::jsonb
                        ),
                        ARRAY[(subquery.indx - 1)::text, 'Ini_Final_Volume'],
                        ?::jsonb
                    ),
                    ARRAY[(subquery.indx - 1)::text, 'Close_Dip'],
                    ?::jsonb
                )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $tank_no,
                    json_encode($endvol),
                    json_encode($endvol),
                    json_encode($closedip)
                ]);
            } else {   //Update next shift's start tot and difference_tot

                $startvol =  $data['Start_Vol'];
                $opendip = $data['Open_Dip'];

                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Tank_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'Tank_No' = ? 
                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Tank_Json\" = jsonb_set(
                    jsonb_set(
                        jsonb_set(
                            \"Tank_Json\",
                            ARRAY[(subquery.indx - 1)::text, 'Start_Volume'],
                            ?::jsonb
                        ),
                        ARRAY[(subquery.indx - 1)::text, 'Ini_Volume'],
                        ?::jsonb
                    ),
                    ARRAY[(subquery.indx - 1)::text, 'Open_Dip'],
                    ?::jsonb
                )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $tank_no,
                    json_encode($startvol),
                    json_encode($startvol),
                    json_encode($opendip)
                ]);
            }

            if ($update == true) {
                return true;
            } else {
                return false;
            }
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }

    //Find Tank_Json Vol data for Check offloading 
    public function FindTankJsonDataVol($params, bool &$isfound = true): array
    {
        try {
            $siteId = $params['Site_Id'];
            $shiftId = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;

            // $results = $this->table
            //     ->selectRaw("
            //             (tanks.value->>'Product_No')::numeric AS Product_No,
            //             SUM((tanks.value->>'Ini_Volume')::numeric) AS Total_Ini_Volume,
            //             SUM((tanks.value->>'Ini_Final_Volume')::numeric) AS Total_Ini_Final_Volume,
            //             (SUM((tanks.value->>'Ini_Volume')::numeric) - SUM((tanks.value->>'Ini_Final_Volume')::numeric)) AS Total_Difference
            //         ")
            //     ->from(DB::raw("(
            //             SELECT \"Tank_Json\", json_array_elements(\"Tank_Json\"::json) AS value
            //             FROM \"ShiftEnd_Manual\"
            //             WHERE \"Site_Id\" = ? AND \"Shift_Id\" = ?
            //         ) AS tanks"))
            //     ->setBindings([$siteId, $shiftId])
            //     ->groupByRaw("(tanks.value->>'Product_No')::numeric")
            //     ->orderByRaw("(tanks.value->>'Product_No')::numeric")
            //     ->get();

            // First Subquery: expand Tank_Json
            $subQueryTanks = DB::table(DB::raw('(
                    SELECT 
                        json_array_elements("Tank_Json"::json) AS value
                    FROM "ShiftEnd_Manual"
                   WHERE "Site_Id" = \'' . $siteId . '\' 
                   AND "Shift_Id" = \'' . $shiftId . '\'
                ) as tanks'))
                ->select([
                    DB::raw('(tanks.value->>\'Product_No\')::numeric AS Product_No'),
                    DB::raw('(tanks.value->>\'Product_Name\') AS Product_Name'),
                    DB::raw('SUM((tanks.value->>\'Ini_Volume\')::numeric) AS Total_Ini_Volume'),
                    DB::raw('SUM((tanks.value->>\'Ini_Final_Volume\')::numeric) AS Total_Ini_Final_Volume'),
                    DB::raw('(SUM((tanks.value->>\'Ini_Volume\')::numeric) - SUM((tanks.value->>\'Ini_Final_Volume\')::numeric)) AS Total_Difference')
                ])
                ->groupBy([
                    DB::raw('(tanks.value->>\'Product_No\')::numeric'),
                    DB::raw('(tanks.value->>\'Product_Name\')')
                ]);

            // Second Subquery: Transactions sum
            $subQueryTransactions = DB::table('Transactions')
                ->select([
                    'Product_Name',
                    DB::raw('SUM("Volume") AS Total_Volume')
                ])
                ->where('Site_Id', $siteId)
                ->where('Shift_Id', $shiftId)
                ->groupBy('Product_Name');

            // Final Query: Join both
            $results = DB::table(DB::raw("({$subQueryTanks->toSql()}) as sm"))
                ->mergeBindings($subQueryTanks)
                ->leftJoinSub($subQueryTransactions, 'tr', function ($join) {
                    $join->on('sm.product_name', '=', 'tr.Product_Name'); // <-- notice lowercase `product_name`
                })
                ->select([
                    'sm.product_no',             // <-- lowercase
                    'sm.product_name',           // <-- lowercase
                    'sm.total_ini_volume',       // <-- lowercase
                    'sm.total_ini_final_volume', // <-- lowercase
                    'sm.total_difference',       // <-- lowercase
                    DB::raw('COALESCE(tr.Total_Volume, 0) AS trx_tot_vol')
                ])
                ->orderBy('sm.product_no')
                ->get();

            if ($results == null) {
                return [];
            } else {
                return $results->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    // Report - Attendant Wise Report
    public function GetAttendantwisereport($params, bool &$isfound = true): array
    {
        try {
            $siteId = $params['Site_Id'];
            $fromDate = $params['Start_Date'];
            $toDate = $params['End_Date'];
            $attendant = $params['Atten_Name'];

            if ($attendant != null) {
                $bindings = [
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $siteId,
                    $attendant,
                    $fromDate,
                    $toDate
                ];
            } else {
                $bindings = [
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $fromDate,
                    $toDate,
                    $siteId,
                    $fromDate,
                    $toDate
                ];
            }

            $results = DB::table('ShiftEnd_Manual as sem')
                ->selectRaw('
                    DATE(sem."Open_Time") AS "Date",
                    sl."Site_Name",
                    json_elements->>\'User_Name\' AS "Attendant_Name",
                    (json_elements->>\'Cash_Amount\')::numeric AS "Cash_Collected",
                    sem."Shift_Id",
                    CASE sem."Shift_No"
                        WHEN 1 THEN \'Shift A\'
                        WHEN 2 THEN \'Shift B\'
                        WHEN 3 THEN \'Shift C\'
                        ELSE \'Unknown Shift\'
                    END AS "Shift_Name",
                    COALESCE(attendant_data.total_volume, 0) AS "Attendant_Volume",
                    COALESCE(attendant_data.total_amount, 0) AS "Attendant_Amount",
                    COALESCE(cash_data.cash_sale, 0) AS "cash_sale",
                    COALESCE(cash_amount_data.cash_amount, 0) AS "cash_amount",
                    COALESCE(credit_data.credit_sale, 0) AS "credit_sale"
                ')
                ->join('Site_List as sl', 'sem.Sid', '=', 'sl.id')
                ->crossJoin(DB::raw('LATERAL jsonb_array_elements(
                        CASE 
                            WHEN sem."DSM_Deposit_Json" IS NULL THEN \'[]\'::jsonb
                            ELSE sem."DSM_Deposit_Json"::jsonb->\'Card\'->\'shiftdata_dsm\'
                        END
                    ) AS json_elements'))
                // Attendant Data (Total Volume & Amount)
                ->leftJoin(DB::raw('(
                        SELECT 
                            t."Shift_Id",
                            t."Route_Id2",
                            SUM(t."Volume") AS total_volume,
                            SUM(t."Amount") AS total_amount
                        FROM "Transactions" AS t
                        WHERE DATE(t."Transaction_Date") BETWEEN ? AND ?
                        GROUP BY t."Shift_Id", t."Route_Id2"
                    ) AS attendant_data'), function ($join) {
                    $join->on(DB::raw('(json_elements->>\'Shift_Id\')::integer'), '=', 'attendant_data.Shift_Id')
                        ->on(DB::raw('json_elements->>\'User_Name\''), '=', 'attendant_data.Route_Id2');
                })
                // Cash Sale
                ->leftJoin(DB::raw('(
                        SELECT 
                            t."Shift_Id",
                            t."Route_Id2",
                            SUM(t."Volume") AS cash_sale
                        FROM "Transactions" AS t
                        WHERE t."MOP" = \'CASH\'
                            AND DATE(t."Transaction_Date") BETWEEN ? AND ?
                        GROUP BY t."Shift_Id", t."Route_Id2"
                    ) AS cash_data'), function ($join) {
                    $join->on(DB::raw('(json_elements->>\'Shift_Id\')::integer'), '=', 'cash_data.Shift_Id')
                        ->on(DB::raw('json_elements->>\'User_Name\''), '=', 'cash_data.Route_Id2');
                })
                //cash amount
                ->leftJoin(DB::raw('(
                    SELECT 
                        t."Shift_Id",
                        t."Route_Id2",
                        SUM(t."Amount") AS cash_amount
                    FROM "Transactions" AS t
                    WHERE t."MOP" = \'CASH\'
                        AND DATE(t."Transaction_Date") BETWEEN ? AND ?
                    GROUP BY t."Shift_Id", t."Route_Id2"
                ) AS cash_amount_data'), function ($join) {
                    $join->on(DB::raw('(json_elements->>\'Shift_Id\')::integer'), '=', 'cash_amount_data.Shift_Id')
                        ->on(DB::raw('json_elements->>\'User_Name\''), '=', 'cash_amount_data.Route_Id2');
                })
                // Credit Sale
                ->leftJoin(DB::raw('(
                        SELECT 
                            t."Shift_Id",
                            t."Route_Id2",
                            SUM(t."Volume") AS credit_sale
                        FROM "Transactions" AS t
                        WHERE t."MOP" = \'CREDIT\'
                            AND DATE(t."Transaction_Date") BETWEEN ? AND ?
                        GROUP BY t."Shift_Id", t."Route_Id2"
                    ) AS credit_data'), function ($join) {
                    $join->on(DB::raw('(json_elements->>\'Shift_Id\')::integer'), '=', 'credit_data.Shift_Id')
                        ->on(DB::raw('json_elements->>\'User_Name\''), '=', 'credit_data.Route_Id2');
                })
                ->where('sem.Site_Id', '=', DB::raw('?'));

            if ($attendant != null) {
                $results = $results->where(DB::raw('json_elements->>\'User_Name\''), '=', DB::raw('?'));
            }

            $results = $results
                ->whereBetween(DB::raw('DATE(sem."Open_Time")'), [DB::raw('?'), DB::raw('?')])
                ->orderBy('Date')
                ->orderBy('Attendant_Name')
                ->setBindings($bindings)
                ->get();

            if ($results == null) {
                return [];
            } else {
                return $results->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    // get All Shifts list for shiftdata verify
    public function GetShiftsForApprove($params, bool &$isfound = true): array
    {
        try {
            //This function is for only use in ShiftEnd Final CheckPoint
            $user = Auth::guard('admin')->user();
            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $end_date = date('Y-m-d', strtotime($params['End_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    DB::raw('CHR(64 + "Shift_No"::int) AS "Shift_No_Letter"'),
                    'Status',
                    'ShiftStatus',
                    'isShiftVerified',
                    "DSM_Deposit_Json",
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_No", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->where('Status', 1)
                // ->where('ShiftStatus', 1)
                ->whereDate('Open_Time', '>=', $start_date)
                ->whereDate('Open_Time', '<=', $end_date)
                ->orderBy('Shift_Id', 'DESC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Get Shfit Closed List For Report Like(DSR(Daily sales),shift data report)
    public function GetClosedShiftBySiteForReport($params, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            if ($user->Role_Id == 1) {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', "Shift_Id", \' - \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            } else {
                $modShiftId = DB::raw(
                    'CONCAT(\'Shift \', CHR(64 + "Shift_No"::int), \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id'
                );
            }
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    'Shift_No',
                    $modShiftId
                    // DB::raw('CONCAT(\'Shift \',"Shift_Id", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->whereDate('Open_Time', $start_date)
                ->where('Status', 1)
                ->orderBy('Shift_Id', 'ASC')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndManualExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //modification - automation  - tank modification
    //modification- automation - tank modification
    public function UpdateEndVolInTankJsonAutoSite($data, bool &$isfound = true)
    {
        try {


            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            $tank_no = $data['Tank_No'];
            $IsEndUpdate = $data['IsEndUpdate'];
            if ($IsEndUpdate == true) {     //Update currrent shift's end tot and difference_tot
                $endvol = $data['End_Vol'];
                // $closedip = $data['Close_Dip'];
                $update = DB::statement("
                    WITH subquery AS (
                        SELECT 
                            \"Site_Id\", 
                            \"Shift_Id\", 
                            indx
                        FROM \"ShiftEnd_Manual\",
                        LATERAL jsonb_array_elements(\"Tank_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                        WHERE \"Site_Id\" = ? 
                        AND \"Shift_Id\" = ? 
                        AND indx_json->>'Tank_No' = ? 
                    )
                    UPDATE \"ShiftEnd_Manual\"
                    SET \"Tank_Json\" = jsonb_set(
                                \"Tank_Json\",
                                ARRAY[(subquery.indx - 1)::text, 'Ini_Final_Volume'],
                                ?::jsonb
                    )
                    FROM subquery
                    WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                    AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
                ", [
                    $siteId,
                    $shiftId,
                    $tank_no,
                    json_encode($endvol),
                    // json_encode($endvol),
                    // json_encode($closedip)
                ]);
            } else {   //Update next shift's start tot 

                $startvol =  $data['Start_Vol'];
                // $opendip = $data['Open_Dip'];

                $update = DB::statement("
                    WITH subquery AS (
                        SELECT 
                            \"Site_Id\", 
                            \"Shift_Id\", 
                            indx
                        FROM \"ShiftEnd_Manual\",
                        LATERAL jsonb_array_elements(\"Tank_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                        WHERE \"Site_Id\" = ? 
                        AND \"Shift_Id\" = ? 
                        AND indx_json->>'Tank_No' = ? 
                    )
                    UPDATE \"ShiftEnd_Manual\"
                    SET \"Tank_Json\" =
                            jsonb_set(
                                \"Tank_Json\",
                                ARRAY[(subquery.indx - 1)::text, 'Ini_Volume'],
                                ?::jsonb
                            )
                    FROM subquery
                    WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                    AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
                ", [
                    $siteId,
                    $shiftId,
                    $tank_no,
                    json_encode($startvol),
                    // json_encode($startvol),
                    // json_encode($opendip)
                ]);
            }

            if ($update == true) {
                return true;
            } else {
                return false;
            }
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }

    //modification - automation - pump modification
    public function UpdateAutoPumpJsonForModifyEndTot($data, bool &$issaved = true)
    {
        try {

            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            $duno = $data['DU_No'];
            $pumpNo = $data['Pump_No'];
            $nozzleNo = $data['Nozzle_No'];

            $IsEndUpdate = $data['IsEndUpdate'];
            if ($IsEndUpdate == true) {     //Update currrent shift's end tot and difference_tot
                $endTotalizer = $data['End_Tot'];
                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Pump_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'DU_No' = ?
                    AND indx_json->>'Pump_No' = ? 
                    AND indx_json->>'Nozzle_No' = ?
                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Pump_Json\" = 
                    jsonb_set(
                        \"Pump_Json\",
                        ARRAY[(subquery.indx - 1)::text, 'End_Totalizer'],
                        ?::jsonb
                    )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $duno,
                    $pumpNo,
                    $nozzleNo,
                    json_encode($endTotalizer)
                ]);
            } else {   //Update next shift's start tot and difference_tot

                $starttot =  $data['Start_Tot'];

                $update = DB::statement("
                WITH subquery AS (
                    SELECT 
                        \"Site_Id\", 
                        \"Shift_Id\", 
                        indx
                    FROM \"ShiftEnd_Manual\",
                    LATERAL jsonb_array_elements(\"Pump_Json\") WITH ORDINALITY AS elem(indx_json, indx)
                    WHERE \"Site_Id\" = ? 
                    AND \"Shift_Id\" = ? 
                    AND indx_json->>'Pump_No' = ? 
                    AND indx_json->>'Nozzle_No' = ?
                    AND indx_json->>'DU_No' = ?

                )
                UPDATE \"ShiftEnd_Manual\"
                SET \"Pump_Json\" = 
                    jsonb_set(
                        \"Pump_Json\",
                        ARRAY[(subquery.indx - 1)::text, 'Start_Totalizer'],
                        ?::jsonb
                    )
                FROM subquery
                WHERE \"ShiftEnd_Manual\".\"Site_Id\" = subquery.\"Site_Id\"
                AND \"ShiftEnd_Manual\".\"Shift_Id\" = subquery.\"Shift_Id\"
            ", [
                    $siteId,
                    $shiftId,
                    $pumpNo,
                    $nozzleNo,
                    $duno,
                    json_encode($starttot),
                ]);
            }
            if ($update == true) {
                return true;
            } else {
                return false;
            }
        } catch (ShiftEndManualExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }


    //fetch next shift's end tot (pump)
    public function FetchNextShiftEndTotAutoSite($data, bool &$isfound = true): array
    {
        try {
            $siteId = $data['Site_Id'];
            $shiftId = $data['Shift_Id'];
            // $productName = $data['Product_Name'];
            // $isELCSelected = $data['isELCSelected'];
            // $mode = $data['Mode'];
            $pumpNo = $data['Pump_No'];
            $nozzleNo = $data['Nozzle_No'];
            $du_no =  $data['DU_No'];

            $record = DB::select("
            SELECT indx_json->>'End_Totalizer' AS End_Totalizer
            FROM (
                SELECT jsonb_array_elements(\"ShiftEnd_Manual\".\"Pump_Json\") AS indx_json
                FROM \"ShiftEnd_Manual\"
                WHERE \"Site_Id\" = ? AND \"Shift_Id\" = ?
            ) subquery
            WHERE indx_json->>'Pump_No' = ?
            AND indx_json->>'Nozzle_No' = ?
            AND indx_json->>'DU_No' = ?
            
        ", [$siteId, $shiftId, $pumpNo, $nozzleNo, $du_no]);

            if (count($record) > 0) {
                $array_record = json_decode(json_encode($record[0]), true);
                return $array_record;
            } else {
                return [];
            }
            return $record;
        } catch (ShiftEndManualExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
