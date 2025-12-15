<?php

namespace App\ORM_Model\PumpList\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\PumpList\Pump_List;
use Exception;

class PumpListRepo extends BaseRepository implements PumpListInterface
{
    public function __construct(Pump_List $pump_List)
    {
        parent::__construct($pump_List);
        $this->table = $pump_List;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            // Pump Config Data -
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('DU_Id', $params)) {
                $data['DU_Id'] = $params['DU_Id'];
            }
            if (array_key_exists('Pump_Type', $params)) {
                $data['Pump_Type'] = $params['Pump_Type'];
            }
            if (array_key_exists('Type', $params)) {
                $data['Type'] = $params['Type'];
            }
            if (array_key_exists('DU_Make', $params)) {
                $data['DU_Make'] = $params['DU_Make'];
            }
            if (array_key_exists('Phy_Add', $params)) {
                $data['Phy_Add'] = $params['Phy_Add'];
            }
            if (array_key_exists('Loop_Id', $params)) {
                $data['Loop_Id'] = $params['Loop_Id'];
            }
            if (array_key_exists('Phy_Opt_Add', $params)) {
                $data['Phy_Opt_Add'] = $params['Phy_Opt_Add'];
            }
            if (array_key_exists('Price_Devider', $params)) {
                $data['Price_Devider'] = $params['Price_Devider'];
            }
            if (array_key_exists('Amount_Devider', $params)) {
                $data['Amount_Devider'] = $params['Amount_Devider'];
            }
            if (array_key_exists('Volume_Devider', $params)) {
                $data['Volume_Devider'] = $params['Volume_Devider'];
            }
            if (array_key_exists('Meter_Devider', $params)) {
                $data['Meter_Devider'] = $params['Meter_Devider'];
            }
            if (array_key_exists('Enable', $params)) {
                $data['Enable'] = $params['Enable'];
            }
            if (array_key_exists('Max_TrxVolume', $params)) {
                $data['Max_TrxVolume'] = $params['Max_TrxVolume'];
            }
            if (array_key_exists('Min_TrxVolume', $params)) {
                $data['Min_TrxVolume'] = $params['Min_TrxVolume'];
            }
            if (array_key_exists('Max_TrxAmount', $params)) {
                $data['Max_TrxAmount'] = $params['Max_TrxAmount'];
            }

