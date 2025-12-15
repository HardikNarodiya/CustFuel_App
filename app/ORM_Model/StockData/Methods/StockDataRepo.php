<?php

namespace App\ORM_Model\StockData\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\StockData\Stock_Data;
use Exception;

class StockDataRepo extends BaseRepository implements StockDataInterface
{
    public function __construct(Stock_data $stockdata)
    {
        parent::__construct($stockdata);
        $this->table = $stockdata;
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
            if (array_key_exists('Day_Id', $params)) {
                $data['Record_Id'] = $params['Day_Id'];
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
            if (array_key_exists('Record_Type', $params)) {
                $data['Record_Type'] = $params['Record_Type'];
            }
            if (array_key_exists('Day_Id', $params)) {
                $data['Record_Id'] = $params['Day_Id'];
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
        } catch (StockDataExceptions $ex) {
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
    
    public function GetStockData(array $id = [], $sid): array
    {
        try {
            $list = $this->table->join('Tank_List', 'Tank_List.Sid', '=', 'Stock_Data.Sid')
                ->join('Product_List', 'Product_List.Sid', '=', 'Tank_List.Sid')
                ->where('Stock_Data.Sid', $sid)
                ->whereIn('Record_Id', $id)
                ->select([
                    'Record_Id',                    
                    'Start_Volume',
                    'End_Volume',
                    'Product_Name',
                    'Stock_Data.Tank_No'
                ])
                ->orderBy('Record_Id', 'Desc')
                ->orderBy('Stock_Data.Tank_No')
                ->get();
            if (count($list) == 0) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (StockDataExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
