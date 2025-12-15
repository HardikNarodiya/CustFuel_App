<?php

namespace App\ORM_Model\VehicleMaster\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\VehicleMaster\Vehicle_Master;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VehicleMasterRepo extends BaseRepository implements VehicleMasterInterface
{
    public function __construct(Vehicle_Master $vehicle_Master)
    {
        parent::__construct($vehicle_Master);
        $this->table = $vehicle_Master;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if ($isreturn) {
                $records = $this->CreateRecord($params, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($params);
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
     * deleting records using primary key and Soft Delete functionality
     * @return bool
     */
    public final function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool
    {
        try {
            $isdelete = $this->Delete($primarykey, $isfound, $removecount);
            if (!$isdelete && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model Remove (Delete) failed");
            } else {
                if ($removecount === 0) {
                    return false;
                } else {
                    if ($isdelete && $removecount > 0) {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false;
        }
    }

    public function GetVehicleCount($sitelist, bool &$isfound): int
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
}
