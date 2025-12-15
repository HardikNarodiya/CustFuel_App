<?php

namespace App\ORM_Model\DispenserList\Methods;

use App\ORM_Model\DispenserList\Dispenser_List;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DispenserListRepo extends BaseRepository implements DispenserListInterface
{
    public function __construct(Dispenser_List $dispenser_List)
    {
        parent::__construct($dispenser_List);
        $this->table = $dispenser_List;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {

            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('DU_Make', $params)) {
                $data['DU_Make'] = $params['DU_Make'];
            }
            if (array_key_exists('DU_Serial_No', $params)) {
                $data['DU_Serial_No'] = $params['DU_Serial_No'];
            }
            if (array_key_exists('Model_No', $params)) {
                $data['Model_No'] = $params['Model_No'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Power_Id', $params)) {
                $data['Power_Id'] = $params['Power_Id'];
            }
            if (array_key_exists('OnWire', $params)) {
                $data['OnWire'] = $params['OnWire'];
            }
            if (array_key_exists('Power_Status', $params)) {
                $data['Power_Status'] = $params['Power_Status'];
            }
            if (array_key_exists('Power_Time', $params)) {
                $data['Power_Time'] = $params['Power_Time'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('Comm_Type', $params)) {
                $data['Comm_Type'] = $params['Comm_Type'];
            }
            if (array_key_exists('Gateway_Version', $params)) {
                $data['Gateway_Version'] = $params['Gateway_Version'];
            }
            if (array_key_exists('Module_Address', $params)) {
                $data['Module_Address'] = $params['Module_Address'];
            }
            if (array_key_exists('Module_Version', $params)) {
                $data['Module_Version'] = $params['Module_Version'];
            }
            if (array_key_exists('Module_Status', $params)) {
                $data['Module_Status'] = $params['Module_Status'];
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
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('DU_Make', $params)) {
                $data['DU_Make'] = $params['DU_Make'];
            }
            if (array_key_exists('DU_Serial_No', $params)) {
                $data['DU_Serial_No'] = $params['DU_Serial_No'];
            }
            if (array_key_exists('Model_No', $params)) {
                $data['Model_No'] = $params['Model_No'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Power_Id', $params)) {
                $data['Power_Id'] = $params['Power_Id'];
            }
            if (array_key_exists('OnWire', $params)) {
                $data['OnWire'] = $params['OnWire'];
            }
            if (array_key_exists('Power_Status', $params)) {
                $data['Power_Status'] = $params['Power_Status'];
            }
            if (array_key_exists('Power_Time', $params)) {
                $data['Power_Time'] = $params['Power_Time'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('Comm_Type', $params)) {
                $data['Comm_Type'] = $params['Comm_Type'];
            }
            if (array_key_exists('Gateway_Version', $params)) {
                $data['Gateway_Version'] = $params['Gateway_Version'];
            }
            if (array_key_exists('Module_Address', $params)) {
                $data['Module_Address'] = $params['Module_Address'];
            }
            if (array_key_exists('Module_Version', $params)) {
                $data['Module_Version'] = $params['Module_Version'];
            }
            if (array_key_exists('Module_Status', $params)) {
                $data['Module_Status'] = $params['Module_Status'];
            }

            // Stamping Data -
            if (array_key_exists('Last_Stamping_Date', $params)) {
                $data['Last_Stamping_Date'] = $params['Last_Stamping_Date'];
            }
            if (array_key_exists('Stamping_Due_Date', $params)) {
                $data['Stamping_Due_Date'] = $params['Stamping_Due_Date'];
            }
            if (array_key_exists('Stamping_Amount', $params)) {
                $data['Stamping_Amount'] = $params['Stamping_Amount'];
            }
            if (array_key_exists('IsAdvanceSent', $params)) {
                $data['IsAdvanceSent'] = $params['IsAdvanceSent'];
            }
            if (array_key_exists('IsROMMSRegistered', $params)) {
                $data['IsROMMSRegistered'] = $params['IsROMMSRegistered'];
            }
            if (array_key_exists('Comm_LetterNo_Metrolory', $params)) {
                $data['Comm_LetterNo_Metrolory'] = $params['Comm_LetterNo_Metrolory'];
            }
            if (array_key_exists('Comm_DateTo_Metrology', $params)) {
                $data['Comm_DateTo_Metrology'] = $params['Comm_DateTo_Metrology'];
            }
            if (array_key_exists('AnnualStampingOrRestamping', $params)) {
                $data['AnnualStampingOrRestamping'] = $params['AnnualStampingOrRestamping'];
            }
            if (array_key_exists('PESO_Expiry_Date', $params)) {
                $data['PESO_Expiry_Date'] = $params['PESO_Expiry_Date'];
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

    public function getdudetail($sid, bool &$isfound = true): array
    {
        try {
            $dudata = $this->table->join('Pump_List', 'Dispenser_List.DU_No', '=', 'Pump_List.DU_No')
                ->join('DU_Type', 'Dispenser_List.DU_Make', '=', 'DU_Type.Dispenser_Id')
                ->leftJoin('Nozzle_List', 'Pump_List.Pump_No', '=', 'Nozzle_List.Pump_No')
                ->where('Dispenser_List.Sid', $sid)
                ->where('Pump_List.Sid', $sid)
                ->where('Nozzle_List.Sid', $sid)
                ->groupBy([
                    'Dispenser_List.id',
                    'Dispenser_List.Sid',
                    'Dispenser_List.Site_Id',
                    'Dispenser_List.DU_No',
                    'DU_Type.Dispenser_Type',
                    'Pump_List.Type',
                    'Pump_List.Pump_No',
                    'Phy_Add',
                    'Loop_Id',
                    'Module_Address'
                ])
                ->orderBy('Pump_List.Pump_No')
                ->selectRaw('"Dispenser_List"."id", "Dispenser_List"."Sid", "Dispenser_List"."Site_Id", "Dispenser_List"."DU_No", "Pump_List"."Type", "Pump_List"."Pump_No", 
                             "Pump_List"."Phy_Add", "Pump_List"."Loop_Id", "DU_Type"."Dispenser_Type",
                             "Dispenser_List"."Module_Address", Count("Nozzle_List"."Nozzle_No") as nzlcount')
                ->get();
            // ->get([
            //     'Dispenser_List.Sid',
            //     'Dispenser_List.Site_Id',
            //     'Dispenser_List.DU_No',
            //     'DU_Type.Dispenser_Type',
            //     'Pump_List.Type',
            //     'Pump_List.Pump_No',
            //     'Nozzle_List.Nozzle_No',
            //     'Phy_Add',
            //     'Loop_Id',
            //     'Module_Address'
            // ]);

            // $dudata = $this->table::where('Dispenser_List.Sid', $sid)
            //     ->where("Pump_List.Sid", $sid)
            //     ->join('Pump_List', 'Pump_List.DU_Id', '=', 'Dispenser_List.id')              
            //     ->get([
            //         'Dispenser_List.Sid',
            //         'Dispenser_List.Site_Id',
            //         'Dispenser_List.DU_No',
            //         'Pump_List.Type',
            //         'Pump_List.Pump_No',
            //         'Phy_Add',
            //         'Loop_Id',
            //         'Module_Address'
            //     ]);

            // ->selectRaw('Dispenser_List.Sid, Dispenser_List.Site_Id, Dispenser_List.DU_No, Pump_List.Type, Pump_List.Pump_No, Phy_Add, Loop_Id, Module_Address,Count(Nozzle_List.Nozzle_No) as NozzleCount');

            // $du = $this->table::find(1)->pumps->toArray();
            if ($dudata == null) {
                return [];
            } else {
                return $dudata->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    /**
     * Search record with primary key or fail will throw model not found exception
     * @return null|array
     */
    public function FindDuDetailbyArgument($data, bool &$isfound = true): array
    {
        try {
            $dudata = $this->table
                ->join('Pump_List', 'Pump_List.DU_Id', '=', 'Dispenser_List.id')
                ->join('Nozzle_List', 'Nozzle_List.Pump_Id', '=', 'Pump_List.id')
                ->join('DU_Type', 'DU_Type.Dispenser_Id', '=', 'Dispenser_List.DU_Make')
                ->where('Dispenser_List.Sid', $data['Sid'])
                ->where('Pump_List.Sid', $data['Sid'])
                ->where('Dispenser_List.DU_No', $data['DU_No'])
                ->where('Pump_List.Pump_No', $data['Pump_No'])
                ->get([
                    'Dispenser_List.id',
                    'Dispenser_List.Sid',
                    'Dispenser_List.Site_Id',
                    'Dispenser_List.DU_No',
                    'Dispenser_List.DU_Make',
                    'DU_Type.Dispenser_Type',
                    'Dispenser_List.Module_Address',
                    'Dispenser_List.DU_Serial_No',
                    'Pump_List.Pump_No',
                    'Pump_List.Pump_Type',
                    'Pump_List.Type',
                    'Pump_List.Phy_Add',
                    'Pump_List.Loop_Id',
                    'Pump_List.Phy_Opt_Add',
                    'Pump_List.Volume_Devider',
                    'Pump_List.Amount_Devider',
                    'Pump_List.Price_Devider',
                    'Pump_List.Meter_Devider',
                    'Pump_List.Max_TrxVolume',
                    'Pump_List.Min_TrxVolume',
                    'Pump_List.Max_TrxAmount',
                    'Nozzle_List.Nozzle_No',
                    'Nozzle_List.Physical_Id',
                    'Nozzle_List.Product_No',
                    'Nozzle_List.Tank_No'
                ]);
            if ($dudata == null) {
                return [];
            } else {
                return $dudata->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**          
     * Soft deleting records using Soft Delete functionality
     * @return bool
     */
    public function DeleteDispenserByDUNo($params,  int &$removecount = 0): bool
    {
        try {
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

    // public function getdupumpdetail($params, bool &$isfound = true): array
    // {
    //     try {
    //         $dudata = $this->table->with('pumps');
    //         if ($dudata == null) {
    //             return [];
    //         } else {
    //             return $dudata->toArray();
    //         }
    //     } catch (Exception $e) {
    //         $isfound = false;
    //         $this->WriteModelException($e);
    //         return null;
    //     }
    // }

    public function getdustamping($sid, bool &$isfound = true): array
    {
        try {
            $dudata = $this->table::where('Sid', $sid)
                ->join('DU_Type', 'DU_Type.Dispenser_Id', '=', 'Dispenser_List.DU_Make')
                ->orderBy('DU_No')
                ->get([
                    'Dispenser_List.id',
                    'Dispenser_List.Sid',
                    'DU_No',
                    'Dispenser_List.DU_Make',
                    'DU_Type.Dispenser_Type',
                    'Last_Stamping_Date',
                    'Stamping_Due_Date',
                    'Stamping_Amount',
                    'IsAdvanceSent',
                    'IsROMMSRegistered',
                    'Comm_LetterNo_Metrolory',
                    'Comm_DateTo_Metrology',
                    'AnnualStampingOrRestamping',
                    'PESO_Expiry_Date'
                ]);
            if ($dudata == null) {
                return [];
            } else {
                return $dudata->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
}
