<?php

namespace App\ORM_Model\SiteAccess\Methods;

interface SiteAccessInterface
{
    public function GetSiteAccessList($userid): array;

    public function GetUserCount($userid, bool &$isfound = true): int;

    public function SaveSiteAccess($userid, $sid): bool;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function DeleteSiteAccess($userid): bool;

    //delete siteaccess for customer by userid and sid
    public function DeleteCustomerSiteAccess($userid, array $sid): bool;
}
