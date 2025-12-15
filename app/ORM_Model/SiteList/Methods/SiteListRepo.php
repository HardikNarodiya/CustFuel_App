<?php

namespace App\ORM_Model\SiteList\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\SiteList\Site_List;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

final class SiteListRepo extends BaseRepository implements SiteListInterface
{
    public function __construct(Site_List $site_List)
    {
        parent::__construct($site_List);
        $this->table = $site_List;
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
     * Search record with any arguments
     * @return null|array
     */
    public function FindByROCode($sitecode, &$issuccess): array
    {
        try {
            $params = [
                'Site_Id' => $sitecode
            ];
            $site = $this->FindFirst($params);
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (SiteListException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    /**
     * Getting all permitted site records 
     * @return null|array
     */
    public final function Select($sitelist, bool &$isfound = true): ?array
    {
        try {
            $site = $this->table;
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site
                ->orderby('Site_Id', 'ASC')
                ->get();
            if ($site === null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Getting all records
     * @return null|array
     */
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
     * Search Depo detail by RO Code
     * @return null|array
     */
    public function FindDepoDetail($sitecode = null, bool &$isfound = true): array
    {
        try {
            $records = $this->table;
            if ($sitecode != null)
                $records = $records->where('Site_Id', $sitecode);
            // select all site depo details if sitecode is null-
            $records = $records->get([
                'Site_Id',
                'Site_Name',
                'Depo_No'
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

    public function GetSiteWithConnection(): array
    {
        try {
            // if (is_array($sitelist)) {
            // } else {
            $site = $this->table->with('connection')->where('Is_Active', 1)->get();
            // }
            if ($site == null)
                return [];
            else
                return $site->toArray();
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function TotalSiteCount($sitelist): int
    {
        try {
            // $siteCount = $this->table->count('id');
            $siteCount = $this->table;
            if (is_array($sitelist)) {
                $siteCount = $siteCount->whereIn('id', $sitelist);
            }
            $siteCount = $siteCount->count('id');
            return $siteCount;
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return 0;
        }
    }

    public function FindSiteByDivisionId($divisionlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereIn('Division_Id', $divisionlist)->orderby('Site_Id')->get();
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

    public function FindSiteByDistrictId($subdivisionlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereIn('District_Id', $subdivisionlist)->get();   // sub division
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

    public function getDivisionBySid($sidlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereIn('id', $sidlist)->get(['Division_Id']);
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

    public function getDistrictBySid($sidlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereIn('id', $sidlist)->get(['District_Id']);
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

    public function getSiteByDistrict($sitelist, $districtid, bool &$isfound = true): array
    {
        try {
            $site = $this->table;
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site->where('District_Id', $districtid)->get();
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public function GetSiteStatusData($sitelist, bool &$isfound = true): array
    {
        try {
            $site = $this->table->with('connection');
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site->orderBy('isManual', 'ASC')
                ->get();
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Fetch manual site list for dropdown box
    public function GetMaunalSitelist($sitelist, bool &$isfound = true): array
    {
        try {
            $site = $this->table->where('isManual', 1);
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site
                ->orderby('Site_Id', 'ASC')
                ->get([
                    'id',
                    'Site_Id',
                    'Site_Name',
                    'isManual',
                    'isTankchartAvl'
                ]);
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }


    //Fetch Automation site list for dropdown box
    public function GetAutomationSitelist($sitelist, bool &$isfound = true): array
    {
        try {
            $site = $this->table->where('isManual', 0);
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site
                ->orderby('Site_Id', 'ASC')
                ->get([
                    'id',
                    'Site_Id',
                    'Site_Name',
                    'isManual'
                ]);
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public function UpdateSiteBySiteid($params, $issaved): bool
    {
        try {
            $update = $this->table
                ->where('Site_Id', $params['Site_Id'])
                ->update(['isPumptest' => $params['ispumptest']]);
            if ($update == 1) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return false;
        }
    }

    //get pump test value by siteid
    public function GetPumptestBySiteid($siteid, $isfound): array
    {
        try {
            $prevpumptest = $this->table->select('isPumptest')->where('Site_Id', $siteid)->get();

            if ($prevpumptest === null) {
                return [];
            } else {
                return $prevpumptest->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //find only id's of sites for price change in pending price list fetch by division id
    public function FindRocodeByDivisionId($divisionlist, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereIn('Division_Id', $divisionlist)->get(['Site_Id']);
            if ($records == null) {
                return [];
            } else {
                return array_values(array_map(function ($record) {
                    return $record['Site_Id'];
                }, $records->toArray()));
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
}
