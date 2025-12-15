<?php

namespace App\ORM_Model\TankChart\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\TankChart\Tank_Chart;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class TankChartRepo extends BaseRepository implements TankChartInterface
{
    public function __construct(Tank_Chart $Tank_Chart)
    {
        parent::__construct($Tank_Chart);
        $this->table = $Tank_Chart;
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

    public function FindBySidTank($data, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where('Sid', $data['Sid'])
                ->where('Site_Id', $data['Site_Id'])
                ->where('Tank_No', $data['ChartTank_No'])
                ->get()
                ->toArray();

            if (empty($records)) {
                return [];
            }
            return $records;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Get Tank vol from height (from tank chart data)
    public function GetTankVolByHeight($params, bool &$isfound = true): array
    {
        try {

            // $records =  DB::table('Tank_Chart')
            //     ->selectRaw("split_part(value, ':', 2) AS volume")
            //     ->fromRaw('"Tank_Chart", jsonb_array_elements_text("Tank_Chart") AS value')
            //     ->where('Sid', $params['Sid'])
            //     ->where('Tank_No', $params['Tank_No'])
            //     ->whereRaw("split_part(value, ':', 1) = ?", [$params['Tank_Height']])
            //     ->first();


            $query = "
                         SELECT 
                            split_part(value, ':', 2) AS volume,
                            (SELECT MAX(CAST(split_part(v.value, ':', 1) AS INTEGER))
                            FROM jsonb_array_elements_text(\"Tank_Chart\".\"Tank_Chart\") AS v
                            ) AS max_height
                        FROM \"Tank_Chart\", jsonb_array_elements_text(\"Tank_Chart\".\"Tank_Chart\") AS value
                        WHERE \"Tank_Chart\".\"Sid\" = ?
                        AND \"Tank_Chart\".\"Tank_No\" = ?
                        AND CAST(split_part(value, ':', 1) AS INTEGER) = ?
                    ";

            $records = DB::select($query, [$params['Sid'], $params['Tank_No'], $params['Tank_Height']]);

            $array_records = json_decode(json_encode($records), true);
            if ($records == null) {
                return [];
            } else {
                return $array_records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //get dip list for dropdown 
    public function GetDipListBySidTankno($params, bool &$isfound = true): array
    {
        try {

            $result = DB::table('Tank_Chart')
                ->where('Tank_No', $params['Tank_No'])
                ->where('Sid', $params['Sid'])
                ->selectRaw("
            jsonb_array_elements_text(\"Tank_Chart\")::text AS raw_value, 
            split_part(jsonb_array_elements_text(\"Tank_Chart\")::text, ':', 1) AS dip_value
            ")
                ->get();

            if ($result == null) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //get diplist for all tank by sid
    public function GetTankChartAllTankBySid($sid, bool &$isfound = true): array
    {
        try {
            $result = DB::table('Tank_Chart')
                ->select(
                    'Tank_No',
                    DB::raw("jsonb_agg((split_part(trim(both '\"' from elem::text), ':', 1))::int) AS dip_values")
                )
                ->crossJoin(DB::raw("jsonb_array_elements(\"Tank_Chart\") AS elem"))
                ->where('Sid', $sid)
                ->groupBy('Tank_No')
                ->get();


            if ($result == null) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
