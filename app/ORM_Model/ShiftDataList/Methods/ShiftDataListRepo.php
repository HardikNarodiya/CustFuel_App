<?php

namespace App\ORM_Model\ShiftDataList\Methods;

use App\ORM_Model\ShiftDataList\ShiftData_List;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\DB;


class ShiftDataListRepo extends BaseRepository implements ShiftDataListInterface
{
    public function __construct(ShiftData_List $shiftdataList)
    {
        parent::__construct($shiftdataList);
        $this->table = $shiftdataList;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            // $params['ReceivedDate'] = date('Y-m-d H:i:s');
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
            $params['ReceivedDate'] = date('Y-m-d H:i:s');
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

    public function FindByDate($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table->whereBetween('Date', [$params['Start_Date'], $params['End_Date']]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->orderBy('Date', 'Desc')
                ->get();
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //shift data report
    public function GetShiftData($params, bool &$isfound = true): array
    {
        try {

            $shift_id = $params['Shift_Id'];
            $siteId = $params['Site_Id'];
            $startDate = $params['Start_Date'];

            // $list = $this->table
            //     ->where('Shift_Date', $startDate)
            //     ->where('Site_Id', $siteId)
            //     ->where('Shift_Id', $shift_id)
            //     ->select(DB::raw("
            //         jsonb_path_query_array(shiftjson::jsonb, '$.shiftdata_dsm[*]') AS user_info,
            //         shiftjson->'image' AS image"))
            //     ->get();

            // $list = $this->table
            //     ->where('Shift_Date', $startDate)
            //     ->where('Site_Id', $siteId)
            //     ->where('Shift_Id', $shift_id)
            //     ->select(DB::select("SELECT jsonb_path_query_array(shiftjson::jsonb, '$.shift_data_dst[*]') AS user_info, shiftjson->'image' AS image"))
            // ->get();


            //test this
            $list  = $this->table
                ->selectRaw("jsonb_array_elements(shiftjson->'shiftdata_dsm') AS user_info, shiftjson->'image' AS image")
                ->where('Shift_Date', $startDate)
                ->where('Site_Id', $siteId)
                ->where('Shift_Id', $shift_id)
                ->get();



            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //shift list ddl
    public function GetShiftList($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table
                ->where('Site_Id', $params['Site_Id'])
                ->where(DB::raw('DATE("Shift_Date")'), $params['Start_Date'])
                ->select(DB::raw("
                    DISTINCT jsonb_array_elements(shiftjson->'shiftdata_dsm')->>'Inv_Time' as inv_time"), 'Shift_Id')
                ->get()
                ->map(function ($item) {
                    return [
                        'inv_time' => $item->inv_time,
                        'shift_id' => $item->Shift_Id
                    ];
                })
                ->unique()
                ->values();

            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }
}
