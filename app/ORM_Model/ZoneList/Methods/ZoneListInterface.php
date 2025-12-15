<?php

namespace App\ORM_Model\ZoneList\Methods;

interface ZoneListInterface
{
    public function FindZoneByName(string $zonename, &$issuccess): array;

    public function SaveZone(array $params, &$issuccess): bool;

    public function GetZone(): array;

    public function GetZoneByCountryId(int $countryid, &$issuccess): array;

    public function GetZoneByZoneId(int $zoneid, &$issuccess): array;
}
