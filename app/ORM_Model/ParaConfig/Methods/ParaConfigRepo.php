<?php

namespace App\ORM_Model\ParaConfig\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\ParaConfig\Para_Config;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ParaConfigRepo extends BaseRepository implements ParaConfigInterface
{
    public function __construct(Para_Config $paraConfig)
    {
        parent::__construct($paraConfig);
        $this->table = $paraConfig;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if (array_key_exists('Sid', $params)) {
                $data['Sid'] = $params['Sid'];
            }
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Module', $params)) {
                $data['Module'] = $params['Module'];
            }
            if (array_key_exists('Para_Text', $params)) {
                $data['Para_Text'] = $params['Para_Text'];
            }
            if (array_key_exists('Para_Value', $params)) {
                $data['Para_Value'] = $params['Para_Value'];
            }

            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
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
            if (array_key_exists('Sid', $params)) {
                $data['Sid'] = $params['Sid'];
            }
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Module', $params)) {
                $data['Module'] = $params['Module'];
            }
            if (array_key_exists('Para_Text', $params)) {
                $data['Para_Text'] = $params['Para_Text'];
            }
            if (array_key_exists('Para_Value', $params)) {
                $data['Para_Value'] = $params['Para_Value'];
            }

            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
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
            // $records = $this->FindBy($data);     //get all

            $records = $this->table->where($data)
                ->get([
                    'Site_Id',
                    'Module',
                    'Para_Text',
                    'Para_Value',
                    'Create_By',
                    'Create_Date'
                ])->toArray();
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

    public function GetLoadedPortList(bool &$isfound = true): array
    {
        try {
            $records = $this->table->Select('Para_Value')->where('Module', '=', 'SupplyPoint')->get();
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

    //Find Currency exchange list
    public function FindExchangeCurrencyList(bool &$isfound = true): array
    {
        try {
            $records = $this->table->Select('Para_Text', 'Para_Value')->where('Module', 'MoneyExchange')->get();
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
