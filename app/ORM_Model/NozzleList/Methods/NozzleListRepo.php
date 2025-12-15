<?php

namespace App\ORM_Model\NozzleList\Methods;

use App\ORM_Model\NozzleList\Nozzle_List;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class NozzleListRepo extends BaseRepository implements NozzleListInterface
{
    public function __construct(Nozzle_List $nozzle_List)
    {
        parent::__construct($nozzle_List);
        $this->table = $nozzle_List;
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
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Pump_Id', $params)) {
                $data['Pump_Id'] = $params['Pump_Id'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Product_Code', $params)) {
                $data['Product_Code'] = $params['Product_Code'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Physical_Id', $params)) {
                $data['Physical_Id'] = $params['Physical_Id'];
            }
            if (array_key_exists('Tank_No2', $params)) {
                $data['Tank_No2'] = $params['Tank_No2'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['UID'] = $params['User_Id'];
            }
            if (array_key_exists('Date', $params)) {
                $data['Date'] = $params['Date'];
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
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('DU_No', $params)) {
                $data['DU_No'] = $params['DU_No'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Pump_Id', $params)) {
                $data['Pump_Id'] = $params['Pump_Id'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Product_Code', $params)) {
                $data['Product_Code'] = $params['Product_Code'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Physical_Id', $params)) {
                $data['Physical_Id'] = $params['Physical_Id'];
            }
            if (array_key_exists('Tank_No2', $params)) {
                $data['Tank_No2'] = $params['Tank_No2'];
            }
            if (array_key_exists('FCS_Update', $params)) {
                $data['FCS_Update'] = $params['FCS_Update'];
            }
            if (array_key_exists('Send_Config', $params)) {
                $data['Send_Config'] = $params['Send_Config'];
            }
            if (array_key_exists('User_Id', $params)) {
                $data['UID'] = $params['User_Id'];
            }
            if (array_key_exists('Date', $params)) {
                $data['Date'] = $params['Date'];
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
    public function DeleteNozzleByPump($params,  int &$removecount = 0): bool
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

    public function GetNozzleCount($sitelist, bool &$isfound): int
    {
        try {
            $count = $this->table;
            if (is_array($sitelist)) {
                $count = $count->whereIn('Sid', $sitelist);
            }
            $count = $count->count();
            return $count;
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return 0;
        }
    }

    //For manual site get pump,nozzle,tank details
    public function GetSitePumpDetails($siteId, bool $isfound = true): array
    {
        try {
            // $records = $this->table::where('Site_Id', $siteId)
            //     ->orderBy('DU_No', 'asc')
            //     ->orderBy('Pump_No', 'asc')
            //     ->orderBy('Nozzle_No', 'asc')
            //     ->get(["Sid", "Site_Id", "DU_No", "Pump_No", "Nozzle_No",  "Tank_No", "Product_No"]);

            $records = $this->table->join('Product_List', function ($join) {
                $join->on('Nozzle_List.Product_No', '=', 'Product_List.Product_No')
                    ->on('Nozzle_List.Sid', '=', 'Product_List.Sid');
            })
                ->where('Nozzle_List.Site_Id', $siteId)
                ->orderBy('DU_No', 'asc')
                ->orderBy('Pump_No', 'asc')
                ->orderBy('Nozzle_No', 'asc')
                ->get([
                    'Nozzle_List.Sid',
                    'Nozzle_List.Site_Id',
                    'DU_No',
                    'Pump_No',
                    'Nozzle_No',
                    'Nozzle_List.Tank_No',
                    'Nozzle_List.Product_No',
                    'Product_List.Product_Name'
                ]);
            if ($records === 0) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }
}
