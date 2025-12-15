<?php

namespace App\ORM_Model\MeterData\Methods;

use App\ORM_Model\MeterData\Meter_Data;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class MeterDataRepo extends BaseRepository implements MeterDataInterface
{
    public function __construct(Meter_Data $meterdata)
    {
        parent::__construct($meterdata);
        $this->table = $meterdata;
    }
    public function FindTotByDayId($sid, $dayid, $duno, $pumpno, $nozzleno, &$issuccess): array
    {
        try {
            $where = [
                'Sid' => $sid,
                'Record_Id' => $dayid,
                'DU_No' => $duno,
                'Pump_No' => $pumpno,
                'Nozzle_No' => $nozzleno
            ];
            $invntry = $this->Find($where);
            if ($invntry == null) {
                return [];
            } else {
                return $invntry;
            }
        } catch (MeterDataExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Day_Id', $params)) {
                $data['Record_Id'] = $params['Day_Id'];
            }
            // if (array_key_exists('Record_Type', $params)) {
            //     $data['Record_Type'] = $params['Record_Type'];
            // }
            if (array_key_exists('Record_Time', $params)) {
                $data['Record_Time'] = $params['Record_Time'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('Start_Totalizer', $params)) {
                $data['Start_Meter'] = $params['Start_Totalizer'];
            }
            if (array_key_exists('Is_StartTOT_Valid', $params)) {
                $data['Start_Valid'] = $params['Is_StartTOT_Valid'];
            }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Meter'] = $params['End_Totalizer'];
            }
            if (array_key_exists('Is_EndTOT_Valid', $params)) {
                $data['End_Valid'] = $params['Is_EndTOT_Valid'];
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
                $data['Record_Id'] = $params['Day_Id'];
            }
            // if (array_key_exists('Record_Type', $params)) {
            //     $data['Record_Type'] = $params['Record_Type'];
            // }
            if (array_key_exists('Record_Time', $params)) {
                $data['Record_Time'] = $params['Record_Time'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('Start_Totalizer', $params)) {
                $data['Start_Meter'] = $params['Start_Totalizer'];
            }
            if (array_key_exists('Is_StartTOT_Valid', $params)) {
                $data['Start_Valid'] = $params['Is_StartTOT_Valid'];
            }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Meter'] = $params['End_Totalizer'];
            }
            if (array_key_exists('Is_EndTOT_Valid', $params)) {
                $data['End_Valid'] = $params['Is_EndTOT_Valid'];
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
        } catch (MeterDataExceptions $ex) {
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

    public function GetMeterDataById(array $id = [], array $sid = []): array
    {
        try {
            $list = $this->table->whereIn('Sid', $sid)
                ->whereIn('Record_Id', $id)
                ->orderBy('Record_Id')
                ->distinct()
                ->get([
                    'Start_Meter',
                    'End_Meter',
                    'Pump_No',
                    'Nozzle_No',
                    'Record_Id'
                ]);
            if (count($list) == 0) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (MeterDataExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
