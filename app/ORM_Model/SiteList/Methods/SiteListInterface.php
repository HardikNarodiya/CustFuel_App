<?php

namespace App\ORM_Model\SiteList\Methods;

interface SiteListInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function FindByROCode($sitecode, &$issuccess): array;

    public function Select($sitelist, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;   // used in api

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindDepoDetail($sitecode = null, bool &$isfound = true): array;

    public function GetSiteWithConnection(): array;

    public function TotalSiteCount($sitelist): int;

    public function FindSiteByDivisionId($divisionlist, bool &$isfound = true): array;

    public function FindSiteByDistrictId($subdivisionlist, bool &$isfound = true): array;  // subdivision    

    public function getDivisionBySid($sidlist, bool &$isfound = true): array;

    public function getDistrictBySid($sidlist, bool &$isfound = true): array;              // subdivision    

    public function getSiteByDistrict($sitelist, $districtid,  bool &$isfound = true): array;

    public function GetSiteStatusData($sitelist, bool &$isfound = true): array;

    //Fetch manual site list for dropdown box
    public function GetMaunalSitelist($sitelist, bool &$isfound = true): array;

    //Fetch Automation site list for dropdown box
    public function GetAutomationSitelist($sitelist, bool &$isfound = true): array;

    //update isPumptest
    public function UpdateSiteBySiteid($params, $issaved): bool;

    //get pump test value by siteid
    public function GetPumptestBySiteid($siteid, $isfound): array;

    //find only id's of sites for price change in pending price list fetch by division id
    public function FindRocodeByDivisionId($divisionlist, bool &$isfound = true): array;
}
