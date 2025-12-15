<?php

namespace App\ORM_Model\DivisionList\Methods;

use App\ORM_Model\DivisionList\Division_List;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Support\Facades\Auth;

class DivisionListRepo extends BaseRepository implements DivisionListInterface
{
    public function __construct(Division_List $division_List)
    {
        parent::__construct($division_List);
        $this->table = $division_List;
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
     * Search Record with primary key but no model not found exception
     * @return null|array     
     */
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

    //Get division list as country list
    public function GetDivisions(bool &$isfound = true): array
    {
        try {
            $RoleId = Auth::guard('admin')->user()->Role_Id;
            $records = $this->table;
            if ($RoleId != 1) {
                $records =  $records->skip(1);
            }
            $records = $records->Get(['id', 'Division_Name']);
            if ($records === null) {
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

    //set in session for use according to siteaccess
    public function FindDistinctDivision($sitelist): array
    {
        try {
            $records = $this->table->join('Site_List', 'Division_List.id', '=', 'Site_List.Division_Id');
            if (is_array($sitelist)) {
                $records =  $records->whereIn('Site_List.id', $sitelist);
            }
            $records = $records
                ->distinct()
                ->pluck('Site_List.Division_Id');
            if ($records === null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Division fetch according to siteaccess list
    public function FindDivisionListById($DivisionId): array
    {
        try {
            $RoleId = Auth::guard('admin')->user()->Role_Id;
            $records = $this->table;
            if (is_array($DivisionId)) {
                $records =  $records->whereIn('id', $DivisionId);
                if ($RoleId !== 1) {
                    $records =  $records->whereNotIn('id', [1]);
                }
            }
            $records = $records->get([
                'id',
                'Division_Name',
                'Division_Code'
            ]);
            if ($records === null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Get filter division list for site permission page
    public function GetFilterDivisions($divisionlist, bool &$isfound = true): array
    {
        try {
            $RoleId = Auth::guard('admin')->user()->Role_Id;
            $records = $this->table;
            if (is_array($divisionlist)) {
                $records =  $records->whereIn('id', $divisionlist);
                if ($RoleId !== 1) {
                    $records =  $records->whereNotIn('id', [1]);
                }
            }
            $records = $records->get([
                'id',
                'Division_Name',
                'Division_Code'
            ]);
            if ($records === null) {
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
