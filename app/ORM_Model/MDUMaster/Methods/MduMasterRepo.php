<?php

namespace App\ORM_Model\MDUMaster\Methods;

use App\ORM_Model\MDUMaster\Mdu_Master;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MduMasterRepo extends BaseRepository implements MduMasterInterface
{
    public function __construct(Mdu_Master $mdu_master)
    {
        parent::__construct($mdu_master);
        $this->table = $mdu_master;
    }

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

    public final function Search($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->Find($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new Exception("Exception thrown : " . static::class . " Model Search (Find) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    public final function SearchOrFail($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->FindOrFail($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model for Search Or Fail (Find or Fail) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    public final function SelectAll(bool &$isfound = true): ?array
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

    // Find MDU For Index Page
    public function FindMDUIndex(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->paginate(100, [
                    'id',
                    'Mdu_No',
                    'Supplypoint',
                    'Product_No',
                    'Product_Name',
                    'Country_Id',
                    'Country',
                    'Netvolume',
                    'Capacity',
                    'Unitprice',
                    'DName',        // Store Driver name
                    'DMobileNo',    // Store Driver Mob_no
                    'DEmail',       // Store Driver Email
                    'Latitude',
                    'Longitude',
                    'Createdate',
                    'Mdu_Json',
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

    //Find MDU list for Map MDU(Bowser) for order
    public function FetchMDUList(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->get([
                    'id',
                    'Mdu_No',
                    'Product_No',
                    'Product_Name',
                    'Country_Id',
                    'Country',
                    'Netvolume',
                    'Capacity',
                    'Unitprice',
                    'Latitude',
                    'Longitude',
                    'Createdate',
                    'Mdu_Json',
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
