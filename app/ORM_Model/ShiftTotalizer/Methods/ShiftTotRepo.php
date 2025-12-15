<?php

namespace App\ORM_Model\ShiftTotalizer\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ShiftTotalizer\Shift_Totalizer;
use Exception;

class ShiftTotRepo extends BaseRepository implements ShiftTotInterface
{
    public function __construct(Shift_Totalizer $shifttot)
    {
        parent::__construct($shifttot);
        $this->table = $shifttot;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Record_Id'] = $params['Shift_Id'];
            }
            // if (array_key_exists('Record_Type', $params)) {
            //     $data['Record_Type'] = $params['Record_Type'];
            // }
            // if (array_key_exists('Record_Time', $params)) {
            //     $data['Record_Time'] = $params['Record_Time'];
            // }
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
            // if (array_key_exists('Is_StartTOT_Valid', $params)) {
            //     $data['Start_Valid'] = $params['Is_StartTOT_Valid'];
            // }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Meter'] = $params['End_Totalizer'];
            }
            // if (array_key_exists('Is_EndTOT_Valid', $params)) {
            //     $data['End_Valid'] = $params['Is_EndTOT_Valid'];
            // }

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
        } catch (ShiftTotExceptions $ex) {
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
                $data['Record_Id'] = $params['Shift_Id'];
            }
            // if (array_key_exists('Record_Type', $params)) {
            //     $data['Record_Type'] = $params['Record_Type'];
            // }
            // if (array_key_exists('Record_Time', $params)) {
            //     $data['Record_Time'] = $params['Record_Time'];
            // }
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
            // if (array_key_exists('Is_StartTOT_Valid', $params)) {
            //     $data['Start_Valid'] = $params['Is_StartTOT_Valid'];
            // }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Meter'] = $params['End_Totalizer'];
            }
            // if (array_key_exists('Is_EndTOT_Valid', $params)) {
            //     $data['End_Valid'] = $params['Is_EndTOT_Valid'];
            // }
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
        } catch (ShiftTotExceptions $ex) {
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
}