            // Interlock Config Data -
            if (array_key_exists('PumpTestLock', $params)) {
                $data['Pump_Test_Flag'] = $params['PumpTestLock'];
            }
            if (array_key_exists('PumpTestValue', $params)) {
                $data['Pump_Test_Value	'] = $params['PumpTestValue'];
            }
            if (array_key_exists('PumpTestTimeLock', $params)) {
                $data['Pump_Test_Time_Flag'] = $params['PumpTestTimeLock'];
            }
            if (array_key_exists('PumpTestTime', $params)) {
                $data['Pump_Test_Time'] = $params['PumpTestTime'];
            }
            if (array_key_exists('TTReceiptLock', $params)) {
                $data['TT_Receipt_Lock_Flag'] = $params['TTReceiptLock'];
            }
            if (array_key_exists('TTReceiptTime', $params)) {
                $data['TT_Receipt_Lock_Tm'] = $params['TTReceiptTime'];
            }
            if (array_key_exists('NPNDLock', $params)) {
                $data['NPND_Flag'] = $params['NPNDLock'];
            }
            if (array_key_exists('NPNDType', $params)) {
                $data['NPND_Type'] = $params['NPNDType'];
            }
            if (array_key_exists('NPNDValue', $params)) {
                $data['NPND_Value'] = $params['NPNDValue'];
            }
            if (array_key_exists('NANFLock', $params)) {
                $data['NANF_Flag'] = $params['NANFLock'];
            }
            if (array_key_exists('LowProduct', $params)) {
                $data['Product_Low_Flag'] = $params['LowProduct'];
            }
            if (array_key_exists('HighWater', $params)) {
                $data['Water_High_Flag'] = $params['HighWater'];
            }
            if (array_key_exists('DeliveryLock', $params)) {
                $data['In_Delivery_Flag'] = $params['DeliveryLock'];
            }
            if (array_key_exists('ITPSLock', $params)) {
                $data['ITPS_Lock'] = $params['ITPSLock'];
            }
            if (array_key_exists('PresetLock', $params)) {
                $data['Preset_Lock_Flag'] = $params['PresetLock'];
            }
            if (array_key_exists('PresetValue', $params)) {
                $data['Preset_Value'] = $params['PresetValue'];
            }
            if (array_key_exists('PriceLock', $params)) {
                $data['Price_Lock_Flag'] = $params['PriceLock'];
            }
            //////////////////////////////////////////////////////////
            if (array_key_exists('DensityLock', $params)) {
                $data['Density_Lock_Flag'] = $params['DensityLock'];
            }
            if (array_key_exists('DensityValue', $params)) {
                $data['Density_Value'] = $params['DensityValue'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['UID'] = $params['User_Id'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Status_Time', $params)) {
                $data['Status_Time'] = $params['Status_Time'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('Update_Time', $params)) {
                $data['Update_Time'] = $params['Update_Time'];
            }
            if (array_key_exists('Pump_Status', $params)) {
                $data['Pump_Status'] = $params['Pump_Status'];
            }
            if (array_key_exists('Current_Amount', $params)) {
                $data['Current_Amount'] = $params['Current_Amount'];
            }
            if (array_key_exists('Unit_Price', $params)) {
                $data['Unit_Price'] = $params['Unit_Price'];
            }
            if (array_key_exists('Current_Volume', $params)) {
                $data['Current_Volume'] = $params['Current_Volume'];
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

    /**
     * Update and return if isreturn=true else only save
     * @return null|array
     */
    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];

            // Pump Config Data -
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('DU_Id', $params)) {
                $data['DU_Id'] = $params['DU_Id'];
            }
            if (array_key_exists('Pump_Type', $params)) {
                $data['Pump_Type'] = $params['Pump_Type'];
            }
            if (array_key_exists('Type', $params)) {
                $data['Type'] = $params['Type'];
            }
            if (array_key_exists('DU_Make', $params)) {
                $data['DU_Make'] = $params['DU_Make'];
            }
            if (array_key_exists('Phy_Add', $params)) {
                $data['Phy_Add'] = $params['Phy_Add'];
            }
            if (array_key_exists('Loop_Id', $params)) {
                $data['Loop_Id'] = $params['Loop_Id'];
            }
            if (array_key_exists('Phy_Opt_Add', $params)) {
                $data['Phy_Opt_Add'] = $params['Phy_Opt_Add'];
            }
            if (array_key_exists('Price_Devider', $params)) {
                $data['Price_Devider'] = $params['Price_Devider'];
            }
            if (array_key_exists('Amount_Devider', $params)) {
                $data['Amount_Devider'] = $params['Amount_Devider'];
            }
            if (array_key_exists('Volume_Devider', $params)) {
                $data['Volume_Devider'] = $params['Volume_Devider'];
            }
            if (array_key_exists('Meter_Devider', $params)) {
                $data['Meter_Devider'] = $params['Meter_Devider'];
            }
            if (array_key_exists('Enable', $params)) {
                $data['Enable'] = $params['Enable'];
            }
            if (array_key_exists('Max_TrxVolume', $params)) {
                $data['Max_TrxVolume'] = $params['Max_TrxVolume'];
            }
            if (array_key_exists('Min_TrxVolume', $params)) {
                $data['Min_TrxVolume'] = $params['Min_TrxVolume'];
            }
            if (array_key_exists('Max_TrxAmount', $params)) {
                $data['Max_TrxAmount'] = $params['Max_TrxAmount'];
            }

            // Interlock Config Data -
            if (array_key_exists('PumpTestLock', $params)) {
                $data['Pump_Test_Flag'] = $params['PumpTestLock'];
            }
            if (array_key_exists('PumpTestValue', $params)) {
                $data['Pump_Test_Value	'] = $params['PumpTestValue'];
            }
            if (array_key_exists('PumpTestTimeLock', $params)) {
                $data['Pump_Test_Time_Flag'] = $params['PumpTestTimeLock'];
            }
            if (array_key_exists('PumpTestTime', $params)) {
                $data['Pump_Test_Time'] = $params['PumpTestTime'];
            }
            if (array_key_exists('TTReceiptLock', $params)) {
                $data['TT_Receipt_Lock_Flag'] = $params['TTReceiptLock'];
            }
            if (array_key_exists('TTReceiptTime', $params)) {
                $data['TT_Receipt_Lock_Tm'] = $params['TTReceiptTime'];
            }
            if (array_key_exists('NPNDLock', $params)) {
                $data['NPND_Flag'] = $params['NPNDLock'];
            }
            if (array_key_exists('NPNDType', $params)) {
                $data['NPND_Type'] = $params['NPNDType'];
            }
            if (array_key_exists('NPNDValue', $params)) {
                $data['NPND_Value'] = $params['NPNDValue'];
            }
            if (array_key_exists('NANFLock', $params)) {
                $data['NANF_Flag'] = $params['NANFLock'];
            }
            if (array_key_exists('LowProduct', $params)) {
                $data['Product_Low_Flag'] = $params['LowProduct'];
            }
            if (array_key_exists('HighWater', $params)) {
                $data['Water_High_Flag'] = $params['HighWater'];
            }
            if (array_key_exists('DeliveryLock', $params)) {
                $data['In_Delivery_Flag'] = $params['DeliveryLock'];
            }
            if (array_key_exists('ITPSLock', $params)) {
                $data['ITPS_Lock'] = $params['ITPSLock'];
            }
            if (array_key_exists('PresetLock', $params)) {
                $data['Preset_Lock_Flag'] = $params['PresetLock'];
            }
            if (array_key_exists('PresetValue', $params)) {
                $data['Preset_Value'] = $params['PresetValue'];
            }
            if (array_key_exists('PriceLock', $params)) {
                $data['Price_Lock_Flag'] = $params['PriceLock'];
            }

            if (array_key_exists('DensityLock', $params)) {
                $data['Density_Lock_Flag'] = $params['DensityLock'];
            }
            if (array_key_exists('DensityValue', $params)) {
                $data['Density_Value'] = $params['DensityValue'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['UID'] = $params['User_Id'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Status_Time', $params)) {
                $data['Status_Time'] = $params['Status_Time'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('Update_Time', $params)) {
                $data['Update_Time'] = $params['Update_Time'];
            }
            if (array_key_exists('Pump_Status', $params)) {
                $data['Pump_Status'] = $params['Pump_Status'];
            }
            if (array_key_exists('Current_Amount', $params)) {
                $data['Current_Amount'] = $params['Current_Amount'];
            }
            if (array_key_exists('Unit_Price', $params)) {
                $data['Unit_Price'] = $params['Unit_Price'];
            }
            if (array_key_exists('Current_Volume', $params)) {
                $data['Current_Volume'] = $params['Current_Volume'];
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

    /**          
     * Soft deleting records using Soft Delete functionality
     * @return bool
     */
    public function DeletePumpByPumpNo($params,  int &$removecount = 0): bool
    {
        try {
            // $isdelete = $this->Delete($params, $isfound, $removecount);
            $delete = $this->table::where($params)->delete();

            if ($delete === 0) {
                return false;
            } else {
                $removecount = $delete;
                return true;
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false;
        }
    }

    // update interlock details -

    public function UpdateInterlock($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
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

    //Find Require Product For Order Create Site Wise
    public function FetchDUNoBySiteId($siteid, bool &$isfound = true): array
    {
        try {
            $records = $this->table->where('Site_Id', $siteid)->orderby('Pump_No')
                ->get([
                    'Pump_No',
                ]);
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
