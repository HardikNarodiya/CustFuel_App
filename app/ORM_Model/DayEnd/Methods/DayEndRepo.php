<?php

namespace App\ORM_Model\DayEnd\Methods;

use App\ORM_Model\DayEnd\Dayend;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class DayEndRepo extends BaseRepository implements DayEndInterface
{
    public function __construct(Dayend $dayend)
    {
        parent::__construct($dayend);
        $this->table = $dayend;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Day_Id', $params)) {
                $data['Day_Id'] = $params['Day_Id'];
            }
            if (array_key_exists('Open_Time', $params)) {
                $data['Open_Time'] = date('Y-m-d H:i:s', strtotime($params['Open_Time']));
            }
            if (array_key_exists('Close_Time', $params)) {
                $data['Close_Time'] = date('Y-m-d H:i:s', strtotime($params['Close_Time']));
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
        } catch (Exception $ex) {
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
            if (array_key_exists('Day_Id', $params)) {
                $data['Day_Id'] = $params['Day_Id'];
            }
            if (array_key_exists('Open_Time', $params)) {
                $data['Open_Time'] = date('Y-m-d H:i:s', strtotime($params['Open_Time']));
            }
            if (array_key_exists('Close_Time', $params)) {
                $data['Close_Time'] = date('Y-m-d H:i:s', strtotime($params['Close_Time']));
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
        } catch (DayEndExceptions $ex) {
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

    public function GetDayEndDetails(array $params = []): array
    {
        try {
            $fromdate = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $todate = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $list = $this->table->where('Open_Time', '>=', $fromdate)->where('Close_Time', '<=', $todate);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->where('Status', 1)
                ->orderBy('Day_Id', 'Desc')
                ->get(['*']);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (DayEndExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetDayEndByCloseTime(array $params = []): array
    {
        try {
            $list = $this->table->whereBetween('DayEnd.Close_Time', [$params['Start_Date'], $params['End_Date']])
            ->join("Nozzle_List","DayEnd.Sid","=","Nozzle_List.Sid");
            if (array_key_exists('Site_Id', $params)) {
                $list = $list->where('DayEnd.Sid', $params['Sid']);
            }
            $list = $list
                // ->orderBy('Nozzle_List.Pump_No','ASC')
                ->orderBy('DayEnd.Close_Time')
                ->get(['DayEnd.*','Nozzle_List.Pump_No','Nozzle_List.Nozzle_No','Nozzle_List.Product_No']);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (DayEndExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
