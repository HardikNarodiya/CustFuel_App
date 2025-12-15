<?php

namespace App\ORM_Model\TankList\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\TankList\Tank_List;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TankListRepo extends BaseRepository implements TankListInterface
{
    public function __construct(Tank_List $tank_List)
    {
        parent::__construct($tank_List);
        $this->table = $tank_List;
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
     * Search record with primary key or fail will throw model not found exception
     * @return null|array
     */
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

    /**          
     * Soft deleting records using primary key and Soft Delete functionality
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

    public function GetTankCount($sitelist, bool &$isfound): int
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
    //fetch Tank details for check while shift close or change
    public function GetTankBySiteId($siteid, bool &$isfound): array
    {
        try {
            $records = $this->table
                ->join('Product_List', function ($join) {
                    $join->on('Tank_List.Product_No', '=', 'Product_List.Product_No')
                        ->on('Tank_List.Sid', '=', 'Product_List.Sid');
                })
                ->where('Tank_List.Site_Id', $siteid);
            $records = $records->orderBy('Tank_List.Tank_No', 'Desc')
                ->get(['Tank_List.Sid', 'Tank_List.Site_Id', 'Tank_List.Tank_No', 'Tank_List.Product_No', 'Product_List.Product_Name']);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    //Find Tank list by site id for (offloading)
    public function GetTankDetailsBySiteId($siteid, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->join('Product_List', function ($join) {
                    $join->on('Tank_List.Product_No', '=', 'Product_List.Product_No')
                        ->on('Tank_List.Sid', '=', 'Product_List.Sid');
                })
                ->where('Tank_List.Site_Id', $siteid)
                ->orderBy('Tank_List.id', 'ASC');
            $records = $records
                ->get(['Tank_List.id', 'Tank_List.Sid', 'Tank_List.Site_Id', 'Tank_List.Tank_No', 'Tank_List.Product_No', 'Product_List.Product_Name']);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }


    //Find Product details by tank no
    public function FindProductByTankNo($data_product, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->join('Product_List', function ($join) {
                    $join->on('Tank_List.Product_No', '=', 'Product_List.Product_No')
                        ->on('Tank_List.Sid', '=', 'Product_List.Sid');
                })
                ->where('Tank_List.Tank_No', $data_product['Tank_No'])
                ->where('Tank_List.Sid', $data_product['Sid']);
            $records = $records
                ->get(['Product_List.Product_No', 'Product_List.Product_Name']);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Find Tank deatils for site config. index
    public function FindTanksForIndex($findby, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where('Sid', $findby['Sid'])
                ->orderBy('Tank_No')
                ->get();
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
