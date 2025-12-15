<?php

namespace App\ORM_Model\SiteAccess\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\SiteAccess\Site_Access;

class SiteAccesssRepo extends BaseRepository implements SiteAccessInterface
{
    public function __construct(Site_Access $site_Access)
    {
        parent::__construct($site_Access);
        $this->table = $site_Access;
    }

    public function GetSiteAccessList($userid): array
    {
        try {
            $siteaccess =  $this->table->where('User_Id', $userid)
                ->get();
            if ($siteaccess == null) {
                return [];
            } else {
                return $siteaccess->toArray();
            }
        } catch (SiteAccessException $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetUserCount($userid, bool &$isfound = true): int
    {
        try {
            $count = $this->table->where('User_Id', $userid)->count();
            return $count;
        } catch (SiteAccessException $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return 0;
        }
    }

    public function SaveSiteAccess($userid, $sid): bool
    {
        try {
            $params = [
                'User_Id' => $userid,
                'Sid' => $sid
            ];
            $save = $this->InsertRecord($params);
            return $save;
        } catch (SiteAccessException $ex) {
            $this->StoreException($ex);
            return false;
        }
    }

    // public function CheckSiteAccessExists($userid, $sid): bool
    // {
    //     try {
    //         $params = [
    //             'User_Id' => $userid,
    //             'Sid' => $sid
    //         ];
    //         $Exists = $this->FindFirstByArgument($params);
    //         return $Exists;
    //     } catch (SiteAccessException $ex) {
    //         $this->StoreException($ex);
    //         return false;
    //     }
    // }


    public function FindByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindBy($data);
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (SiteAccessException $ex) {
            $this->StoreException($ex);
            return false;
        }
    }

    public function DeleteSiteAccess($userid): bool
    {
        try {
            $where = [
                'User_Id' => $userid
            ];
            return $this->table->where($where)->delete();
        } catch (SiteAccessException $ex) {
            $this->StoreException($ex);
            return false;
        }
    }
    //delete siteaccess for customer by userid and sid
    public function DeleteCustomerSiteAccess($userid, array $sid): bool
    {
        try {
            $where = [
                'User_Id' => $userid
            ];
            return $this->table->where($where)
                ->whereNotIn('Sid', $sid) //where not in sid
                ->delete();
        } catch (SiteAccessException $ex) {
            $this->StoreException($ex);
            return false;
        }
    }
}
