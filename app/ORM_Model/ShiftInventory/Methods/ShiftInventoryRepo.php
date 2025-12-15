<?php

namespace App\ORM_Model\ShiftInventory\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ShiftInventory\Shift_Inventory;
use Exception;
use Illuminate\Support\Facades\DB;

class ShiftInventoryRepo extends BaseRepository implements ShiftInventoryInterface
{
    public function __construct(Shift_Inventory $shiftinvtry)
    {
        parent::__construct($shiftinvtry);
        $this->table = $shiftinvtry;
    }

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Record_Type', $params)) {
                $data['Record_Type'] = $params['Record_Type'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Record_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('Record_Time', $params)) {
                $data['Record_Time'] = $params['Record_Time'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Ini_Volume', $params)) {
                $data['Start_Volume'] = $params['Ini_Volume'];
            }
            if (array_key_exists('Ini_TCVolume', $params)) {
                $data['Start_TcVolume'] = $params['Ini_TCVolume'];
            }
            if (array_key_exists('Ini_Ullage', $params)) {
                $data['Start_Ullage'] = $params['Ini_Ullage'];
            }
            if (array_key_exists('Ini_Height', $params)) {
                $data['Start_Height'] = $params['Ini_Height'];
            }
            if (array_key_exists('Ini_WaterVolume', $params)) {
                $data['Start_Water_Vol'] = $params['Ini_WaterVolume'];
            }
            if (array_key_exists('Ini_WaterHeight', $params)) {
                $data['Start_Water_Height'] = $params['Ini_WaterHeight'];
            }
            if (array_key_exists('Ini_Temperature', $params)) {
                $data['Start_Temp'] = $params['Ini_Temperature'];
            }
            if (array_key_exists('Is_Ini_Density_Valid', $params)) {
                $data['Start_Density_Valid'] = $params['Is_Ini_Density_Valid'];
            }
            if (array_key_exists('Ini_Density', $params)) {
                $data['Start_Density_Actual'] = $params['Ini_Density'];
            }
            if (array_key_exists('Ini_DensityAT15', $params)) {
                $data['Start_Density_At15Deg'] = $params['Ini_DensityAT15'];
            }
            if (array_key_exists('Is_Ini_Data_Valid', $params)) {
                $data['Start_Data_Valid'] = $params['Is_Ini_Data_Valid'];
            }
            if (array_key_exists('Ini_Final_Volume', $params)) {
                $data['End_Volume'] = $params['Ini_Final_Volume'];
            }
            if (array_key_exists('Ini_Final_TCVolume', $params)) {
                $data['End_TcVolume'] = $params['Ini_Final_TCVolume'];
            }
            if (array_key_exists('Ini_Final_Ullage', $params)) {
                $data['End_Ullage'] = $params['Ini_Final_Ullage'];
            }
            if (array_key_exists('Ini_Final_Height', $params)) {
                $data['End_Height'] = $params['Ini_Final_Height'];
            }
            if (array_key_exists('Ini_Final_WaterVolume', $params)) {
                $data['End_Water_Vol'] = $params['Ini_Final_WaterVolume'];
            }
            if (array_key_exists('Ini_Final_WaterHeight', $params)) {
                $data['End_Water_Height'] = $params['Ini_Final_WaterHeight'];
            }
            if (array_key_exists('Ini_Final_Temperature', $params)) {
                $data['End_Temp'] = $params['Ini_Final_Temperature'];
            }
            if (array_key_exists('Is_Ini_Final_DensityValid', $params)) {
                $data['End_Density_Valid'] = $params['Is_Ini_Final_DensityValid'];
            }
            if (array_key_exists('Ini_Final_Density', $params)) {
                $data['End_Density_actual'] = $params['Ini_Final_Density'];
            }
            if (array_key_exists('Ini_Final_DensityAT15', $params)) {
                $data['End_Density_At15Deg'] = $params['Ini_Final_DensityAT15'];
            }
            if (array_key_exists('Ini_Is_Final_DataValid', $params)) {
                $data['End_Data_Valid'] = $params['Ini_Is_Final_DataValid'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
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
        } catch (ShiftInventoryExceptions $ex) {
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
            if (array_key_exists('Record_Type', $params)) {
                $data['Record_Type'] = $params['Record_Type'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Record_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('Record_Time', $params)) {
                $data['Record_Time'] = $params['Record_Time'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Ini_Volume', $params)) {
                $data['Start_Volume'] = $params['Ini_Volume'];
            }
            if (array_key_exists('Ini_TCVolume', $params)) {
                $data['Start_TcVolume'] = $params['Ini_TCVolume'];
            }
            if (array_key_exists('Ini_Ullage', $params)) {
                $data['Start_Ullage'] = $params['Ini_Ullage'];
            }
            if (array_key_exists('Ini_Height', $params)) {
                $data['Start_Height'] = $params['Ini_Height'];
            }
            if (array_key_exists('Ini_WaterVolume', $params)) {
                $data['Start_Water_Vol'] = $params['Ini_WaterVolume'];
            }
            if (array_key_exists('Ini_WaterHeight', $params)) {
                $data['Start_Water_Height'] = $params['Ini_WaterHeight'];
            }
            if (array_key_exists('Ini_Temperature', $params)) {
                $data['Start_Temp'] = $params['Ini_Temperature'];
            }
            if (array_key_exists('Is_Ini_Density_Valid', $params)) {
                $data['Start_Density_Valid'] = $params['Is_Ini_Density_Valid'];
            }
            if (array_key_exists('Ini_Density', $params)) {
                $data['Start_Density_Actual'] = $params['Ini_Density'];
            }
            if (array_key_exists('Ini_DensityAT15', $params)) {
                $data['Start_Density_At15Deg'] = $params['Ini_DensityAT15'];
            }
            if (array_key_exists('Is_Ini_Data_Valid', $params)) {
                $data['Start_Data_Valid'] = $params['Is_Ini_Data_Valid'];
            }
            if (array_key_exists('Ini_Final_Volume', $params)) {
                $data['End_Volume'] = $params['Ini_Final_Volume'];
            }
            if (array_key_exists('Ini_Final_TCVolume', $params)) {
                $data['End_TcVolume'] = $params['Ini_Final_TCVolume'];
            }
            if (array_key_exists('Ini_Final_Ullage', $params)) {
                $data['End_Ullage'] = $params['Ini_Final_Ullage'];
            }
            if (array_key_exists('Ini_Final_Height', $params)) {
                $data['End_Height'] = $params['Ini_Final_Height'];
            }
            if (array_key_exists('Ini_Final_WaterVolume', $params)) {
                $data['End_Water_Vol'] = $params['Ini_Final_WaterVolume'];
            }
            if (array_key_exists('Ini_Final_WaterHeight', $params)) {
                $data['End_Water_Height'] = $params['Ini_Final_WaterHeight'];
            }
            if (array_key_exists('Ini_Final_Temperature', $params)) {
                $data['End_Temp'] = $params['Ini_Final_Temperature'];
            }
            if (array_key_exists('Is_Ini_Final_DensityValid', $params)) {
                $data['End_Density_Valid'] = $params['Is_Ini_Final_DensityValid'];
            }
            if (array_key_exists('Ini_Final_Density', $params)) {
                $data['End_Density_actual'] = $params['Ini_Final_Density'];
            }
            if (array_key_exists('Ini_Final_DensityAT15', $params)) {
                $data['End_Density_At15Deg'] = $params['Ini_Final_DensityAT15'];
            }
            if (array_key_exists('Ini_Is_Final_DataValid', $params)) {
                $data['End_Data_Valid'] = $params['Ini_Is_Final_DataValid'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1'];
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2'];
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
        } catch (ShiftInventoryExceptions $ex) {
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

    public function GetShiftInventory(array $id = [], $sid): array
    {
        try {
            $list = $this->table
                ->join('Tank_List', function ($join) {
                    $join->on('Tank_List.Sid', '=', 'Shift_Inventory.Sid')
                        ->on('Tank_List.Tank_No', '=', 'Shift_Inventory.Tank_No'); // Join on Sid and Tank_No
                })
                ->leftJoin('Product_List', function ($join) {
                    $join->on('Product_List.Sid', '=', 'Tank_List.Sid')
                        ->on('Product_List.Product_No', '=', 'Tank_List.Product_No'); // Left join on Sid and Product_No
                })
                ->where('Shift_Inventory.Sid', $sid)
                ->whereIn('Shift_Inventory.Record_Id', $id)
                ->select([
                    'Shift_Inventory.Sid',
                    'Shift_Inventory.Start_Volume',
                    'Shift_Inventory.End_Volume',
                    'Product_List.Product_Name',
                    'Shift_Inventory.Tank_No',
                    'Shift_Inventory.Record_Id'
                ])
                ->orderBy('Shift_Inventory.Record_Id', 'ASC') // Order by Record_Id descending
                ->orderBy('Shift_Inventory.Tank_No', 'ASC') // Order by Tank_No descending
                ->distinct() // Ensure distinct results
                ->get();
            return $list->toArray();
        } catch (ShiftInventoryExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    //update data when modify in tank reading 
    public function UpdateShiftInvenForTankModify($data, bool &$issaved = true): bool
    {
        try {
            $IsEndUpdate = $data['IsEndUpdate'];
            if ($IsEndUpdate == true) {     //Update currrent shift's end vol
                $update = DB::table('Shift_Inventory')
                    ->where('Sid', $data['Sid'])
                    ->where('Record_Id', $data['Shift_Id'])
                    ->where('Tank_No', $data['Tank_No'])
                    ->update([
                        'End_Volume' => $data['End_Vol'],
                    ]);
            } else { //Update next shift's start vol
                $update = DB::table('Shift_Inventory')
                    ->where('Sid', $data['Sid'])
                    ->where('Record_Id', $data['Shift_Id'])
                    ->where('Tank_No', $data['Tank_No'])
                    ->update([
                        'Start_Volume' => $data['Start_Vol'],
                    ]);
            }
            if ($update == 1 || $update == true) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return false;
        }
    }
}
