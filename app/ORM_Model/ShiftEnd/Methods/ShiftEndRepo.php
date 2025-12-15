<?php

namespace App\ORM_Model\ShiftEnd\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ShiftEnd\ShiftEnd;
use Exception;
use Illuminate\Support\Facades\DB;

class ShiftEndRepo extends BaseRepository implements ShiftEndInterface
{
    public function __construct(ShiftEnd $shiftend)
    {
        parent::__construct($shiftend);
        $this->table = $shiftend;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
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
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
            }
            if (array_key_exists('ReceivedDate', $params)) {
                $data['ReceivedDate'] = $params['ReceivedDate'];
            }
            if (array_key_exists('SummaryDate', $params)) {
                $data['SummaryDate'] = $params['SummaryDate'];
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
        } catch (ShiftEndExceptions $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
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
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
            }
            if (array_key_exists('ReceivedDate', $params)) {
                $data['ReceivedDate'] = $params['ReceivedDate'];
            }
            if (array_key_exists('SummaryDate', $params)) {
                $data['SummaryDate'] = $params['SummaryDate'];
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
        } catch (ShiftEndExceptions $ex) {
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

    public function GetShiftList(array $params): array
    {
        try {
            $start_date = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $end_date = date('Y-m-d 23:59:59', strtotime($params['End_Date']));

            if (isset($params['ReportType']) && $params['ReportType'] != null) {
                $shift = $this->table
                    ->select(
                        'ShiftEnd.Sid',
                        'ShiftEnd.Site_Id',
                        'ShiftEnd.Shift_Id',
                        'ShiftEnd.Open_Time',
                        'ShiftEnd.Close_Time',
                        'ShiftEnd.Status',
                        'Product_List.Product_No',
                        'Product_List.Product_Name'
                    )
                    ->leftJoin('Tank_List', 'Tank_List.Sid', '=', 'ShiftEnd.Sid')
                    ->leftJoin('Product_List', function ($join) {
                        $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                            ->on('Product_List.Product_No', '=', 'Tank_List.Product_No');
                    })
                    ->where('ShiftEnd.Sid', '=', $params['Sid']) // Replace with dynamic Sid value if needed
                    ->where('ShiftEnd.Open_Time', '>=', $start_date)
                    ->where('ShiftEnd.Close_Time', '<=', $end_date)
                    ->where('ShiftEnd.Status', '=', 1)
                    ->groupby(
                        'Product_List.Product_No',
                        'Product_List.Product_Name',
                        'ShiftEnd.Sid',
                        'ShiftEnd.Site_Id',
                        'ShiftEnd.Shift_Id',
                        'ShiftEnd.Open_Time',
                        'ShiftEnd.Close_Time',
                        'ShiftEnd.Status',
                    )
                    ->orderBy('ShiftEnd.Shift_Id', 'ASC')
                    ->get();
            } else {
                $shift = $this->table->where('Sid', $params['Sid'])->where('Open_Time', '>=', $start_date)
                    ->where('Close_Time', '<=', $end_date)
                    ->where('Status', 1)
                    // ->orderBy('Shift_Id', 'Desc')
                    ->get(['*']);
            }
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
    //Get shift list for Report
    public function GetShiftBySite(array $params, bool &$isfound = true): array
    {
        try {
            $start_date = date('Y-m-d', strtotime($params['Start_Date']));
            $siteid = $params['Site_Id'];
            $shift = $this->table
                ->select([
                    'Sid',
                    'Site_Id',
                    'Open_Time',
                    'Close_Time',
                    'Shift_Id',
                    DB::raw('CONCAT(\'Shift \',"Shift_Id", \' - \', TO_CHAR("Open_Time", \'HH24:MI:SS\')) AS Mod_Shift_Id')
                ])
                ->where('Site_Id', $siteid)
                ->whereDate('Open_Time', $start_date)
                ->orderBy('Shift_Id', 'Desc')
                ->get();
            if (count($shift) == 0) {
                return [];
            } else {
                return $shift->toArray();
            }
        } catch (ShiftEndExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
